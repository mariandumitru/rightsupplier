<?php

namespace App\Http\Controllers;

use App\Events\DemandCreatedEvent;
use App\Http\Requests\StoreDemandRequest;
use App\Services\Demand\DemandServiceInterface;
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
        $newDemand = $service->createDemand($validated);

        event(new DemandCreatedEvent($newDemand));

        return redirect()->route('pages.dashboard');
    }
}
