<?php

namespace App\Services\Category;

use App\Models\Category;
use App\Services\SEO\SeoServiceInterface;
use Illuminate\Support\Str;

class CategoryService implements CategoryServiceInterface
{
    public function __construct(private readonly SeoServiceInterface $seoService)
    {
    }

    public function getIndexData(): array
    {
        $seoData    = $this->seoService->getCategoriesIndexMetaTags();
        $categories = Category::orderBy('position', 'asc')->paginate(100);

        return array_merge($seoData, ['allCategories' => $categories]);
    }

    public function getShowData(Category $category, string $slug): array
    {
        $seoData = $this->seoService->getCategoryShowMetaTags($category);

        return array_merge($seoData, ['category' => $category]);
    }

    public static function getAllNamesAsString(): string
    {
        return implode(",", self::NAMES);
    }

    public function create(array $validated): Category
    {
        $slug                = Str::slug(strtolower($validated['name']));
        $validated['slug']   = $slug;
        $maxExistingPosition = Category::orderBy('position', 'desc')->first()->position;

        if (empty($validated['position'])) {
            $validated['position'] = $maxExistingPosition + 1;

            return Category::create($validated);

        }

        if ($validated['position'] > $maxExistingPosition) {
            $validated['position'] = $maxExistingPosition + 1;

            return Category::create($validated);
        }

        $validated['position'] = max(1, min((int) $validated['position'], $maxExistingPosition + 1));
        Category::where('position', '>=', $validated['position'])->increment('position');


        return Category::create($validated);
    }
}
