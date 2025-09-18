<?php

namespace App\Enums;

enum CreditsHistoryReasonType: string
{
    case Initial = 'Initial credits import';
    case AllocatedByAdmin = 'Allocated by RightSupplier Admin';
    case Purchase = 'Purchase';
    case Spend = 'Spend';
    case AddFirstOfferBonus = 'Add first offer bonus';
    case Spent18CreditsBonus = 'Spent 18 credits bonus';
    case Spent25CreditsBonus = 'Spent 25 credits bonus';
    case Spent30CreditsBonus = 'Spent 30 credits bonus';

    public static function getBonusReasonBySpentAmount(int $spentAmount): string
    {
        return match ($spentAmount) {
            LeadPrice::Tier2->value => self::Spent18CreditsBonus->value,
            LeadPrice::Tier3->value => self::Spent25CreditsBonus->value,
            LeadPrice::Tier4->value => self::Spent30CreditsBonus->value,
        };
    }
}
