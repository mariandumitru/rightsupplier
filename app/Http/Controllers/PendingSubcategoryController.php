<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePendingSubcategoryRequest;
use App\Jobs\NotifyAdmins;
use App\Models\PendingSubcategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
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

        try {
            $pendingSubcategory = PendingSubcategory::create($validated);
            NotifyAdmins::dispatch(
                template: 'New pending subcategory created',
                params:   ['pending_subcategory' => $pendingSubcategory]
            );

            return redirect()->back()->with('message', 'Form submitted successfully!');
        } catch (\Exception $e) {
            Log::error(sprintf('ERROR: Could not store pending subcategory. Got: %s', $e->getMessage()));

            return redirect()->back()->withErrors(['error_message' => 'Something went wrong. Please try again later.']);
        }
    }
}

