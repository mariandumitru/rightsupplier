<?php

namespace App\Services\Demand;

use App\Models\Demand;
use App\Services\Lead\LeadsServiceInterface;

interface DemandServiceInterface
{
    public function createDemands(LeadsServiceInterface $leadsService, array $validated): void;

    public function delete(LeadsServiceInterface $leadsService, Demand $demand): void;
}
