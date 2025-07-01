<?php

namespace App\Enums;

enum LeadPrice: int
{
    public static function getPricePerTier(int $subcategoriesCount): int
    {
        return match (true) {
            $subcategoriesCount >= 1 && $subcategoriesCount <= 3 => 10,
            $subcategoriesCount >= 4 && $subcategoriesCount <= 6 => 18,
            $subcategoriesCount >= 7 && $subcategoriesCount <= 10 => 25,
            $subcategoriesCount >= 11 => 30,
            default => 0,
        };
    }
}
