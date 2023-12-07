<?php

namespace App\Services\Payment;

use App\Models\Company;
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

        $stripeCustomer = $this->createStripeCustomer($user, $stripeClient);

        return $this->createIntent($stripeClient, $stripeCustomer, $validated);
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
    private function createIntent(StripeClient $stripeClient, User $stripeCustomer, array $validated): PaymentIntent
    {
        return $stripeClient->paymentIntents
            ->create(
                [
                    'customer'            => $stripeCustomer->stripe_id,
                    'amount'              => $validated['price'] * 100, //in cents
                    'currency'            => 'eur',
                    'payment_method'      => $validated['payment_method'],
                    'confirmation_method' => 'manual',
                    'confirm'             => true,
                    'return_url'          => route('leads.index'),
                ]
            );
    }
}
