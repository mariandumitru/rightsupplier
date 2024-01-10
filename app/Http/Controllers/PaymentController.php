<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayPerLeadRequest;
use App\Http\Requests\PayWithCreditsRequest;
use App\Http\Requests\PurchaseCreditsRequest;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Payment\PaymentServiceInterface;
use App\Services\Purchase\PurchaseServiceInterface;
use App\Traits\AuthUser;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Stripe\PaymentIntent;

class PaymentController extends Controller
{
    use AuthUser;

    public function purchaseLead(
        PayPerLeadRequest       $request,
        PaymentServiceInterface $paymentService,
        LeadsServiceInterface   $leadsService,
        PurchaseServiceInterface $purchaseService
    ): RedirectResponse|View
    {
        $validated = $request->validated();
        try {
            $paymentIntent = $paymentService->createPaymentIntent($validated);
            $paymentMethodId = $validated['payment_method'];

            if ($paymentIntent->status === PaymentIntent::STATUS_REQUIRES_ACTION) {
                return view('stripe.authenticate', ['clientSecret' => $paymentIntent->client_secret]);
            }

            if ($paymentIntent->status === PaymentIntent::STATUS_REQUIRES_CONFIRMATION) {
                $paymentIntent = $paymentService->confirmPaymentIntent($paymentIntent->id, $paymentMethodId);
            }

            if ($paymentIntent->status === PaymentIntent::STATUS_SUCCEEDED) {
                $leadsIds = json_decode($validated['leads_ids'], true);
                $leadsService->updateStatus($leadsIds);
            }

            $purchaseService->create($validated);

            return redirect()->route('leads.index');
        } catch (Exception $e) {
            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function purchaseCredits(PurchaseCreditsRequest $request, PaymentServiceInterface $paymentService): RedirectResponse
    {
        $company   = $this->authUserCompany();
        $validated = $request->validated();
        try {
            $paymentIntent = $paymentService->createPaymentIntent($validated);
            if ($paymentIntent->status === PaymentServiceInterface::PAYMENT_INTENT_STATUS_SUCCEEDED) {
                $amount = $paymentService->getCreditsAmount($validated['price']);
                $paymentService->addCredits($company, $amount);
            }

            return redirect()->route('leads.index');
        } catch (Exception $e) {
            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function payWithCredits(
        PayWithCreditsRequest    $request,
        LeadsServiceInterface    $leadsService,
        PurchaseServiceInterface $purchaseService
    ): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $company = $this->authUserCompany();

            if ($company->credits < $validated['sum']) {
                throw new Exception("You don't have enough credits to unlock this lead.");
            }
            $company->update(['credits' => $company->credits - $validated['sum']]);
            $leadsIds = json_decode($validated['leads_ids'], true);
            $leadsService->updateStatus($leadsIds);

            $purchaseService->create($validated);

            return redirect()->route('leads.index');
        } catch (Exception $e) {
            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage() . $e->getTraceAsString()]);
        }
    }

    public function showCreditsCheckout(): View
    {
        return view('credits.checkout');
    }

    public function showFailPage(): View
    {
        return view('stripe.fail');
    }
}
