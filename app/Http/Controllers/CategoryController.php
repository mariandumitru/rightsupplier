<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubcategoryRequest;
use App\Models\Category;
use App\Models\Subcategory;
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
        $category                  = Category::find($id);
        $company                   = $this->authUserCompany();
        $demandsSubcategoriesIds   = $company->demands()->pluck('subcategory_id')->toArray();
        $offeringsSubcategoriesIds = $company->offerings()->pluck('subcategory_id')->toArray();

        return view(
            'categories.show',
            [
                'demandsSubcategoriesIds'   => $demandsSubcategoriesIds,
                'offeringsSubcategoriesIds' => $offeringsSubcategoriesIds,
                'company'                   => $company,
                'category'                  => $category,
            ]
        );
    }

    public function storeSubcategory(StoreSubcategoryRequest $request): RedirectResponse
    {
        $validated              = $request->validated();
        $validated['image_url'] = $validated['image_url'] ?? 'https://t3.ftcdn.net/jpg/03/93/62/70/240_F_393627094_dXnC5nK40Oh0XlFTujQ48FnCikXeskAL.jpg';

        Subcategory::create($validated);

        return redirect()->route('offerings.create', ['categoryId' => $validated['category_id']]);
    }
}
