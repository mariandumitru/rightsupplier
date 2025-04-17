<?php

namespace App\Services\Credit;

use App\Models\Company;

interface CreditServiceInterface
{
    public const CREDITS_PRICE_45  = 45;
    public const CREDITS_PRICE_80  = 80;
    public const CREDITS_PRICE_350 = 350;

    public const int PRICE_10 = 10;
    public const int PRICE_18 = 18;
    public const int PRICE_25 = 25;
    public const int PRICE_30 = 30;

    public const STARTER_PACK = 'Starter Pack';
    public const GROWTH_PACK  = 'Growth Pack';
    public const PRO_PACK     = 'Pro Pack';

    public const PRICE_CREDITS_MAP = [
        self::CREDITS_PRICE_45  => 50,
        self::CREDITS_PRICE_80  => 100,
        self::CREDITS_PRICE_350 => 500,
    ];

    public const PRICE_NAME_MAP = [
        self::CREDITS_PRICE_45  => self::STARTER_PACK,
        self::CREDITS_PRICE_80  => self::GROWTH_PACK,
        self::CREDITS_PRICE_350 => self::PRO_PACK,
    ];

    public function pay(array $validated): void;

    public function getCreditsAmount(int $price): int;

    public function addCredits(Company $company, int $amount): void;

    public function getPurchasedCreditPack(int $amount): string;
}
