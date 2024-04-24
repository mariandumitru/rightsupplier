<?php

namespace App\Services\Demand;

use App\Models\Demand;
use App\Services\Lead\LeadsServiceInterface;
use Illuminate\Support\Collection;

interface DemandServiceInterface
{
    public function createDemand(LeadsServiceInterface $leadsService, array $validated): Demand;
    public function delete(LeadsServiceInterface $leadsService, Demand $demand): void;
    public function getDemandsGroupedByCategory(): Collection;
    public function getDemands(array $demandsIds): Collection;
}
