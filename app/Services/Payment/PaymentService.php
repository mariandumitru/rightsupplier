<?php

namespace App\Services\Payment;

use App\Models\User;
use App\Traits\AuthUser;
use Stripe\Exception\ApiErrorException;
use Stripe\PaymentIntent;
use Stripe\StripeClient;

class PaymentService implements PaymentServiceInterface
{
    use AuthUser;

    /**
     * @throws ApiErrorException
     */
    public function createPaymentIntent(array $validated): PaymentIntent
    {
        $stripeClient  = new StripeClient(config('stripe.secret'));
        $user          = $this->authUser();
        $paymentMethod = $validated['payment_method'];

        $stripeCustomer = $this->createStripeCustomer($user, $stripeClient);

        return $this->createIntent($stripeClient, $stripeCustomer, $paymentMethod);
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
    private function createIntent(StripeClient $stripeClient, User $stripeCustomer, string $paymentMethod): PaymentIntent
    {
        return $stripeClient->paymentIntents
            ->create(
                [
                    'customer'            => $stripeCustomer->stripe_id,
                    'amount'              => 2000,
                    'currency'            => 'eur',
                    'payment_method'      => $paymentMethod,
                    'confirmation_method' => 'manual',
                    'confirm'             => true,
                    'return_url'          => route('leads.index'),
                ]
            );
    }
}
