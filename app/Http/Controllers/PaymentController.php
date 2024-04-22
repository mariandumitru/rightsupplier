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

    public function purchaseCredits(
        PurchaseCreditsRequest   $request,
        PaymentServiceInterface  $paymentService,
        LeadsServiceInterface    $leadsService,
        PurchaseServiceInterface $purchaseService
    ): RedirectResponse
    {
        $validated = $request->validated();
        try {
            return $this->purchase($paymentService, $leadsService, $purchaseService, $validated, 'credits');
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
            $paymentIntent   = $paymentService->retrievePaymentIntent($paymentIntentId);

            if ($paymentIntent->status === PaymentIntent::STATUS_SUCCEEDED) {
                $leadsIds = json_decode($request->query('leads_ids'), true);
                $leadsService->updateStatus($leadsIds);

                //$paymentService->createInvoice($this->authUser(), $paymentIntent, sprintf('Unlock lead for %d', $paymentIntent->amount));

                return redirect()->route('leads.index')->with('success', 'Payment successful and leads updated.');
            } else {
                return redirect()->route('leads.index')->with('error', 'Payment failed or requires additional action.');
            }
        } catch (Exception $e) {
            return redirect()->route('leads.index')->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function completeCreditPurchase(Request $request, PaymentServiceInterface $paymentService, int $price): RedirectResponse
    {
        try {
            $paymentIntentId = $request->query('payment_intent');

            if (!$price) {
                return redirect()->route(sprintf('credits.checkout-%s', $price))->with('error', 'Invalid price value.');
            }

            $paymentIntent = $paymentService->retrievePaymentIntent($paymentIntentId);

            if ($paymentIntent->status === PaymentIntent::STATUS_SUCCEEDED) {
                $company = $this->authUserCompany();
                $amount  = $paymentService->getCreditsAmount((int) $price);
                $paymentService->addCredits($company, $amount);

                //$paymentService->createInvoice($this->authUser(), $paymentIntent, sprintf('Credits purchase for %d eur', $price));

                return redirect()->route('leads.index')->with('success', 'Credits purchased successfully.');
            } else {
                return redirect()->route('process-payment.fail')->withErrors(['error' => 'Payment failed or requires additional action.']);
            }
        } catch (Exception $e) {
            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function showCreditsCheckout45(): View
    {
        $user = $this->authUser();

        return view('credits.checkout_45', ['user' => $user]);
    }

    public function showCreditsCheckout80(): View
    {
        $user = $this->authUser();

        return view('credits.checkout_80', ['user' => $user]);
    }

    public function showCreditsCheckout350(): View
    {
        $user = $this->authUser();

        return view('credits.checkout_350',  ['user' => $user]);
    }

    public function showFailPage(): View
    {
        return view('stripe.fail');
    }

    public function showBillingPortal(PaymentServiceInterface $paymentService): RedirectResponse
    {
        $session = $paymentService->createPortalSession($this->authUser());

        return redirect($session->url);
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

                if ($purchaseType === 'leads') {
                    return redirect()->route('leads.index');
                }

                if ($purchaseType === 'credits') {
                    $price = $validated['price'];

                    return redirect()->route(sprintf('credits.checkout-%s', $price))->with(['price' => $price]);
                }
            case PaymentIntent::STATUS_SUCCEEDED:
                if ($purchaseType === 'leads') {
                    $leadsIds = json_decode($validated['leads_ids'], true);
                    $leadsService->updateStatus($leadsIds);
                    $purchaseService->create($validated);
                }

                if ($purchaseType === 'credits') {
                    $price  = $validated['price'];
                    $amount = $paymentService->getCreditsAmount($price);
                    $paymentService->addCredits($this->authUserCompany(), $amount);

                    return redirect()->route('leads.index')->with('success', 'Credits purchased successfully.');
                }

                return redirect()->route('leads.index');
            default:
                return redirect()->route('payment.failed');
        }
    }
}
