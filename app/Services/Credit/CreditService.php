<?php

namespace App\Services\Credit;

use App\Models\Company;
use App\Models\CreditsHistory;
use App\Models\User;
use App\Services\Bonus\BonusServiceInterface;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Purchase\PurchaseServiceInterface;
use App\Traits\AuthUser;
use Exception;

class CreditService implements CreditServiceInterface
{
    public function __construct(
        private readonly LeadsServiceInterface    $leadsService,
        private readonly PurchaseServiceInterface $purchaseService,
        private readonly BonusServiceInterface    $bonusService,
    )
    {
    }

    use AuthUser;

    /**
     * @throws Exception
     */
    public function payForLead(array $validated): void
    {
        $company = $this->authUserCompany();

        if ($company->credits < $validated['price']) {
            throw new Exception("You don't have enough credits to unlock this lead.");
        }

        $company->subtractCredits($validated['price']);

        $this->leadsService->updateStatus($validated['lead_id']);

        $this->bonusService->create($this->authUser()->id, $validated['lead_id'], $validated['price']);
    }

    public function getCreditsAmount(int $price): int
    {
        return self::PRICE_CREDITS_MAP[$price];
    }

    public function addCredits(Company $company, int $amount): void
    {
        $company->update(['credits' => $company->credits + $amount]);
    }

    public function getPurchasedCreditPack(int $amount): string
    {
        return self::PRICE_NAME_MAP[$amount];
    }

    public function createHistory(User $user, int $amount, string $reason, ?int $leadId = null): void
    {
        $existingHistory = $user->creditsHistory;
        $balanceAfter    = $existingHistory->isEmpty() ? $amount : $existingHistory->last()->balance_after + $amount;

        CreditsHistory::create(
            [
                'user_id'       => $user->id,
                'lead_id'       => $leadId,
                'amount'        => $amount,
                'reason'        => $reason,
                'balance_after' => $balanceAfter,
            ]
        );
    }
}
