<?php

namespace App\Http\Controllers;

use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\View\View;

class LeadController extends Controller
{
    use AuthUser;

    public function lockedIndex(LeadsServiceInterface $service): View
    {
        return view('leads.locked', ['company' => $this->authUserCompany(), 'leads' => $service->getLeadsByStatus('locked')]);
    }

    public function unlockedIndex(LeadsServiceInterface $service): View
    {
        return view('leads.unlocked', ['company' => $this->authUserCompany(), 'leads' => $service->getLeadsByStatus('unlocked')]);
    }
}
