<?php

namespace App\Enums;

enum Bonus: int
{
    case AddFirstOfferBonus = 10;
    case Spent18CreditsBonus = 1;
    case Spent25CreditsBonus = 2;
    case Spent30CreditsBonus = 3;

    public static function getBySpentAmount(int $amount): int
    {
        return match ($amount) {
            LeadPrice::Tier2->value => self::Spent18CreditsBonus->value,
            LeadPrice::Tier3->value => self::Spent25CreditsBonus->value,
            LeadPrice::Tier4->value => self::Spent30CreditsBonus->value,
        };
    }
}
