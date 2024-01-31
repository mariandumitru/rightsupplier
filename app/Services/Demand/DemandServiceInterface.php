<?php

namespace App\Services\Demand;

use App\Models\Demand;
use App\Services\Lead\LeadsServiceInterface;
use Illuminate\Support\Collection;

interface DemandServiceInterface
{
    public function createDemand(LeadsServiceInterface $leadsService, array $validated): void;
    public function delete(LeadsServiceInterface $leadsService, Demand $demand): void;
    public function getDemandsGroupedByCategory(): Collection;
}
