<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateSubcategoryRequest;
use App\Services\Subcategory\SubcategoryServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubcategoryController extends Controller
{
    public function index(SubcategoryServiceInterface $subcategoryService, ?int $categoryId = null): View
    {
        $products = $subcategoryService->getByCategory($categoryId);

        return view('products.index', compact('products'));
    }

    public function store(StoreCategoryRequest $request, SubcategoryServiceInterface $subcategoryService): RedirectResponse
    {
        $subcategoryService->create($request->validated());

        return redirect()->route('products.index');
    }

    public function update(UpdateSubcategoryRequest $request, SubcategoryServiceInterface $subcategoryService, int $id): RedirectResponse
    {
        $subcategoryService->update($id, $request->validated());

        return redirect()->route('products.index');
    }
}
