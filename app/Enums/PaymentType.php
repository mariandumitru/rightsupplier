<?php

namespace App\Enums;

enum PaymentType: string
{
    case Card = 'card';
    case Credit = 'credit';
    case BankTransfer = 'bank_transfer';

    public static function labels(): array
    {
        return [
            self::Card->value         => 'Credit/Debit Card',
            self::Credit->value       => 'Using Credits',
            self::BankTransfer->value => 'Bank Transfer',
        ];
    }
}
