<?php

namespace App\Enums;

enum CreditsPack: string
{
    case Starter = 'Growth Pack';
    case Growth = 'Pro Pack';
    case Pro = 'Starter Pack';

    public static function getByPrice(int $price): string
    {
        return match ($price) {
            CreditsPrice::Starter->value => self::Starter->value,
            CreditsPrice::Growth->value => self::Growth->value,
            CreditsPrice::Pro->value => self::Pro->value,
        };
    }
}
