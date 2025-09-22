<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class LeadController extends Controller
{
    use AuthUser;

    public function lockedIndex(LeadsServiceInterface $service): View
    {
        $company = $this->authUserCompany();
        try {
            $leads = $service->getLeadsByStatus($company, 'locked');
        } catch (\Exception $e) {
            Log::error('Error displaying locked leads. Got: ' . $e->getMessage());

            return view('errors.generic');
        }

        return view('leads.locked', ['company' => $company, 'leads' => $leads]);
    }

    public function unlockedIndex(LeadsServiceInterface $service): View
    {
        $company = $this->authUserCompany();
        try {
            $leads = $service->getLeadsByStatus($company, 'unlocked');
        } catch (\Exception $e) {
            Log::error('Error displaying unlocked leads. Got: ' . $e->getMessage());

            return view('errors.generic');
        }

        return view('leads.unlocked', ['company' => $this->authUserCompany(), 'leads' => $leads]);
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
