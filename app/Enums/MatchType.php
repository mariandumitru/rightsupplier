<?php

namespace App\Enums;

enum MatchType: string
{
    case Lead_1_3 = '1 - 3';
    case Lead_4_6 = '4 - 6';
    case Lead_7_10 = '7 - 10';
    case LeadOver10 = '10+';

    public static function getMatchPriceMap(): array
    {
        return [
            self::Lead_1_3->value   => LeadPrice::Tier1,
            self::Lead_4_6->value   => LeadPrice::Tier2,
            self::Lead_7_10->value  => LeadPrice::Tier3,
            self::LeadOver10->value => LeadPrice::Tier4,
        ];
    }
}
