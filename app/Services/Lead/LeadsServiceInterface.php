<?php

namespace App\Services\Lead;

use App\Models\Demand;
use App\Models\Lead;
use App\Models\Offering;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface LeadsServiceInterface
{
    public const STATUS_LEAD_UNLOCKED = 'unlocked';
    public const STATUS_LEAD_LOCKED   = 'locked';

    const MAX_COMPANIES_LIMIT = 500;


    public function create(Demand $demand, int $supplierId): Lead;

    public function bulkCreateFromDemand(Demand $demand): void;

    public function bulkCreateFromOffering(Offering $offering): void;

    public function getLockedLeads(): LengthAwarePaginator;

    public function getUnlockedLeads(): LengthAwarePaginator;

    public function getLeadsByStatus(string $status): LengthAwarePaginator;

    public function updateStatus(int $leadId): void;

    public function deleteDemandFromLeads(int $demandId): void;

    public function getPricePerTier(int $categoriesCount): int;

    public function checkIfTempOfferingCouldHaveLeads(Collection $tempOfferings): bool;
}
