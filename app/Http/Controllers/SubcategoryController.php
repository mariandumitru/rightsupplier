<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubcategoryRequest;
use App\Models\Category;
use App\Models\Demand;
use App\Models\Offering;
use App\Models\PendingSubcategory;
use App\Models\Subcategory;
use App\Services\Subcategory\SubcategoryServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubcategoryController extends Controller
{
    public function create(int $pendingSubcategoryId):View
    {
        $pendingSubcategory = PendingSubcategory::find($pendingSubcategoryId);
        $categories = Category::all();

        return view(
            'admin.subcategories.create',
            [
                'pendingSubcategory' => $pendingSubcategory,
                'categories' => $categories,
            ]
        );
    }

    public function store(
        StoreSubcategoryRequest $request,
        SubcategoryServiceInterface $service
    ): RedirectResponse {
        $validated = $request->validated();
        $service->create($validated);

        return redirect()->route('pending-subcategory.index');
    }
}
