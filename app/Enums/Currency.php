<?php

namespace App\Enums;

enum Currency: string
{
    case Ron = 'RON';
    case Eur = 'EUR';
    case Credit = 'CREDIT';

    public static function allValues(): array
    {
        return [
            '🇷🇴 ' . self::Ron->value     => self::Ron->value,
            '€ ' . self::Eur->value      => self::Eur->value,
            'CRD ' . self::Credit->value => self::Credit->value,
        ];
    }
}
