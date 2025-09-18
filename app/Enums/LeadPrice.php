<?php

namespace App\Enums;

enum LeadPrice: int
{
    case Tier1 = 10;
    case Tier2 = 18;
    case Tier3 = 25;
    case Tier4 = 30;

    public static function getPricePerTier(int $subcategoriesCount): int
    {
        return match (true) {
            $subcategoriesCount >= 1 && $subcategoriesCount <= 3 => self::Tier1,
            $subcategoriesCount >= 4 && $subcategoriesCount <= 6 => self::Tier2,
            $subcategoriesCount >= 7 && $subcategoriesCount <= 10 => self::Tier3,
            $subcategoriesCount >= 11 => self::Tier4,
            default => 0,
        };
    }
}
