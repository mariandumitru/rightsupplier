<?php

namespace App\Enums;

enum PurchaseType: string
{
    case Lead = 'lead';
    case CreditPack = 'credit_pack';
}
