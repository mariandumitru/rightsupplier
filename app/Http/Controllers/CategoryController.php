<?php

namespace App\Http\Controllers;

use App\Events\BuyerRequestsAdded;
use App\Http\Requests\AssignCategoriesToSupplierRequest;
use App\Http\Requests\AssignNeedToBuyerRequest;
use App\Models\Category;
use App\Services\Category\CategoryServiceInterface;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        return view('categories.index', ['allCategories' => Category::all()]);
    }

    public function show(int $id): View
    {
        $category = Category::find($id);

        return view('categories.show', ['category' => $category]);
    }

    public function listMyOfferedCategories(): View
    {
        $company    = $this->authUserCompany();
        $categories = $company->offeredCategories;

        return view('pages.offered_categories', ['categories' => $categories]);
    }

    public function listMyRequestedCategories(): View
    {
        $company    = $this->authUserCompany();
        $categories = $company->requestedCategories;

        return view('pages.requested_categories', ['categories' => $categories]);
    }

    public function showOfferCategories(): View
    {
        $categories           = Category::all();
        $currentCategoriesIds = $this->authUserCompany()->offeredCategories->pluck('id')->toArray();

        return view(
            'categories.forms.offer',
            [
                'allCategories'        => $categories,
                'currentCategoriesIds' => $currentCategoriesIds,
            ]
        );
    }

    public function offerCategories(
        AssignCategoriesToSupplierRequest $request,
        LeadsServiceInterface $leadsService,
    ): RedirectResponse
    {
        $validated = $request->validated();
        $leadsService->createOffering($validated);

        return redirect()->route('pages.dashboard');
    }

    public function showRequestCategories(): View
    {
        $categories           = Category::all();
        $currentCategoriesIds = $this->authUserCompany()->requestedCategories()->pluck('id')->toArray();

        return view(
            'categories.forms.request',
            [
                'allCategories'        => $categories,
                'currentCategoriesIds' => $currentCategoriesIds,
            ]
        );
    }

    public function requestCategories(
        AssignNeedToBuyerRequest $request,
        CategoryServiceInterface          $service
    ): RedirectResponse
    {
        $validated = $request->validated();
        $newDemand = $service->createDemand($validated);

        event(new BuyerRequestsAdded($newDemand->category_id));

        return redirect()->route('pages.dashboard');
    }
}
