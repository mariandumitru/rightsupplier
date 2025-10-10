<?php

namespace App\Factories;

use App\Dto\TransactionsHistoryDto;
use App\Enums\CreditsPack;
use App\Enums\Currency;
use App\Enums\LeadType;
use App\Enums\PaymentMethod;
use App\Traits\AuthUser;
use Carbon\Carbon;

class TransactionsHistoryDtoFactory
{
    use AuthUser;

    public static function buildForLead(int $userId, int $leadId, int $price): TransactionsHistoryDto
    {
        $productType = LeadType::getByPrice($price);

        return new TransactionsHistoryDto(
            userId:      $userId,
            productType: $productType,
            paymentType: PaymentMethod::Card->value,
            price:       $price,
            currency:    Currency::Eur->value,
            purchasedAt: Carbon::now(),
            leadId:      $leadId,
        );
    }

    public static function buildForCredits(int $userId, int $price): TransactionsHistoryDto
    {
        $productType = CreditsPack::getByPrice($price);

        return new TransactionsHistoryDto(
            userId:      $userId,
            productType: $productType,
            paymentType: PaymentMethod::Card->value,
            price:       $price,
            currency:    Currency::Eur->value,
            purchasedAt: Carbon::now(),
        );
    }
}
