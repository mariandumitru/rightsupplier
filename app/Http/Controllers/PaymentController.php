<?php

namespace App\Http\Controllers;

use App\Enums\CreditsAmount;
use App\Enums\CreditsHistoryReasonType;
use App\Enums\PaymentType;
use App\Http\Requests\PayPerLeadRequest;
use App\Http\Requests\PayWithCreditsRequest;
use App\Http\Requests\PurchaseCreditsRequest;
use App\Services\Credit\CreditServiceInterface;
use App\Services\Payment\PaymentServiceInterface;
use App\Services\Purchase\PurchaseServiceInterface;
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
        PayPerLeadRequest        $request,
        PaymentServiceInterface  $paymentService,
        PurchaseServiceInterface $purchaseService,
    ): RedirectResponse|View
    {
        $user                       = $this->authUser();
        $validated                  = $request->validated();
        $validated['purchase_type'] = 'leads';

        try {
            $result = $paymentService->executePayment($validated);


            if (!$user->billingProfile()->exists()) {
                return redirect()->route('billing-profile.create');
            }

            $purchaseService->createForLead($validated);

            return redirect()->route($result['route'], $result['params'])->with([$result['with'] => $result['message']]);
        } catch (CardException $ce) {
            $error = [
                'error'         => $this->getCardDeclinedErrorMessage($ce),
                'user_id'       => $user->id,
                'request_data'  => $validated,
                'purchase_type' => 'leads',
            ];
            Log::error('Payment failed : ' . json_encode($error));

            return view('errors.payments.fail', ['error' => $this->getCardDeclinedErrorMessage($ce)]);
        } catch (Exception $e) {
            $error = [
                'error'         => $e->getMessage(),
                'user_id'       => $user->id,
                'request_data'  => $validated,
                'purchase_type' => 'leads',
            ];
            Log::error('Payment failed : ' . json_encode($error));

            return view('errors.payments.fail', ['error' => __('payment.something_wrong')]);
        }
    }

    public function payForCredits(
        PurchaseCreditsRequest  $request,
        PaymentServiceInterface $paymentService,
        CreditServiceInterface  $creditService
    ): RedirectResponse|View
    {
        $user                       = $this->authUser();
        $validated                  = $request->validated();
        $validated['purchase_type'] = 'credits';
        try {
            $result = $paymentService->executePayment($validated);

            if (!$user->billingProfile()->exists()) {
                return redirect()->route('billing-profile.create');
            }

            if ($result['route'] === 'credits.checkout') {
                return redirect()->route('credits.checkout', ['price' => (int) $validated['price']])->with([$result['with'] => $result['message']]);
            }
        } catch (CardException $ce) {
            $error = [
                'error'         => $this->getCardDeclinedErrorMessage($ce),
                'user_id'       => $user->id,
                'request_data'  => $validated,
                'purchase_type' => 'leads',
            ];
            Log::error('Payment failed : ' . json_encode($error));

            return view('errors.payments.fail', ['error' => $this->getCardDeclinedErrorMessage($ce)]);
        } catch (Exception $e) {
            $error = [
                'error'         => $e->getMessage(),
                'user_id'       => $user->id,
                'request_data'  => $validated,
                'purchase_type' => 'credits',
            ];
            Log::error('Payment failed : ' . json_encode($error));

            return view('errors.payments.fail', ['error' => __('payment.something_wrong')]);
        }

        try {
            $creditService->createHistory(
                $user,
                CreditsAmount::getByPrice($validated['price']),
                CreditsHistoryReasonType::Purchase->value
            );
        } catch (Exception $e) {
            Log::error(sprintf('Create credits history failed : %s', $e->getMessage()));
        }

        return redirect()->route($result['route'])->with([$result['with'] => $result['message']]);
    }

    public function finishLeadPayment(
        Request                  $request,
        PaymentServiceInterface  $paymentService,
        PurchaseServiceInterface $purchaseService
    ): RedirectResponse
    {
        try {
            $leadId          = (int) $request->query('lead_id');
            $paymentIntentId = $request->query('payment_intent');
            $paymentIntent   = $paymentService->retrievePaymentIntent($paymentIntentId);

            $result = $paymentService->finishLeadPayment($paymentIntent, $leadId);

            $data['lead_id'] = $leadId;
            $data['price']   = $paymentIntent->amount / 100;
            $purchaseService->createForLead($data);

            return redirect()->route($result['route'])->with($result['with'], $result['message']);
        } catch (Exception $e) {
            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage()]);
        }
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
            $user  = $this->authUser();
            $price = $paymentIntent->amount / 100;
            $creditService->createHistory(
                $user,
                CreditsAmount::getByPrice($price),
                CreditsHistoryReasonType::Purchase->value
            );
        } catch (Exception $e) {
            Log::error(sprintf('Create credits history failed : %s', $e->getMessage()));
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
            $creditService->payForLead($validated);
        } catch (Exception $e) {
            Log::error('Payment with credit failed: ' . $e->getMessage());

            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage() . $e->getTraceAsString()]);
        }

        try {
            $user  = $this->authUser();
            $price = $validated['price'];
            $creditService->createHistory(
                $user,
                -$price,
                CreditsHistoryReasonType::Spend->value
            );
        } catch (Exception $e) {
            Log::error(sprintf('Create credits history failed : %s', $e->getMessage()));
        }

        return redirect()->route('leads.unlocked.index');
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
}
