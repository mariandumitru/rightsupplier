<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOfferingRequest;
use App\Models\Category;
use App\Models\Offering;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Offerings\OfferingsServiceInterface;
use App\Services\Search\SearchServiceInterface;
use App\Traits\AuthUser;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OfferingController extends Controller
{
    use AuthUser;

    public function index(OfferingsServiceInterface $service): View
    {
        $groupedOfferings = $service->getOfferingsGroupedByCategory();

        return view('offerings.index', ['offerings' => $groupedOfferings]);
    }

    /**
     * @throws Exception
     */
    public function show(int $id): View
    {
        $offering = Offering::find($id);

        if (is_null($offering)) {
            throw new Exception('There is no category with this id');
        }

        return view('offerings.show', ['offering' => $offering]);
    }

    public function create(int $categoryId): View
    {
        $category                  = Category::find($categoryId);
        $company                   = $this->authUserCompany();
        $categories                = Category::all();
        $offeringsSubcategoriesIds = $company->offerings()->pluck('subcategory_id')->toArray();

        return view(
            'offerings.create',
            [
                'allCategories'             => $categories,
                'offeringsSubcategoriesIds' => $offeringsSubcategoriesIds,
                'company'                   => $company,
                'category'                  => $category,
            ]
        );
    }

    public function store(
        StoreOfferingRequest      $request,
        OfferingsServiceInterface $service,
        LeadsServiceInterface     $leadsService,
        SearchServiceInterface    $searchService
    ): RedirectResponse|View
    {
        $company   = $this->authUserCompany();
        $validated = $request->validated();
        $service->createOffering($leadsService, $validated);

        if (isset($validated['keyword'])) {
            return redirect()->route('search.results', ['keyword' => $validated['keyword'], 'company' => $company]);
        }

        return redirect()->route('offerings.index');
    }

    public function delete(
        OfferingsServiceInterface $service,
        LeadsServiceInterface     $leadsService,
        int                       $id
    ): RedirectResponse
    {
        $offering = Offering::find($id);
        $service->delete($leadsService, $offering);

        return redirect()->route('offerings.index');
    }
}
