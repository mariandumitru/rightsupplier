<?php

namespace App\Enums;

enum Currency: string
{
    case RON = 'RON';
    case EUR = 'EUR';

    public static function allValues(): array
    {
        return [
            '🇷🇴 ' . self::RON->value => self::RON->value,
            '€ ' . self::EUR->value  => self::EUR->value,
        ];
    }
}
