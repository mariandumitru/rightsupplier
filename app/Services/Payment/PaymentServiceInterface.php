<?php

namespace App\Services\Payment;

use App\Models\Company;

interface PaymentServiceInterface
{
    public const PRICE_10 = 10;
    public const PRICE_20 = 20;
    public const PRICE_50 = 50;
    public const PRICE_CREDITS_MAP = [
      self::PRICE_10 => 20,
      self::PRICE_20 => 50,
      self::PRICE_50 => 200,
    ];

    public const PAYMENT_STATUS_REQUIRES_PAYMENT_METHOD = 'requires_payment_method';
    public const PAYMENT_STATUS_REQUIRES_CONFIRMATION = 'requires_confirmation';
    public const PAYMENT_STATUS_REQUIRES_ACTION = 'requires_action';
    public const PAYMENT_STATUS_PROCESSING = 'processing';
    public const PAYMENT_STATUS_REQUIRES_CAPTURE = 'requires_capture';
    public const PAYMENT_STATUS_CANCELED = 'canceled';
    public const PAYMENT_STATUS_SUCCEEDED = 'succeeded';

    public const PAYMENT_STATUSES = [
        self::PAYMENT_STATUS_REQUIRES_PAYMENT_METHOD,
        self::PAYMENT_STATUS_REQUIRES_CONFIRMATION,
        self::PAYMENT_STATUS_REQUIRES_ACTION,
        self::PAYMENT_STATUS_PROCESSING,
        self::PAYMENT_STATUS_REQUIRES_CAPTURE,
        self::PAYMENT_STATUS_CANCELED,
        self::PAYMENT_STATUS_SUCCEEDED,
    ];

    public function createPaymentIntent(array $validated);

    public function addCredits(Company $company, int $amount): void;

    public function getCreditsAmount(int $price): int;
}
