<?php

namespace App\Http\Controllers;

use App\Enums\Currency;
use App\Enums\PaymentType;
use App\Enums\PurchaseType;
use App\Http\Requests\PayPerLeadRequest;
use App\Http\Requests\PayWithCreditsRequest;
use App\Http\Requests\PurchaseCreditsRequest;
use App\Models\Company;
use App\Models\Lead;
use App\Services\Credit\CreditServiceInterface;
use App\Services\Payment\PaymentServiceInterface;
use App\Services\Purchase\PurchaseServiceInterface;
use App\Traits\AuthUser;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Stripe\Exception\CardException;
use Stripe\PaymentIntent;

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
        PurchaseCreditsRequest   $request,
        PaymentServiceInterface  $paymentService,
        PurchaseServiceInterface $purchaseService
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

            $purchaseService->createForCreditPack($validated);

            return redirect()->route($result['route'])->with([$result['with'] => $result['message']]);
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
        Request                  $request,
        PaymentServiceInterface  $paymentService,
        PurchaseServiceInterface $purchaseService
    ): RedirectResponse
    {
        try {
            $paymentIntent      = $paymentService->retrievePaymentIntent($request->payment_intent);
            $result             = $paymentService->finishCreditPayment($paymentIntent);
            $validated['price'] = $paymentIntent->amount / 100;

            $purchaseService->createForCreditPack($validated);

            return redirect()->route($result['route'])->with($result['with'], $result['message']);

        } catch (Exception $e) {
            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage()]);
        }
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
        PayWithCreditsRequest    $request,
        CreditServiceInterface   $creditService,
        PurchaseServiceInterface $purchaseService
    ): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $creditService->pay($validated);

            $validated['price']       = $validated['sum'];
            $validated['paymentType'] = PaymentType::Credit->value;
            $purchaseService->createForLead($validated);

            return redirect()->route('leads.unlocked.index');
        } catch (Exception $e) {
            Log::error('Payment with credit failed: ' . $e->getMessage());

            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage() . $e->getTraceAsString()]);
        }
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
