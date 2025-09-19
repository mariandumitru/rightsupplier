<?php

namespace App\Services\Credit;

use App\Models\Company;
use App\Models\User;

interface CreditServiceInterface
{
    public function payForLead(array $validated): array;

    public function createHistory(User $user, int $amount, string $reason, ?int $leadId = null): void;

    public function handleSuccessfulCreditsPurchase(int $purchasedAmount): void;

    public function createHistoryForLeadPurchaseWithCredits(int $leadId, int $spentAmount, int $bonusAmount = 0): void;

    public function handleCreditsAllocationByRSAdmin(Company $company, int $allocatedAmount): void;
}
