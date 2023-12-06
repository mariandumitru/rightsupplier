<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Payment\PaymentServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    use AuthUser;

    public function processPayment(
        PaymentRequest          $request,
        PaymentServiceInterface $paymentService,
        LeadsServiceInterface   $leadsService
    ): RedirectResponse
    {
        $validated = $request->validated();
        try {
            $paymentIntent = $paymentService->createPaymentIntent($validated);
            if ($paymentIntent->status === 'succeeded') {
                $leadsIds = json_decode($validated['leads_ids'], true);
                $leadsService->updateStatus($leadsIds);
            }

            return redirect()->route('leads.index');
        } catch (\Exception $e) {
            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function showFailPage(): View
    {
        return view('stripe.fail');
    }
}
