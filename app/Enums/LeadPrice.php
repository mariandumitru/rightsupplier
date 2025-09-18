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
            $subcategoriesCount >= 1 && $subcategoriesCount <= 3 => self::Tier1->value,
            $subcategoriesCount >= 4 && $subcategoriesCount <= 6 => self::Tier2->value,
            $subcategoriesCount >= 7 && $subcategoriesCount <= 10 => self::Tier3->value,
            $subcategoriesCount >= 11 => self::Tier4->value,
        };
    }
}
