<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Lead;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Stripe\StripeClient;

class PaymentController extends Controller
{
    use AuthUser;

    public function processPayment(PaymentRequest $request): RedirectResponse
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $stripeClient = new StripeClient(env('STRIPE_SECRET'));
        $user         = $this->authUser();
        $leadsIds        = $request->validated();

        if (!$user->stripe_id) {
            $stripeCustomer  = $stripeClient->customers->create([
                                                                    'email' => $user->email,
                                                                ]);
            $user->stripe_id = $stripeCustomer->id;
            $user->save();
        }

        try {
            $paymentIntent = $stripeClient->paymentIntents->create([
                                                                       'customer'            => $user->stripe_id,
                                                                       'amount'              => 1000,
                                                                       'currency'            => 'eur',
                                                                       'payment_method'      => $request->payment_method,
                                                                       'confirmation_method' => 'manual',
                                                                       'confirm'             => true,
                                                                       'return_url'          => route('leads.index'),
                                                                   ]);

            if (!is_null($paymentIntent)) {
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
        return view('stripe.fails');
    }
}
