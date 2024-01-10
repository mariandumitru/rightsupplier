<?php

namespace App\Services\Payment;

use App\Models\Company;
use App\Models\User;
use Stripe\PaymentIntent;

interface PaymentServiceInterface
{
    public const CREDITS_PRICE_10  = 10;
    public const CREDITS_PRICE_20  = 20;
    public const CREDITS_PRICE_50  = 50;
    public const PRICE_CREDITS_MAP = [
        self::CREDITS_PRICE_10 => 20,
        self::CREDITS_PRICE_20 => 50,
        self::CREDITS_PRICE_50 => 200,
    ];

    public const PAYMENT_INTENT_STATUS_REQUIRES_PAYMENT_METHOD = 'requires_payment_method';
    public const PAYMENT_INTENT_STATUS_REQUIRES_CONFIRMATION = 'requires_confirmation';
    public const PAYMENT_INTENT_STATUS_REQUIRES_ACTION = 'requires_action';
    public const PAYMENT_INTENT_STATUS_PROCESSING       = 'processing';
    public const PAYMENT_INTENT_STATUS_REQUIRES_CAPTURE = 'requires_capture';
    public const PAYMENT_INTENT_STATUS_CANCELED  = 'canceled';
    public const PAYMENT_INTENT_STATUS_SUCCEEDED = 'succeeded';

    public const PAYMENT_INTENT_STATUSES = [
        self::PAYMENT_INTENT_STATUS_REQUIRES_PAYMENT_METHOD,
        self::PAYMENT_INTENT_STATUS_REQUIRES_CONFIRMATION,
        self::PAYMENT_INTENT_STATUS_REQUIRES_ACTION,
        self::PAYMENT_INTENT_STATUS_PROCESSING,
        self::PAYMENT_INTENT_STATUS_REQUIRES_CAPTURE,
        self::PAYMENT_INTENT_STATUS_CANCELED,
        self::PAYMENT_INTENT_STATUS_SUCCEEDED,
    ];

    public function createPaymentIntent(array $validated);

    public function confirmPaymentIntent(string $intentId, string $paymentMethodId): PaymentIntent;

    public function addCredits(Company $company, int $amount): void;

    public function getCreditsAmount(int $price): int;
}
