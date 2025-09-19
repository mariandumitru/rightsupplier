<?php

namespace App\Enums;

enum LeadType: string
{
    case LEAD_1_3 = "Lead 1-3";
    case Lead_4_6 = "Lead 4-6";
    case Lead_7_10 = "Lead 7-10";
    case Lead_OVER_10 = "Lead 10+";

    public static function getByPrice(int $price): string
    {
        return match ($price) {
            LeadPrice::Tier1->value => self::LEAD_1_3->value,
            LeadPrice::Tier2->value => self::Lead_4_6->value,
            LeadPrice::Tier3->value => self::Lead_7_10->value,
            LeadPrice::Tier4->value => self::Lead_OVER_10->value,
        };
    }
}
