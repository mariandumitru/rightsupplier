<?php

namespace App\Http\Controllers;

use App\Services\Lead\LeadsServiceInterface;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function listMyLeads(LeadsServiceInterface $leadsService): View
    {
        $company            = $this->authUserCompany();
        $offeredCategoryIds = $company->offeredCategories->pluck('id')->toArray();
        $buyers = $leadsService->getLeads($offeredCategoryIds);

        return view(
            'pages.my_leads',
            [
                'buyers' => $buyers,
                'offeredCategoryIds' => $offeredCategoryIds,
            ]
        );
    }
}
