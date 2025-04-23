<?php

namespace App\Services\Opportunity;

use Illuminate\Pagination\LengthAwarePaginator;

interface OpportunityServiceInterface
{
    public function getOpportunitiesByLockStatus(bool $lockedStatus): LengthAwarePaginator;
}
