<?php

namespace App\Services\Demand;

use App\Models\Demand;

interface DemandServiceInterface
{
    public function createDemand(array $validated): Demand;
}
