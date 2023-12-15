<?php

namespace App\Http\Controllers;

use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\View\View;

class LeadController extends Controller
{
    use AuthUser;

    public function index(LeadsServiceInterface $service): View
    {
        $leadsGroupedByCompany = $service->getLeadsGroupedByCompany();

        return view(
            'leads.index',
            [
                'company' => $this->authUserCompany(),
                'companiesWithCategories' => $leadsGroupedByCompany,
            ]
        );
    }
}
