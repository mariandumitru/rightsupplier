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
        $names = implode(",", Category::NAMES);

        $metaDescription = sprintf(
            'Find the best suppliers for %s on RightSupplier. We connect you with top suppliers for your business. Gaseste cei mai buni furnizori pe RightSupplier. Te conectam cu furnizori de top pentru afacerea ta HoReCa.',
            $names
        );

        $metaKeywords = sprintf('%s, suppliers, horeca suppliers, products, furnizori, produse, restaurant, hotel, coffee shop, cafenea', $names);

        $metaTitle = 'RightSupplier Categories';

        $categories = Category::orderBy('position', 'asc')->get();

        return view(
            'categories.index',
            [
                'allCategories'   => $categories,
                'metaDescription' => $metaDescription,
                'metaKeywords'    => $metaKeywords,
                'metaTitle'       => $metaTitle,
            ]
        );
    }

    public function show(string $slug): View
    {
        $category        = Category::where('slug', $slug)->firstOrFail();
        $categories      = Category::all();
        $metaDescription = sprintf(
            'Find the best suppliers for %s on RightSupplier. We connect you with top suppliers for your business. Find the best suppliers for %s on RightSupplier. We connect you with top suppliers for your business.',
            $category->name,
            $category->name_ro,
        );

        $metaKeywords = sprintf(
            '%s, %s, suppliers, horeca suppliers, products, furnizori, produse, restaurant, hotel, coffee shop, cafenea',
            $category->name,
            $category->name_ro,
        );

        $metaTitle = sprintf('%s RightSupplier', $category->name);

        return view(
            'categories.show',
            [
                'category'        => $category,
                'categories'      => $categories,
                'metaDescription' => $metaDescription,
                'metaKeywords'    => $metaKeywords,
                'metaTitle'       => $metaTitle,
            ]
        );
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
        $category   = Category::where('slug', $slug)->firstOrFail();
        $categories = Category::all();

        return view('admin.categories.show', ['category' => $category, 'categories' => $categories]);
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(StoreCategoryRequest $request, FileServiceInterface $fileService): RedirectResponse
    {
        $validated         = $request->validated();
        $slug              = Str::slug(strtolower($validated['name']));
        $validated['slug'] = $slug;
        $category          = Category::create($validated);

        if ($request->hasFile('category_image') && $request->file('category_image')->isValid()) {
            $fileService->uploadCategoryImage($category);
        }

        return redirect()->route('subcategory.create', ['categoryId' => $category->id]);
    }

    public function update(
        UpdateCategoryRequest $request,
        FileServiceInterface  $fileService,
        int                   $id
    ): RedirectResponse
    {
        $validated = $request->validated();
        $category  = Category::findOrFail($id);

        if ($request->hasFile('category_image') && $request->file('category_image')->isValid()) {
            $fileService->uploadCategoryImage($category);
        }
        $category->update($validated);

        return redirect()->route('admin.categories.index');
    }
}
