<?php

namespace App\Services\Purchase;

use App\Models\Company;

interface PurchaseServiceInterface
{
    public const EURO_UNIT   = 'euro';
    public const CREDIT_UNIT = 'credit';
    public const UNIT_TYPES  = [self::CREDIT_UNIT, self::EURO_UNIT];

    public function createFromCredit(array $data): void;
}
