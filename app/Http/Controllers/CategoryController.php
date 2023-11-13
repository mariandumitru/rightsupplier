<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignCategoriesToSupplierRequest;
use App\Models\Category;
use App\Services\Category\CategoryServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        return view('categories.main', ['allCategories' => Category::all()]);
    }

    public function renderAddToSupplier(): View
    {
        $categories = Category::all();
        $currentCategoriesIds = $this->authUserCompany()->offeredCategories->pluck('id')->toArray();

        return view(
            'categories.forms.add_to_supplier',
            [
                'allCategories' => $categories,
                'currentCategoriesIds' => $currentCategoriesIds,
            ]
        );
    }

    public function addToSupplier(
        AssignCategoriesToSupplierRequest $request,
        CategoryServiceInterface          $service
    ): RedirectResponse
    {
        $validated = $request->validated();
        $service->assignToSupplier($validated);

        return redirect()->route('pages.dashboard');
    }
}
