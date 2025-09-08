<?php

namespace App\Services\Purchase;

interface PurchaseServiceInterface
{
    public const EURO_UNIT   = 'euro';
    public const CREDIT_UNIT = 'credit';
    public const UNIT_TYPES  = [self::CREDIT_UNIT, self::EURO_UNIT];

    public function create(array $data): void;
}
