<?php

namespace App\Services\Stripe;

use App\Models\User;
use Stripe\Exception\ApiErrorException;
use Stripe\Exception\InvalidRequestException;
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
        $stripeId = $user->stripe_id;

        if ($stripeId) {
            try {
                $customer = $this->stripeClient->customers->retrieve($stripeId);
                if (!empty($customer) && empty($customer->deleted)) {
                    return $user;
                }
            } catch (InvalidRequestException $e) {
            }
        }

        $stripeCustomer = $this->stripeClient->customers->create(
            [
                'name'  => $user->getFullName(),
                'email' => $user->email,
            ]
        );


        $user->stripe_id = $stripeCustomer->id;
        $user->save();

        return $user;
    }
}
