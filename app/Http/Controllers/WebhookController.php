<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\PaymentSucceededNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Stripe\Exception\SignatureVerificationException;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Stripe\Webhook;
use UnexpectedValueException;

class WebhookController extends Controller
{
    public function handlePaymentIntent(Request $request): View|JsonResponse
    {
        Stripe::setApiKey(config('stripe.secret'));
        $payload         = $request->getContent();
        $signatureHeader = $request->header('Stripe-Signature');

        try {
            $event = Webhook::constructEvent(
                $payload,
                $signatureHeader,
                config('stripe.payment_intent_webhook_secret')
            );
        } catch (UnexpectedValueException|SignatureVerificationException $e) {
            return view('stripe.fail', ['error' => $e->getMessage()]);
        }

        if ($event->type == 'payment_intent.succeeded') {

            /** @var PaymentIntent $paymentIntent */
            $paymentIntent = $event->data->object;
            $email         = $paymentIntent->customer->email;

            /** @var User $user */
            $user = User::where('email', $email)->first();
            $user->notify(new PaymentSucceededNotification($user->company));

        }

        return response()->json(['status' => 'success']);
    }
}
