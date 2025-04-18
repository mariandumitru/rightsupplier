<?php

namespace App\Http\Controllers;

use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\View\View;

class LeadController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        return view('leads.index');
    }

    public function lockedIndex(LeadsServiceInterface $service): View
    {
        return view('leads.locked', ['company' => $this->authUserCompany(), 'leads' => $service->getLockedLeads()]);
    }

    public function unlockedIndex(LeadsServiceInterface $service): View
    {
        return view('leads.unlocked', ['company' => $this->authUserCompany(), 'leads' => $service->getUnlockedLeads()]);
    }

    public function indexOld(LeadsServiceInterface $service): View
    {
        return view('leads.old_index', ['company' => $this->authUserCompany(), 'leads' => $service->getLockedLeads()]);
    }
}
