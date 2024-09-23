<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDemandRequest;
use App\Http\Requests\UpdateDemandRequest;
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

    public function index(DemandServiceInterface $service): View
    {
        $demands = $service->getDemandsGroupedByCategory();

        return view(
            'demands.index', ['demandsGrouped' => $demands]
        );
    }

    public function create(int $categoryId): View
    {
        $category                = Category::find($categoryId);
        $company                 = $this->authUserCompany();
        $demandsSubcategoriesIds = $company->demands()->pluck('subcategory_id')->toArray();

        return view(
            'demands.create',
            [
                'demandsSubcategoriesIds' => $demandsSubcategoriesIds,
                'company'                 => $company,
                'category'                => $category,
            ]
        );
    }

    public function store(
        StoreDemandRequest     $request,
        DemandServiceInterface $service,
        LeadsServiceInterface  $leadsService,
    ): RedirectResponse|View
    {
        $validated = $request->validated();
        $service->createDemand($leadsService, $validated);

        if (isset($validated['keyword'])) {
            return redirect()->route('search.results', ['keyword' => $validated['keyword'], 'company' => $this->authUserCompany()]);
        }

        return redirect()->route('demands.create', ['categoryId' => $validated['category_id']]);
    }

    public function update(UpdateDemandRequest $request, int $id): RedirectResponse
    {
        $validated = $request->validated();
        $demand    = Demand::find($id);
        $demand->update($validated);

        return redirect()->route('demands.index');
    }

    public function delete(int $id, LeadsServiceInterface $leadsService): RedirectResponse
    {
        /** @var Demand $demand */
        $demand = Demand::find($id);
        $leadsService->deleteDemandFromLeads($demand->id);

        $demand->delete();

        return redirect()->route('demands.index');
    }


//    --------------------------------- ADMIN ------------------------------------------------------------------

    public function indexForAdmin(): View
    {
        $demands = Demand::with('buyer')->get()->groupBy('company_id');

        return view('admin.demands.index', ['demands' => $demands]);
    }

    public function createForAdmin(int $categoryId): View
    {
        $category                = Category::find($categoryId);
        $company                 = $this->authUserCompany();
        $demandsSubcategoriesIds = $company->demands()->pluck('subcategory_id')->toArray();

        return view(
            'demands.create',
            [
                'demandsSubcategoriesIds' => $demandsSubcategoriesIds,
                'company'                 => $company,
                'category'                => $category,
            ]
        );
    }

    public function storeForAdmin(
        StoreDemandRequest     $request,
        DemandServiceInterface $service,
        LeadsServiceInterface  $leadsService,
    ): RedirectResponse|View
    {
        $validated = $request->validated();
        $service->createDemand($leadsService, $validated);

        if (isset($validated['keyword'])) {
            return redirect()->route('search.results', ['keyword' => $validated['keyword'], 'company' => $this->authUserCompany()]);
        }

        return redirect()->route('demands.create', ['categoryId' => $validated['category_id']]);
    }
}
