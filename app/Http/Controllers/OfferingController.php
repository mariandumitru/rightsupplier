<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOfferingRequest;
use App\Models\Category;
use App\Models\Lead;
use App\Models\Offering;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Offerings\OfferingsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OfferingController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        $company    = $this->authUserCompany();
        $offerings = $company->offerings;

        return view('offerings.index', ['offerings' => $offerings]);
    }

    public function show(int $id): View
    {
        $offering = Offering::find($id);

        if (is_null($offering)) {
            throw new \Exception('There is no category with this id');
        }

        return view('offerings.show', ['offering' => $offering]);
    }

    public function create(): View
    {
        $categories           = Category::all();
        $currentOfferingsIds = $this->authUserCompany()->offerings->pluck('id')->toArray();

        return view(
            'offerings.create',
            [
                'allCategories'        => $categories,
                'currentOfferingsIds' => $currentOfferingsIds,
            ]
        );
    }

    public function store(
        StoreOfferingRequest  $request,
        OfferingsServiceInterface $service,
    ): RedirectResponse
    {
        $validated = $request->validated();
        $service->createOffering($validated);

        return redirect()->route('offerings.index');
    }

        public function delete(int $categoryId, LeadsServiceInterface $leadsService): RedirectResponse
    {
        $company = $this->authUserCompany();
        $company->offerings()->detach($categoryId);
        $orphanedLeads = Lead::whereHas('demand', function ($query) use ($categoryId) {
            $query->where('subcategory_id', $categoryId);
        })->where('company_id', $company->id)->get();

        $leadsService->deleteOrphanedLeads($orphanedLeads);

        return redirect()->route('offerings.index');
    }
}
