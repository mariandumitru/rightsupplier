<?php

namespace App\Http\Controllers;

use App\Dto\Invoice\ResponseInvoiceDto;
use App\Mail\NewPayment;
use App\Models\Company;
use App\Models\Lead;
use App\Services\Invoice\InvoicingServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Stripe\Event;
use Stripe\Exception\SignatureVerificationException;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    use AuthUser;

    public function handleWebhook(
        InvoicingServiceInterface $invoicingService,
        Request                   $request
    ): Response|RedirectResponse
    {
        $payload   = $request->getContent();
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
                try {
                    $paymentIntent = $event->data->object;
                    $data          = [
                        'price'          => $paymentIntent->amount_received / 100,
                        'description'    => $paymentIntent->description,
                        'lead_id'        => $paymentIntent->metadata->lead_id ?? null,
                        'supplier_email' => $paymentIntent->receipt_email,
                        'currency'       => $paymentIntent->currency,
                    ];

                    Log::error('Payment Intent Succeeded', $data);

                    $lead = Lead::find($data['lead_id']);
                    /** @var Company $supplier */
                    $supplier = $lead?->supplier;

                    /** @var ResponseInvoiceDto $responseInvoiceDto */
                    $responseInvoiceDto = $invoicingService->createInvoice($supplier->user->billingProfile, $data);

                    if ($responseInvoiceDto->status !== 200) {
                        Log::error('OblioClient Error: ' . $responseInvoiceDto->statusMessage);
                    }

                    Mail::to(env('ADMIN_EMAIL'))->send(new NewPayment($data));
                } catch (\Throwable $t) {
                    Log::error('Unable to send email from StripeWebhookController: ' . $t->getMessage());
                }

                break;
            default:
        }

        return response('Webhook Handled', 200);
    }
}
