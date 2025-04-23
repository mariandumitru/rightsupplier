<?php

namespace App\Http\Controllers;

use App\Services\Opportunity\OpportunityServiceInterface;
use App\Traits\AuthUser;
use Illuminate\View\View;

class OpportunityController extends Controller
{
    use AuthUser;

    public function unlockedIndex(OpportunityServiceInterface $service): View
    {
        $opportunities = $service->getOpportunitiesByLockStatus(true);

        return view('opportunities.unlocked', ['opportunities' => $opportunities]);
    }

    public function lockedIndex(OpportunityServiceInterface $service): View
    {
        $company       = $this->authUserCompany();
        $opportunities = $service->getOpportunitiesByLockStatus(false);

        return view('opportunities.locked', ['opportunities' => $opportunities, 'company' => $company]);
    }
}
