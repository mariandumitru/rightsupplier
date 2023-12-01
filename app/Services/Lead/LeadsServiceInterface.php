<?php

namespace App\Services\Lead;

use App\Models\Demand;
use App\Models\Offering;
use Illuminate\Support\Collection;

interface LeadsServiceInterface
{
    public const STATUS_LEAD_UNLOCKED = 'unlocked';
    public const STATUS_LEAD_LOCKED   = 'locked';
    public const LEAD_STATUSES        = [self::STATUS_LEAD_LOCKED, self::STATUS_LEAD_UNLOCKED];

    const MAX_COMPANIES_LIMIT = 500;

    public function getLeads(array $offeringsIds): Collection;

    public function create(int $supplierId, int $demandId): void;

    public function bulkCreateFromDemand(Demand $demand): void;

    public function bulkCreateFromOffering(Offering $offering): void;

    public function getLeadsGroupedByCompany(): Collection;

    public function updateStatus(array $leadsIds): void;

    public function deleteOrphanedLeads(Collection $leads): void;
}
