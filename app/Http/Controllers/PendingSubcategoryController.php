<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePendingSubcategoryRequest;
use App\Models\PendingSubcategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PendingSubcategoryController extends Controller
{
    public function index(): View
    {
        $pendingSubcategories = PendingSubcategory::paginate(20);

        return view('admin.pending_subcategories.index', ['subcategories' => $pendingSubcategories]);
    }

    public function store(StorePendingSubcategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        PendingSubcategory::create($validated);

        return redirect()->back()->with('message', 'Form submitted successfully!');
    }
}
