<?php

namespace App\Services\Search;

use App\Models\Category;
use App\Models\Search;
use App\Models\Subcategory;
use App\Models\User;
use App\Services\User\UserServiceInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SearchService implements SearchServiceInterface
{
    public function globalSearch(string $keyword): Collection
    {
        $subcategories = Subcategory::search($keyword)->get();

        return $subcategories->groupBy(function ($item) {
            return $item->category->id;
        });
    }

    public function create(string $keyword, ?int $companyId = null): void
    {
        $existingSearch = Search::where(['keyword' => $keyword, 'company_id' => $companyId])->first();

        if (is_null($existingSearch)) {
            Search::create(['keyword' => $keyword, 'company_id' => $companyId]);
        } else {
            $existingSearch->update(['count' => $existingSearch->count + 1]);
        }
    }

    public function getSearchedKeywords(): LengthAwarePaginator
    {
        return Search::orderBy('count', 'desc')->paginate(50);
    }

    public function getTopSearchedKeywords(): Collection
    {
        return Search::query()
                     ->select('keyword', DB::raw('SUM(count) as total_count'))
                     ->groupBy('keyword')
                     ->orderBy('total_count', 'desc')
                     ->take(10)
                     ->get();
    }

    public function getSearchResults(User $user, string $keyword): array
    {
        $company                   = $user->company ?? null;
        $categories                = Category::search($keyword)->get();
        $subCategories             = Subcategory::search($keyword)->get()->groupBy('category_id');
        $demandsSubcategoriesIds   = $company->demands()->pluck('subcategory_id')->toArray();
        $offeringsSubcategoriesIds = $company->offerings()->pluck('subcategory_id')->toArray();

        return [
            'isSeller'                  => $user->hasRole(UserServiceInterface::ROLE_SELLER),
            'isBuyer'                   => $user->hasRole(UserServiceInterface::ROLE_BUYER),
            'company'                   => $company,
            'categories'                => $categories,
            'subCategories'             => $subCategories,
            'keyword'                   => $keyword,
            'demandsSubcategoriesIds'   => $demandsSubcategoriesIds,
            'offeringsSubcategoriesIds' => $offeringsSubcategoriesIds,
        ];
    }
}
