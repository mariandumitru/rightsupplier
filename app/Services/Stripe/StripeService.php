<?php

namespace App\Services\Stripe;

use App\Models\User;
use Stripe\Exception\ApiErrorException;
use Stripe\StripeClient;

abstract class StripeService
{
    public StripeClient $stripeClient;

    public function __construct()
    {
        $this->stripeClient = new StripeClient(config('stripe.secret'));
    }

    /**
     * @throws ApiErrorException
     */
    public function createStripeCustomer(User $user): User
    {
        if (!$user->stripe_id) {
            $stripeCustomer = $this->stripeClient->customers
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
}
