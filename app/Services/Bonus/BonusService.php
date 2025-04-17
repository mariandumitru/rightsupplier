<?php

namespace App\Services\Bonus;


use App\Models\Bonus;
use App\Models\Lead;

class BonusService implements BonusServiceInterface
{
    public function create(int $userId, int $leadId, int $price): void
    {
        $lead  = Lead::find($leadId);
        $buyer = $lead->buyer;
        Bonus::create(
            [
                'user_id'       => $userId,
                'bonus_earned'  => self::PRICE_BONUS_EARNED_MAP[$price],
                'reason'        => sprintf('%s %s', $buyer->name, self::AMOUNT_REASON_MAP[$price]),
                'credits_spent' => $price,
            ]
        );
    }
}

