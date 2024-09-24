<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubcategoryFromPendingRequest;
use App\Http\Requests\StoreSubcategoryRequest;
use App\Http\Requests\UpdateSubcategoryRequest;
use App\Models\Category;
use App\Models\PendingSubcategory;
use App\Models\Subcategory;
use App\Services\File\FileServiceInterface;
use App\Services\Subcategory\SubcategoryServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class SubcategoryController extends Controller
{
    public function create(int $categoryId):View
    {
        $category = Category::find($categoryId);

        return view('admin.subcategories.create', ['category' => $category]);
    }

    public function store(
        StoreSubcategoryRequest $request,
        FileServiceInterface $fileService
        ): RedirectResponse {
        $validated = $request->validated();
        $subcategory = Subcategory::create($validated);

        if ($request->hasFile('subcategory_image') && $request->file('subcategory_image')->isValid()) {
            $fileService->uploadSubcategoryImage($subcategory);
        }

        return redirect()->route('category.show', ['id' => $subcategory->category->id]);
    }

    public function createFromPendingSubcategory(int $pendingSubcategoryId):View
    {
        $pendingSubcategory = PendingSubcategory::find($pendingSubcategoryId);
        $categories = Category::all();

        return view(
            'admin.subcategories.create_from_pending',
            [
                'pendingSubcategory' => $pendingSubcategory,
                'categories' => $categories,
            ]
        );
    }

    public function storeFromPendingSubcategory(
        StoreSubcategoryFromPendingRequest $request,
        SubcategoryServiceInterface $service,
        FileServiceInterface $fileService
    ): RedirectResponse {
        try {
            $validated = $request->validated();
            $subcategory = $service->createSubcategory($validated);

            if ($request->hasFile('subcategory_image') && $request->file('subcategory_image')->isValid()) {
                $fileService->uploadSubcategoryImage($subcategory);
            }

            $service->createOfferOrDemand($validated, $subcategory->id);

            return redirect()->route('pending-subcategory.index');
        } catch (\Exception $e) {
            Log::error(sprintf('ERROR: Could not store subcategory from pending. Got: %s', $e->getMessage()));

            return redirect()->back()->withErrors(['message' => 'Something went wrong. Please try again.']);
        }
    }

    public function edit(int $id): View
    {
        $subcategory = Subcategory::findOrFail($id);
        $categories = Category::all();

        return view('admin.subcategories.edit', ['subcategory' => $subcategory, 'categories' => $categories]);
    }

    public function update(
        UpdateSubcategoryRequest $request,
        FileServiceInterface $fileService,
    ): RedirectResponse {
        $validated = $request->validated();
        $subcategory = Subcategory::findOrFail($validated['id']);

        if ($request->hasFile('subcategory_image') && $request->file('subcategory_image')->isValid()) {
            $fileService->uploadSubcategoryImage($subcategory);
        }

        return redirect()->route('category.show', ['id' => $subcategory->category->id]);
    }
}
