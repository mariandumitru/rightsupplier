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
        $category = Category::find($id);

        return view(
            'categories.show',
            [
                'company' => $this->authUserCompany(),
                'category' => $category
            ]
        );
    }

    public function storeSubcategory(StoreSubcategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['image_url'] = $validated['image_url'] ?? 'https://t3.ftcdn.net/jpg/03/93/62/70/240_F_393627094_dXnC5nK40Oh0XlFTujQ48FnCikXeskAL.jpg';

        Subcategory::create($validated);

        return redirect()->route('category.show', ['id' => $validated['category_id']]);
    }
}
