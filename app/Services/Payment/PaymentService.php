<?php

namespace App\Services\Payment;

use App\Models\Company;
use App\Models\User;
use App\Services\Stripe\StripeService;
use App\Traits\AuthUser;
use Exception;
use Stripe\BillingPortal\Session;
use Stripe\Exception\ApiErrorException;
use Stripe\PaymentIntent;
use Stripe\StripeClient;

class PaymentService extends StripeService implements PaymentServiceInterface
{
    use AuthUser;

    /**
     * @throws ApiErrorException
     */
    public function createPaymentIntent(array $validated): PaymentIntent
    {
        $user           = $this->authUser();
        $stripeCustomer = $this->createStripeCustomer($user, $this->stripeClient);

        return $this->createIntent($stripeCustomer, $validated);
    }

    public function addCredits(Company $company, int $amount): void
    {
        $company->update(['credits' => $company->credits + $amount]);
    }

    public function getCreditsAmount(int $price): int
    {
        return self::PRICE_CREDITS_MAP[$price];
    }

    /**
     * @throws ApiErrorException
     */
    public function retrievePaymentIntent(string $intentId): PaymentIntent
    {
        return $this->stripeClient->paymentIntents->retrieve($intentId);
    }

    /**
     * @throws ApiErrorException
     * @throws Exception
     */
    public function createInvoice(User $user, PaymentIntent $paymentIntent, string $productName): void
    {
        $product = $this->stripeClient
            ->products
            ->create(
                [
                    'name' => $productName . '-test',
                ]
            );

        $price = $this->stripeClient
            ->prices
            ->create(
                [
                    'product'     => $product->id,
                    'unit_amount' => $paymentIntent->amount,
                    'currency'    => 'eur',
                ]
            );

        $invoice = $this->stripeClient
            ->invoices
            ->create(
                [
                    'customer' => $user->stripe_id,
                    'auto_advance' => false,
                    'collection_method' => 'charge_automatically',
                    'currency' => 'eur',
                ]
            );

        $this->stripeClient
            ->invoiceItems
            ->create(
                [
                    'customer' => $user->stripe_id,
                    'price'    => $price->id,
                    'invoice'  => $invoice->id,
                ]
            );

        $finalizedInvoice = $this->stripeClient
            ->invoices
            ->finalizeInvoice($invoice->id, []);

    }

    public function createPortalSession(User $user): Session
    {
        return $this->stripeClient->billingPortal->sessions->create(
            [
                'customer' => $user->stripe_id,
                'return_url' => route('pages.dashboard')
            ]
        );
    }

    /**
     * @throws ApiErrorException
     */
    private function createStripeCustomer(User $user, StripeClient $stripeClient): User
    {
        if (!$user->stripe_id) {
            $stripeCustomer = $stripeClient->customers
                ->create(
                    [
                        'name'  => $user->getFullName(),
                        'email' => $user->email,
                    ]

                );

            $user->stripe_id = $stripeCustomer->id;
            $user->save();
        }

        return $user;
    }

    /**
     * @throws ApiErrorException
     */
    private function createIntent(User $stripeCustomer, array $validated): PaymentIntent
    {
        return $this->stripeClient->paymentIntents->create(
            [
                'customer'            => $stripeCustomer->stripe_id,
                'amount'              => $validated['price'] * 100, // in cents
                'currency'            => 'eur',
                'payment_method'      => $validated['payment_method'],
                'confirm'             => true,
                'confirmation_method' => 'automatic',
                'return_url'          => route('payment.complete'),
                'receipt_email'       => $stripeCustomer->email,
            ]
        );
    }
}
