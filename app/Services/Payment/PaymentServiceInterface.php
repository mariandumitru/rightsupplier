<?php

namespace App\Services\Payment;

use App\Models\Company;
use App\Models\User;
use App\Services\File\FileServiceInterface;
use App\Services\Lead\LeadsServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Stripe\BillingPortal\Session;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;

interface PaymentServiceInterface
{
    public const CREDITS_PRICE_45  = 45;
    public const CREDITS_PRICE_80  = 80;
    public const CREDITS_PRICE_350 = 350;
    public const PRICE_CREDITS_MAP = [
        self::CREDITS_PRICE_45  => 50,
        self::CREDITS_PRICE_80  => 100,
        self::CREDITS_PRICE_350 => 500,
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

    public function retrievePaymentIntent(string $intentId): PaymentIntent;

    public function retrievePaymentMethod(string $id): PaymentMethod;

    public function addCredits(Company $company, int $amount): void;

    public function getCreditsAmount(int $price): int;

    public function createInvoice(User $user, PaymentIntent $paymentIntent, string $productName): void;

    public function createPortalSession(User $user): Session;

    public function executePayment(array $validated): array;

    public function finishLeadPayment(string $paymentIntentId, array $leadsIds): array;

    public function finishCreditPayment(string $paymentIntentId, int $price): array;
}
