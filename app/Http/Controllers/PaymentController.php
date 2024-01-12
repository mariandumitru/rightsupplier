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
use Illuminate\Http\Request;
use Illuminate\View\View;
use Stripe\PaymentIntent;

class PaymentController extends Controller
{
    use AuthUser;

    public function purchaseLead(
        PayPerLeadRequest        $request,
        PaymentServiceInterface  $paymentService,
        LeadsServiceInterface    $leadsService,
        PurchaseServiceInterface $purchaseService
    ): RedirectResponse|View
    {
        $validated = $request->validated();
        try {
            return $this->purchase($paymentService, $leadsService, $purchaseService, $validated, 'leads');
        } catch (Exception $e) {
            return redirect()->route('process-payment.fail')
                             ->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function purchaseCredits(PurchaseCreditsRequest $request, PaymentServiceInterface $paymentService): RedirectResponse
    {
        $company   = $this->authUserCompany();
        $validated = $request->validated();
        $price = $validated['price'];
        try {
            $paymentIntent = $paymentService->createPaymentIntent($validated);

            if ($paymentIntent->status === PaymentIntent::STATUS_REQUIRES_ACTION) {
                session()->flash('trigger_3d_secure', $paymentIntent->client_secret);
                return redirect()->route(sprintf('credits.checkout-%s', $price))->with(['price' => $price]);
            }

            if ($paymentIntent->status === PaymentIntent::STATUS_SUCCEEDED) {
                $amount = $paymentService->getCreditsAmount($price);
                $paymentService->addCredits($company, $amount);
                return redirect()->route('leads.index')->with('success', 'Credits purchased successfully.');
            }

            return redirect()->route('payment.failed');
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

    public function completePayment(Request $request, PaymentServiceInterface $paymentService, LeadsServiceInterface $leadsService, PurchaseServiceInterface $purchaseService): RedirectResponse
    {
        try {
            $paymentIntentId = $request->query('payment_intent');
            $paymentIntent = $paymentService->retrievePaymentIntent($paymentIntentId);

            if ($paymentIntent->status === PaymentIntent::STATUS_SUCCEEDED) {
                $leadsIds = json_decode($request->query('leads_ids'), true);
                $leadsService->updateStatus($leadsIds);

                return redirect()->route('leads.index')->with('success', 'Payment successful and leads updated.');
            } else {
                return redirect()->route('leads.index')->with('error', 'Payment failed or requires additional action.');
            }
        } catch (Exception $e) {
            return redirect()->route('leads.index')->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function completeCreditPurchase(Request $request, PaymentServiceInterface $paymentService, int $price): RedirectResponse {
        try {
            $paymentIntentId = $request->query('payment_intent');

            if (!$price) {
                //return redirect()->route('credits.checkout')->with('error', 'Invalid price value.');
                return redirect()->route('pages.dashboard');
            }

            $paymentIntent = $paymentService->retrievePaymentIntent($paymentIntentId);

            if ($paymentIntent->status === PaymentIntent::STATUS_SUCCEEDED) {
                $company = $this->authUserCompany();
                $amount = $paymentService->getCreditsAmount((int) $price);
                $paymentService->addCredits($company, $amount);
                return redirect()->route('leads.index')->with('success', 'Credits purchased successfully.');
            } else {
                return redirect()->route('credits.checkout')->with('error', 'Payment failed or requires additional action.');
            }
        } catch (Exception $e) {
            return redirect()->route('credits.checkout')->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function showCreditsCheckout10(): View
    {
        return view('credits.checkout_10');
    }

    public function showCreditsCheckout20(): View
    {
        return view('credits.checkout_20');
    }

    public function showCreditsCheckout50(): View
    {
        return view('credits.checkout_50');
    }

    public function showFailPage(): View
    {
        return view('stripe.fail');
    }

    private function purchase(
        PaymentServiceInterface  $paymentService,
        LeadsServiceInterface    $leadsService,
        PurchaseServiceInterface $purchaseService,
        array                    $validated,
        string                   $purchaseType
    ): RedirectResponse
    {
        $paymentIntent = $paymentService->createPaymentIntent($validated);

        switch ($paymentIntent->status) {
            case PaymentIntent::STATUS_REQUIRES_ACTION:
                session()->flash('trigger_3d_secure', $paymentIntent->client_secret);

                return redirect()->route('leads.index');
            case PaymentIntent::STATUS_SUCCEEDED:
                if ($purchaseType === 'leads') {
                    $leadsIds = json_decode($validated['leads_ids'], true);
                    $leadsService->updateStatus($leadsIds);
                    $purchaseService->create($validated);
                }

                if ($purchaseType === 'credits') {
                    $amount = $paymentService->getCreditsAmount($validated['price']);
                    $paymentService->addCredits($this->authUserCompany(), $amount);
                }

                return redirect()->route('leads.index');
            default:
                return redirect()->route('payment.failed');
        }
    }
}
