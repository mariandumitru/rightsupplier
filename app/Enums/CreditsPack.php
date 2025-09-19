<?php

namespace App\Enums;

enum CreditsPack: string
{
    case Starter = 'Starter Pack';
    case Growth = 'Growth Pack';
    case Pro = 'Pro Pack';

    public static function getByPrice(int $price): string
    {
        return match ($price) {
            CreditsPrice::Starter->value => self::Starter->value,
            CreditsPrice::Growth->value => self::Growth->value,
            CreditsPrice::Pro->value => self::Pro->value,
        };
    }
}
