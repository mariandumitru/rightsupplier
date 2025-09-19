<?php

namespace App\Http\Controllers;

use App\Enums\CreditsAmount;
use App\Enums\Product;
use App\Factories\TransactionsHistoryDtoFactory;
use App\Http\Requests\PayPerLeadRequest;
use App\Http\Requests\PayWithCreditsRequest;
use App\Http\Requests\PayForCreditsRequest;
use App\Services\Credit\CreditServiceInterface;
use App\Services\Log\PaymentLoggerInterface;
use App\Services\Payment\PaymentServiceInterface;
use App\Services\Transaction\TransactionsHistoryServiceInterface;
use App\Traits\AuthUser;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Stripe\Exception\CardException;

class PaymentController extends Controller
{
    use AuthUser;

    public function payForLead(
        PayPerLeadRequest                   $request,
        PaymentServiceInterface             $paymentService,
        TransactionsHistoryServiceInterface $transactionsHistoryService,
        PaymentLoggerInterface              $logger
    ): RedirectResponse|View
    {
        $user      = $this->authUser();
        $validated = $request->validated();

        try {
            $result = $paymentService->executePayment($validated, Product::Lead->value);

            if (!$user->billingProfile()->exists()) {
                return redirect()->route('billing-profile.create');
            }
        } catch (CardException $ce) {
            $logger->logCardExceptionError($ce, $validated, $user->id);

            return view('errors.payments.fail', ['error' => $logger->getCardDeclinedErrorMessage($ce)]);
        } catch (Exception $e) {
            $logger->logPaymentError($e, $validated, $user->id);

            return view('errors.payments.fail', ['error' => __('payment.something_wrong')]);
        }

        try {
            $userId                 = $this->authUser()->id;
            $leadId                 = $validated['lead_id'];
            $price                  = $validated['price'];
            $transactionsHistoryDto = TransactionsHistoryDtoFactory::buildForLead($userId, $leadId, $price);
            $transactionsHistoryService->create($transactionsHistoryDto);
        } catch (Exception $e) {
            Log::error('Create transaction history failed: ' . $e->getMessage());
        }

        return redirect()->route($result['route'], $result['params'])->with([$result['with'] => $result['message']]);
    }

    public function payForCredits(
        PayForCreditsRequest                $request,
        PaymentServiceInterface             $paymentService,
        CreditServiceInterface              $creditService,
        TransactionsHistoryServiceInterface $transactionsHistoryService,
        PaymentLoggerInterface              $logger
    ): RedirectResponse|View
    {
        $user      = $this->authUser();
        $validated = $request->validated();
        try {
            $result = $paymentService->executePayment($validated, Product::Credits->value);

            if (!$user->billingProfile()->exists()) {
                return redirect()->route('billing-profile.create');
            }

            if ($result['route'] === 'credits.checkout') {
                return redirect()->route('credits.checkout', ['price' => (int) $validated['price']])->with([$result['with'] => $result['message']]);
            }
        } catch (CardException $ce) {
            $logger->logCardExceptionError($ce, $validated, $user->id);

            return view('errors.payments.fail', ['error' => $logger->getCardDeclinedErrorMessage($ce)]);
        } catch (Exception $e) {
            $logger->logPaymentError($e, $validated, $user->id);

            return view('errors.payments.fail', ['error' => __('payment.something_wrong')]);
        }

        $price  = $validated['price'];
        $userId = $this->authUser()->id;
        try {
            $amount = CreditsAmount::getByPrice($price);
            $creditService->handleSuccessfulCreditsPurchase($amount);
        } catch (Exception $e) {
            Log::error('Create credits history failed: ' . $e->getMessage());
        }

        try {
            $transactionsHistoryDto = TransactionsHistoryDtoFactory::buildForCredits($userId, $price);
            $transactionsHistoryService->create($transactionsHistoryDto);
        } catch (Exception $e) {
            Log::error('Create transaction history failed: ' . $e->getMessage());
        }

        return redirect()->route($result['route'])->with([$result['with'] => $result['message']]);
    }

    public function finishLeadPayment(
        Request                 $request,
        PaymentServiceInterface $paymentService,
    ): RedirectResponse
    {
        try {
            $leadId          = (int) $request->query('lead_id');
            $paymentIntentId = $request->query('payment_intent');
            $paymentIntent   = $paymentService->retrievePaymentIntent($paymentIntentId);
            $result          = $paymentService->finishLeadPayment($paymentIntent, $leadId);
        } catch (Exception $e) {
            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage()]);
        }

        return redirect()->route($result['route'])->with($result['with'], $result['message']);
    }

    public function finishCreditPayment(
        Request                             $request,
        PaymentServiceInterface             $paymentService,
        CreditServiceInterface              $creditService,
        TransactionsHistoryServiceInterface $transactionsHistoryService,
    ): RedirectResponse
    {
        try {
            $paymentIntent = $paymentService->retrievePaymentIntent($request->payment_intent);
            $result        = $paymentService->finishCreditPayment($paymentIntent);

        } catch (Exception $e) {
            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage()]);
        }

        $price  = $paymentIntent->amount / 100;
        $userId = $this->authUser()->id;
        try {
            $amount = CreditsAmount::getByPrice($price);
            $creditService->handleSuccessfulCreditsPurchase($amount);
        } catch (Exception $e) {
            Log::error('Create credits history failed: ' . $e->getMessage());
        }

        try {
            $transactionsHistoryDto = TransactionsHistoryDtoFactory::buildForCredits($userId, $price);
            $transactionsHistoryService->create($transactionsHistoryDto);
        } catch (Exception $e) {
            Log::error('Create transaction history failed: ' . $e->getMessage());
        }

        return redirect()->route($result['route'])->with($result['with'], $result['message']);
    }

    public function showPaymentFailedPage(): View
    {
        return view('errors.payments.fail');
    }

    public function showBillingPortal(PaymentServiceInterface $paymentService): RedirectResponse
    {
        $session = $paymentService->createPortalSession($this->authUser());

        return redirect($session->url);
    }

    public function payForLeadWithCredit(
        PayWithCreditsRequest  $request,
        CreditServiceInterface $creditService,
    ): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $creditsData = $creditService->payForLead($validated);
        } catch (Exception $e) {
            Log::error('Payment with credit failed: ' . $e->getMessage());

            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage() . $e->getTraceAsString()]);
        }

        $leadId      = $creditsData['lead_id'];
        $spentAmount = $creditsData['spent_amount'];
        $bonusAmount = $creditsData['bonus_amount'];

        try {
            $creditService->createHistoryForLeadPurchaseWithCredits($leadId, $spentAmount, $bonusAmount);
        } catch (Exception $e) {
            Log::error(sprintf('Create credits history failed: %s', $e->getMessage()));
        }

        return redirect()->route('leads.unlocked.index');
    }
}
