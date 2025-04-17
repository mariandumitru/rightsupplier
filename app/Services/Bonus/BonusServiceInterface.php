<?php

namespace App\Services\Bonus;

use App\Services\Credit\CreditServiceInterface;

interface BonusServiceInterface
{
    public const int UNLOCK_WITH_10_CREDITS_AMOUNT = 1;
    public const int UNLOCK_WITH_18_CREDITS_AMOUNT = 1;
    public const int UNLOCK_WITH_25_CREDITS_AMOUNT = 2;
    public const int UNLOCK_WITH_30_CREDITS_AMOUNT = 3;

    public const string UNLOCK_WITH_10_CREDITS_REASON = 'unlocked with 10 credits';
    public const string UNLOCK_WITH_18_CREDITS_REASON = 'unlocked with 18 credits';
    public const string UNLOCK_WITH_25_CREDITS_REASON = 'unlocked with 25 credits';
    public const string UNLOCK_WITH_30_CREDITS_REASON = 'unlocked with 30 credits';

    public const array AMOUNT_REASON_MAP = [
        CreditServiceInterface::PRICE_10 => self::UNLOCK_WITH_10_CREDITS_REASON,
        CreditServiceInterface::PRICE_18 => self::UNLOCK_WITH_18_CREDITS_REASON,
        CreditServiceInterface::PRICE_25 => self::UNLOCK_WITH_25_CREDITS_REASON,
        CreditServiceInterface::PRICE_30 => self::UNLOCK_WITH_30_CREDITS_REASON,
    ];

    public const array PRICE_BONUS_EARNED_MAP = [
        CreditServiceInterface::PRICE_10 => self::UNLOCK_WITH_10_CREDITS_AMOUNT,
        CreditServiceInterface::PRICE_18 => self::UNLOCK_WITH_18_CREDITS_AMOUNT,
        CreditServiceInterface::PRICE_25 => self::UNLOCK_WITH_25_CREDITS_AMOUNT,
        CreditServiceInterface::PRICE_30 => self::UNLOCK_WITH_30_CREDITS_AMOUNT,
    ];

    public function create(int $userId, int $leadId, int $price): void;
}
