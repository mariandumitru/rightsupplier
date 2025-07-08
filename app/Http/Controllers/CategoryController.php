<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\Category\CategoryServiceInterface;
use App\Services\Demand\DemandServiceInterface;
use App\Services\File\FileServiceInterface;
use App\Traits\AuthUser;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use AuthUser;

    public function index(CategoryServiceInterface $service): View
    {
        try {
            return view('categories.index', $service->getIndexData());
        } catch (Exception $e) {
            Log::error(sprintf('Could not render categories: %s', $e->getMessage()));

            return view('errors.generic');
        }
    }

    public function show(CategoryServiceInterface $service, string $slug): View
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        return view('categories.show', $service->getShowData($category, $slug));
    }

    public function demandIndex(DemandServiceInterface $demandService): View
    {
        try {
            $company = $this->authUserCompany();
            $data    = [
                'has_temp_demands'   => $demandService->hasTempDemands(),
                'temp_demands_count' => $demandService->getTempDemandsCount(),
                'allCategories'      => Category::orderBy('position', 'asc')->get(),
                'company'            => $company,
            ];

            return view('categories.demand_categories', $data);
        } catch (\Exception $e) {
            Log::error(sprintf('Could not render categories: %s', $e->getMessage()));

            return view('errors.generic');
        }
    }

    public function offeringIndex(): View
    {
        $company = $this->authUserCompany();

        return view(
            'categories.offering_categories',
            [
                'allCategories' => Category::orderBy('position', 'asc')->get(),
                'company'       => $company,
            ]
        );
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
        $maxExistingPosition = Category::orderBy('position', 'desc')->first()->position;

        return view('admin.categories.create', ['maxPosition' => $maxExistingPosition + 1]);
    }

    public function store(StoreCategoryRequest $request, CategoryServiceInterface $service, FileServiceInterface $fileService): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $category  = $service->create($validated);

            if ($request->hasFile('category_image') && $request->file('category_image')->isValid()) {
                $fileService->uploadCategoryImageFromRequest($category);
            }

            return redirect()->route('subcategory.create', ['categoryId' => $category->id]);
        } catch (Exception $e) {
            Log::error(sprintf('Could not store category: %s', $e->getMessage()));

            return redirect()->route('error.generic');
        }
    }

    public function update(UpdateCategoryRequest $request, FileServiceInterface $fileService, int $id): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $category  = Category::findOrFail($id);

            if ($request->hasFile('category_image') && $request->file('category_image')->isValid()) {
                $fileService->uploadCategoryImageFromRequest($category);
            }

            if (!empty($validated['name'])) {
                $validated['slug'] = Str::slug($validated['name']);
            }

            $currentPosition = $category->position;
            $newPosition     = isset($validated['position'])
                ? max(1, min((int) $validated['position'], Category::count()))
                : $currentPosition;

            if ($newPosition !== $currentPosition) {
                if ($newPosition < $currentPosition) {
                    Category::whereBetween('position', [$newPosition, $currentPosition - 1])
                            ->increment('position');
                } else {
                    Category::whereBetween('position', [$currentPosition + 1, $newPosition])
                            ->decrement('position');
                }
            }

            $validated['position'] = $newPosition;

            $category->update($validated);

            return redirect()->route('admin.categories.index');
        } catch (\Exception $e) {
            Log::error(sprintf('Could not update category: %s', $e->getMessage()));

            return redirect()->route('error.generic');
        }
    }

    public function delete(Category $category): RedirectResponse
    {
        try {
            if ($category->offerings()->exists()) {
                return redirect()->back()->with('error', 'Cannot delete category with existing offerings.');
            }

            if ($category->demands()->exists()) {
                return redirect()->back()->with('error', 'Cannot delete category with existing demands.');
            }

            $category->subcategories()->delete();

            $category->delete();

            return redirect()->route('admin.categories.index');
        } catch (\Exception $e) {
            Log::error(sprintf('Could not delete category: %s', $e->getMessage()));

            return redirect()->back()->with('error', 'Could not delete category. Please try again later.');
        }
    }
}
