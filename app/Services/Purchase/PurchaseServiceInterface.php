<?php

namespace App\Services\Purchase;

use App\Models\Company;

interface PurchaseServiceInterface
{
    public const EURO_UNIT   = 'euro';
    public const CREDIT_UNIT = 'credit';
    public const UNIT_TYPES  = [self::CREDIT_UNIT, self::EURO_UNIT];

    public function createForLead(array $data, ?string $paymentType = null): void;

    public function createForCreditPack(array $data): void;
}
