<?php

namespace App\Services\Lead;

use App\Models\Company;
use App\Models\Demand;
use App\Models\Lead;
use App\Models\Offering;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface LeadsServiceInterface
{
    public const int MAX_COMPANIES_LIMIT = 500;

    public function createLead(Demand $demand, int $supplierId): Lead;

    public function bulkCreateFromDemand(Demand $demand): void;

    public function bulkCreateFromOffering(Offering $offering): void;

    public function getLeadsByStatus(Company $company, string $status): LengthAwarePaginator;

    public function deleteDemandFromLeads(int $demandId): void;

    public function checkIfTempOfferingCouldHaveLeads(Collection $tempOfferings): bool;
}
