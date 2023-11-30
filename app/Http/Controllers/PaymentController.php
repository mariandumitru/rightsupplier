<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Lead;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Stripe\Stripe;
use Stripe\StripeClient;

class PaymentController extends Controller
{
    use AuthUser;

    public function processPayment(PaymentRequest $request): RedirectResponse
    {
        $stripeClient = new StripeClient(env('STRIPE_SECRET'));
        $user         = $this->authUser();
        $validated    = $request->validated();
        $leadsIds = json_decode($validated['leads_ids'], true);

        if (!$user->stripe_id) {
            $stripeCustomer  = $stripeClient->customers->create([
                                                                    'name'  => $user->getFullName(),
                                                                    'email' => $user->email,
                                                                ]);
            $user->stripe_id = $stripeCustomer->id;
            $user->save();
        }

        try {
            $paymentIntent = $stripeClient->paymentIntents->create([
                                                                       'customer'            => $user->stripe_id,
                                                                       'amount'              => 2000,
                                                                       'currency'            => 'eur',
                                                                       'payment_method'      => $validated['payment_method'],
                                                                       'confirmation_method' => 'manual',
                                                                       'confirm'             => true,
                                                                       'return_url'          => route('leads.index'),
                                                                   ]);

            if ($paymentIntent->status === 'succeeded') {
                foreach ($leadsIds as $leadId) {
                    $lead = Lead::find($leadId);
                    $lead->update(['status' => LeadsServiceInterface::STATUS_LEAD_UNLOCKED]);
                }
            }


            return redirect()->route('leads.index');
        } catch (\Exception $e) {
            return redirect()->route('process-payment.fail', ['error' => $e->getMessage()]);
        }
    }

    public function showFailPage(): View
    {
        return view('stripe.fail');
    }
}
