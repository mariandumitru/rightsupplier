<?php

namespace App\Services\Credit;

use App\Enums\Product;
use App\Models\Company;
use App\Models\User;

interface CreditServiceInterface
{
    public const int CREDITS_PRICE_45  = 45;
    public const int CREDITS_PRICE_80  = 80;
    public const int CREDITS_PRICE_350 = 350;

    public const int PRICE_10 = 10;
    public const int PRICE_18 = 18;
    public const int PRICE_25 = 25;
    public const int PRICE_30 = 30;

    public const array PRICE_CREDITS_MAP = [
        self::CREDITS_PRICE_45  => 50,
        self::CREDITS_PRICE_80  => 100,
        self::CREDITS_PRICE_350 => 500,
    ];

    public const array PRICE_NAME_MAP = [
        self::CREDITS_PRICE_45  => Product::Starter_Pack->value,
        self::CREDITS_PRICE_80  => Product::GROWTH_PACK->value,
        self::CREDITS_PRICE_350 => Product::Pro_Pack->value,
    ];

    public function payForLead(array $validated): void;

    public function getCreditsAmount(int $price): int;

    public function addCredits(Company $company, int $amount): void;

    public function getPurchasedCreditPack(int $amount): string;

    public function createHistory(User $user, int $amount, string $reason, ?int $leadId = null): void;
}
