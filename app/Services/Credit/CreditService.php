<?php

namespace App\Services\Credit;

use App\Models\Company;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Purchase\PurchaseServiceInterface;
use App\Traits\AuthUser;
use Exception;

class CreditService implements CreditServiceInterface
{
    public function __construct(
        private readonly LeadsServiceInterface $leadsService,
        private readonly PurchaseServiceInterface $purchaseService
    ){}

    use AuthUser;

    /**
     * @throws Exception
     */
    public function pay(array $validated): void
    {
        $company = $this->authUserCompany();

        if ($company->credits < $validated['sum']) {
            throw new Exception("You don't have enough credits to unlock this lead.");
        }

        $company->update(['credits' => $company->credits - $validated['sum']]);

        $leadsIds = json_decode($validated['leads_ids'], true);
        $this->leadsService->updateStatus($leadsIds);

        $this->purchaseService->create($validated);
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
}
