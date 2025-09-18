<?php

namespace App\Services\Credit;

use App\Enums\Bonus;
use App\Enums\CreditsHistoryReasonType;
use App\Enums\LeadStatus;
use App\Models\Company;
use App\Models\CreditsHistory;
use App\Models\Lead;
use App\Models\User;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Exception;
use Illuminate\Support\Facades\Log;

class CreditService implements CreditServiceInterface
{
    public function __construct(private readonly LeadsServiceInterface $leadsService)
    {
    }

    use AuthUser;

    /**
     * @throws Exception
     */
    public function payForLead(array $validated): array
    {
        $company = $this->authUserCompany();
        $price   = $validated['price'];

        if ($company->credits < $price) {
            throw new Exception("You don't have enough credits to unlock this lead.");
        }

        $amountToSubtract = $price;
        $bonusAmount      = 0;

        if ($price > 10) {
            $bonusAmount      = Bonus::getBySpentAmount($price);
            $amountToSubtract = $price - $bonusAmount;
        }

        $company->subtractCredits($amountToSubtract);

        $lead = Lead::find($validated['lead_id']);
        $lead->update(['status' => LeadStatus::Unlocked->value]);

        return [
            'spent_amount' => $price,
            'bonus_amount' => $bonusAmount,
        ];
    }

    public function handleSuccessfulCreditsPurchase(int $purchasedAmount): void
    {
        $user    = $this->authUser();
        $company = $this->authUserCompany();
        $company->addCredits($purchasedAmount);

        try {
            $this->createHistory(
                $user,
                $purchasedAmount,
                CreditsHistoryReasonType::Purchase->value
            );
        } catch (Exception $e) {
            Log::error(sprintf('Create credits history failed : %s', $e->getMessage()));
        }
    }

    public function createHistoryForLeadPurchaseWithCredits(int $spentAmount, int $bonusAmount): void
    {
        $user = $this->authUser();

        try {
            $this->createHistory(
                $user,
                -$spentAmount,
                CreditsHistoryReasonType::Purchase->value
            );
        } catch (Exception $e) {
            Log::error(sprintf('Create credits history failed for spent amount: %s', $e->getMessage()));
        }

        try {
            $this->createHistory(
                $user,
                $bonusAmount,
                CreditsHistoryReasonType::getBonusReasonBySpentAmount($spentAmount),
            );
        } catch (Exception $e) {
            Log::error(sprintf('Create credits history failed for bonus amount: %s', $e->getMessage()));
        }
    }

    public function handleCreditsAllocationByRSAdmin(Company $company, int $allocatedAmount): void
    {
        $company->addCredits($allocatedAmount);

        try {
            $this->createHistory(
                $company->user,
                $allocatedAmount,
                CreditsHistoryReasonType::AllocatedByAdmin->value
            );
        } catch (Exception $e) {
            Log::error(sprintf('Create credits history failed for spent amount: %s', $e->getMessage()));
        }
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
