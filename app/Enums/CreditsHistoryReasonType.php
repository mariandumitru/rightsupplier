<?php

namespace App\Enums;

enum CreditsHistoryReasonType: string
{
    case Initial = 'Initial credits import';
    case Purchase = 'Purchase';
    case Spend = 'Spend';
    case AddFirstOfferBonus = 'Add first offer bonus';
    case Spent10CreditsBonus = 'Spent 10 credits bonus';
    case Spent18CreditsBonus = 'Spent 18 credits bonus';
    case Spent25CreditsBonus = 'Spent 25 credits bonus';
    case Spent30CreditsBonus = 'Spent 30 credits bonus';
}
