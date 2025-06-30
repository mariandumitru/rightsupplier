<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Stripe\Event;
use Stripe\Exception\SignatureVerificationException;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    public function handleWebhook(Request $request): Response
    {
        $payload = $request->getContent();
        $sigHeader = $request->server('HTTP_STRIPE_SIGNATURE');

        try {
            $event = Event::constructFrom(
                json_decode($payload, true),
                $sigHeader,
            );
        } catch (UnexpectedValueException $e) {
            Log::error('Stripe Webhook Error: Invalid payload.', ['exception' => $e]);
            return response('Invalid payload', 400);
        } catch (SignatureVerificationException $e) {
            Log::error('Stripe Webhook Error: Invalid signature.', ['exception' => $e]);
            return response('Invalid signature', 400);
        }

        // Handle the event
        switch ($event->type) {
            case 'payment_intent.succeeded':
                $paymentIntent = $event->data->object;

                Log::error('PaymentIntent Succeeded:', ['id' => $paymentIntent->id]);

//                $user = User::where('stripe_id', $paymentIntent->customer)->first();
//
//                if ($user) {
//                    Mail::to($user)->send(new PaymentSucceeded($paymentIntent));
//
//                } else {
//                    Log::error('Stripe Webhook: User not found for customer ID.', ['customer_id' => $paymentIntent->customer]);
//                }

                break;
            default:
        }

        return response('Webhook Handled', 200);
    }
}
