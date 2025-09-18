<?php

namespace App\Enums;

enum CreditsAmount: int
{
    case Starter = 50;
    case Growth = 100;
    case Pro = 500;

    public static function getByPrice(int $price): int
    {
        return match ($price) {
            CreditsPrice::Starter->value => self::Starter->value,
            CreditsPrice::Growth->value => self::Growth->value,
            CreditsPrice::Pro->value => self::Pro->value,
            default => 0,
        };
    }
}
