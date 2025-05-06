<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\View\View;

class LeadController extends Controller
{
    use AuthUser;

    public function lockedIndex(LeadsServiceInterface $service): View
    {
        $company = $this->authUserCompany();

        return view('leads.locked', ['company' => $company, 'leads' => $service->getLeadsByStatus($company, 'locked')]);
    }

    public function unlockedIndex(LeadsServiceInterface $service): View
    {
        $company = $this->authUserCompany();

        return view('leads.unlocked', ['company' => $this->authUserCompany(), 'leads' => $service->getLeadsByStatus($company, 'unlocked')]);
    }


    /** ADMIN */

    public function lockedIndexPerSeller(LeadsServiceInterface $service, Company $company): View
    {
        return view('admin.leads.locked', ['company' => $company, 'leads' => $service->getLeadsByStatus($company, 'locked')]);
    }

    public function unlockedIndexPerSeller(LeadsServiceInterface $service, Company $company): View
    {
        return view('admin.leads.unlocked', ['company' => $company, 'leads' => $service->getLeadsByStatus($company, 'unlocked')]);
    }
}
