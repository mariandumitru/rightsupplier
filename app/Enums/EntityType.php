<?php

namespace App\Enums;

enum EntityType: string
{
    case INDIVIDUAL = 'individual';
    case COMPANY = 'company';

    public static function all(): array
    {
        return [
            self::INDIVIDUAL->value,
            self::COMPANY->value,
        ];
    }
}
