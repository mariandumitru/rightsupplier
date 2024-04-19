<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePendingSubcategoryRequest;
use App\Models\PendingSubcategory;
use Illuminate\Http\RedirectResponse;

class PendingSubcategoryController extends Controller
{
    public function store(StorePendingSubcategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        PendingSubcategory::create($validated);

        return redirect()->back();
        //return redirect()->route('offerings.create', ['categoryId' => $validated['category_id']]);
    }
}
