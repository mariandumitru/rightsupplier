<?php

namespace App\Http\Controllers;

use App\Events\DemandCreatedEvent;
use App\Http\Requests\StoreDemandRequest;
use App\Models\Category;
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

    public function create(int $categoryId): View
    {
        $category                  = Category::find($categoryId);
        $company                   = $this->authUserCompany();
        $demandsSubcategoriesIds   = $company->demands()->pluck('subcategory_id')->toArray();

        return view(
            'demands.create',
            [
                'demandsSubcategoriesIds'   => $demandsSubcategoriesIds,
                'company'                   => $company,
                'category'                  => $category,
            ]
        );
    }

    public function store(
        StoreDemandRequest $request,
        DemandServiceInterface $service,
        LeadsServiceInterface $leadsService
    ): RedirectResponse
    {
        $validated = $request->validated();
        $service->createDemand($leadsService, $validated);

        return redirect()->route('demands.create', ['categoryId' => $validated['category_id']]);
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
