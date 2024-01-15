<?php

namespace App\Http\Controllers;

use App\Events\DemandCreatedEvent;
use App\Http\Requests\StoreDemandRequest;
use App\Models\Demand;
use App\Services\Demand\DemandServiceInterface;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DemandController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        $existingDemands = $this->authUserCompany()->demands;

        return view(
            'demands.index', ['demands' => $existingDemands]
        );
    }

    public function store(StoreDemandRequest $request, DemandServiceInterface $service): RedirectResponse
    {
        $validated = $request->validated();
        $newDemands = $service->createDemands($validated);

        foreach ($newDemands as $newDemand) {
            event(new DemandCreatedEvent($newDemand));
        }

        return redirect()->route('categories.index');
    }

    public function delete(int $id, LeadsServiceInterface $leadsService): RedirectResponse
    {
        /** @var Demand $demand */
        $demand = Demand::find($id);
        $leads  = $demand->leads;
        $demand->delete();
        $leadsService->deleteOrphanedLeads($leads);

        return redirect()->route('demands.index');
    }
}
