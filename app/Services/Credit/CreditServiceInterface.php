<?php

namespace App\Services\Credit;

use App\Models\Company;
use App\Models\User;

interface CreditServiceInterface
{
    public const int PRICE_10 = 10;
    public const int PRICE_18 = 18;
    public const int PRICE_25 = 25;
    public const int PRICE_30 = 30;

    public function payForLead(array $validated): array;

    public function createHistory(User $user, int $amount, string $reason, ?int $leadId = null): void;

    public function handleSuccessfulCreditsPurchase(int $purchasedAmount): void;

    public function createHistoryForLeadPurchaseWithCredits(int $spentAmount, int $bonusAmount): void;

    public function handleCreditsAllocationByRSAdmin(Company $company, int $allocatedAmount): void;
}
