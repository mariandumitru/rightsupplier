<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\File\FileServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        return view('categories.index', ['allCategories' => Category::orderBy('position', 'asc')->get()]);
    }

    public function show(string $slug): View
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $categories = Category::all();

        return view('categories.show', ['category' => $category, 'categories' => $categories]);
    }

    public function demandIndex(): View
    {
        return view('categories.demand_categories', ['allCategories' => Category::orderBy('position', 'asc')->get()]);
    }

    public function offeringIndex(): View
    {
        return view('categories.offering_categories', ['allCategories' => Category::orderBy('position', 'asc')->get()]);
    }


    // -------------------------- ADMIN ----------------------------------------------

    public function indexForAmin(): View
    {
        return view('admin.categories.index', ['categories' => Category::orderBy('position', 'asc')->get()]);
    }

    public function showForAdmin(string $slug): View
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $categories = Category::all();

        return view('admin.categories.show', ['category' => $category, 'categories' => $categories]);
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(StoreCategoryRequest $request, FileServiceInterface $fileService): RedirectResponse
    {
        $validated = $request->validated();
        $slug = Str::slug(strtolower($validated['name']));
        $validated['slug'] = $slug;
        $category  = Category::create($validated);

        if ($request->hasFile('category_image') && $request->file('category_image')->isValid()) {
            $fileService->uploadCategoryImage($category);
        }

        return redirect()->route('subcategory.create', ['categoryId' => $category->id]);
    }

    public function update(
        UpdateCategoryRequest $request,
        FileServiceInterface $fileService,
        int $id
    ): RedirectResponse{
        $validated = $request->validated();
        $category = Category::findOrFail($id);

        if ($request->hasFile('category_image') && $request->file('category_image')->isValid()) {
            $fileService->uploadCategoryImage($category);
        }
        $category->update($validated);

        return redirect()->route('admin.categories.index');
    }
}
