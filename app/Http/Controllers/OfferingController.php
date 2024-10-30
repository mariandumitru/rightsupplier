<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOfferingRequest;
use App\Models\Category;
use App\Models\Company;
use App\Models\Offering;
use App\Services\Offerings\OfferingsServiceInterface;
use App\Traits\AuthUser;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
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

    public function create(string $categorySlug): View
    {
        $category                  = Category::where('slug', $categorySlug)->firstOrFail();
        $company                   = $this->authUserCompany();
        $categories                = Category::all();

        $offeringsSubcategoriesIds = null;

        if ($company instanceof Company) {
            $offeringsSubcategoriesIds = $company->offerings()->pluck('subcategory_id')->toArray();
        }


        return view(
            'offerings.create',
            [
                'allCategories'             => $categories,
                'offeringsSubcategoriesIds' => $offeringsSubcategoriesIds ?? null,
                'company'                   => $company ?? null,
                'category'                  => $category,
            ]
        );
    }

    public function store(
        StoreOfferingRequest      $request,
        OfferingsServiceInterface $service,
    ): RedirectResponse
    {
        $company   = $this->authUserCompany();
        $validated = $request->validated();

        /** @var Category $category */
        $category = Category::findOrFail($validated['category_id']);

        try {
            $service->createOffering($validated);
        } catch (\Exception $e) {
            Log::error('ERROR: Unable to create offering: ' . $e->getMessage());

            return redirect()->route('error.generic');
        }


        if (isset($validated['keyword'])) {
            return redirect()->route('search.results', ['keyword' => $validated['keyword'], 'company' => $company]);
        }

        return redirect()->route('offerings.create', ['categorySlug' => $category->slug]);
    }

    public function delete(OfferingsServiceInterface $service, int $id): RedirectResponse
    {
        $offering = Offering::find($id);
        $service->delete($offering);

        return redirect()->route('offerings.index');
    }
}
