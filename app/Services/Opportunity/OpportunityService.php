<?php

namespace App\Services\Opportunity;

use App\Models\Opportunity;
use App\Traits\AuthUser;
use Illuminate\Pagination\LengthAwarePaginator;

class OpportunityService implements OpportunityServiceInterface
{
    use AuthUser;

    public function getOpportunitiesByLockStatus(bool $lockedStatus): LengthAwarePaginator
    {
        return Opportunity::with(['buyer.address', 'buyer.user', 'offering.subcategory', 'demand.subcategory'])
                          ->where('supplier_id', $this->authUserCompany()->id)
                          ->where('is_locked', $lockedStatus)
                          ->orderByDesc('created_at')
                          ->paginate(10);

    }
}
