<?php

namespace App\Services\Payment;

use App\Models\Company;
use App\Models\User;
use App\Services\Stripe\StripeService;
use App\Traits\AuthUser;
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

    /**
     * @throws ApiErrorException
     */
    public function confirmPaymentIntent(string $intentId, string $paymentMethodId): PaymentIntent
    {
        $this->stripeClient->paymentIntents->confirm(
            $intentId,
            [
                'payment_method' => $paymentMethodId,
            ]
        );

        return $this->stripeClient->paymentIntents->retrieve($intentId);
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
    private function createIntent(User $stripeCustomer, array $validated): PaymentIntent
    {
        return $this->stripeClient->paymentIntents
            ->create(
                [
                    'customer'                  => $stripeCustomer->stripe_id,
                    'amount'                    => $validated['price'] * 100, //in cents
                    'currency'                  => 'eur',
                    'payment_method'            => $validated['payment_method'],
                    'automatic_payment_methods' => [
                        'enabled'         => true,
                        'allow_redirects' => 'never',
                    ],
                ]
            );
    }
}
