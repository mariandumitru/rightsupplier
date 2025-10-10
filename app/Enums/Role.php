<?php

namespace App\Enums;

enum Role: string
{
    case Seller = 'seller';
    case Buyer = 'buyer';
    case Admin = 'admin';

    public static function customerRoles(): array
    {
        return [
            self::Seller->value,
            self::Buyer->value,
        ];
    }

    public static function values(): array
    {
        return array_map(fn(self $role) => $role->value, self::cases());
    }
}
