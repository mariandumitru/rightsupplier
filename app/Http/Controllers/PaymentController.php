<?php

namespace App\Http\Controllers;

use App\Dto\TransactionsHistoryDto;
use App\Enums\CreditsAmount;
use App\Enums\Currency;
use App\Enums\LeadPrice;
use App\Enums\LeadType;
use App\Enums\PaymentType;
use App\Enums\Product;
use App\Http\Requests\PayPerLeadRequest;
use App\Http\Requests\PayWithCreditsRequest;
use App\Http\Requests\PayForCreditsRequest;
use App\Services\Credit\CreditServiceInterface;
use App\Services\Payment\PaymentServiceInterface;
use App\Services\Transaction\TransactionsHistoryServiceInterface;
use App\Traits\AuthUser;
use Carbon\Carbon;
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
        TransactionsHistoryServiceInterface $transactionsHistoryService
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
            $this->logCardExceptionError($ce, $validated, $user->id);

            return view('errors.payments.fail', ['error' => $this->getCardDeclinedErrorMessage($ce)]);
        } catch (Exception $e) {
            $this->logPaymentError($e, $validated, $user->id);

            return view('errors.payments.fail', ['error' => __('payment.something_wrong')]);
        }

        try {
            $transactionsHistoryDto = $this->buildTransactionsHistoryDtoForLead($validated['lead_id'], $validated['price']);
            $transactionsHistoryService->create($transactionsHistoryDto);
        } catch (\Exception $e) {
            Log::error('Create transaction history failed: ' . $e->getMessage());
        }

        return redirect()->route($result['route'], $result['params'])->with([$result['with'] => $result['message']]);
    }

    public function payForCredits(
        PayForCreditsRequest    $request,
        PaymentServiceInterface $paymentService,
        CreditServiceInterface  $creditService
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
            $this->logCardExceptionError($ce, $validated, $user->id);

            return view('errors.payments.fail', ['error' => $this->getCardDeclinedErrorMessage($ce)]);
        } catch (Exception $e) {
            $this->logPaymentError($e, $validated, $user->id);

            return view('errors.payments.fail', ['error' => __('payment.something_wrong')]);
        }

        $amount = CreditsAmount::getByPrice($validated['price']);
        $creditService->handleSuccessfulCreditsPurchase($amount);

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
        Request                 $request,
        PaymentServiceInterface $paymentService,
        CreditServiceInterface  $creditService
    ): RedirectResponse
    {
        try {
            $paymentIntent = $paymentService->retrievePaymentIntent($request->payment_intent);
            $result        = $paymentService->finishCreditPayment($paymentIntent);

        } catch (Exception $e) {
            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage()]);
        }

        try {
            $price  = $paymentIntent->amount / 100;
            $amount = CreditsAmount::getByPrice($price);
            $creditService->handleSuccessfulCreditsPurchase($amount);
        } catch (\Exception $e) {
            Log::error('Create credits history failed: ' . $e->getMessage());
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
        } catch (\Exception $e) {
            Log::error(sprintf('Create credits history failed: %s', $e->getMessage()));
        }


        return redirect()->route('leads.unlocked.index');
    }

    private function logCardExceptionError(CardException $ce, array $data, int $userId): void
    {
        $error = [
            'error'         => $this->getCardDeclinedErrorMessage($ce),
            'user_id'       => $userId,
            'request_data'  => $data,
            'purchase_type' => 'leads',
        ];

        Log::error('Payment failed : ' . json_encode($error));
    }

    private function getCardDeclinedErrorMessage(CardException $ce): string
    {
        if ($ce->getStripeCode() === 'card_declined') {
            return match ($ce->getDeclineCode()) {
                'generic_decline' => __('payment.generic_decline'),
                'insufficient_funds' => __('payment.insufficient_funds'),
                'lost_card' => __('payment.lost_card'),
                'stolen_card' => __('payment.stolen_card'),
                'expired_card' => __('payment.expired_card'),
                'incorrect_number' => __('payment.incorrect_cvc'),
                'card_velocity_exceeded' => __('payment.card_velocity_exceeded'),
                default => __('payment.card_declined'),
            };
        }

        return __('payment.card_declined');
    }

    private function logPaymentError(Exception $e, array $data, int $userId): void
    {
        $error = [
            'error'         => $e->getMessage(),
            'user_id'       => $userId,
            'request_data'  => $data,
            'purchase_type' => 'credits',
        ];

        Log::error('Payment failed : ' . json_encode($error));
    }

    private function buildTransactionsHistoryDtoForLead(int $leadId, int $price): TransactionsHistoryDto
    {
        $productType = LeadType::getByPrice($price);

        return new TransactionsHistoryDto(
            userId:      $this->authUser()->id,
            productType: $productType,
            paymentType: PaymentType::Card->value,
            price:       $price,
            currency:    Currency::Eur->value,
            purchasedAt: Carbon::now(),
            leadId:      $leadId,
        );
    }
}
