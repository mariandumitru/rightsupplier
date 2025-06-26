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
use Illuminate\Support\Facades\Log;

class SearchService implements SearchServiceInterface
{
    public function create(string $keyword, ?int $companyId = null): void
    {
        try {
            $existingSearch = Search::where(['keyword' => $keyword, 'company_id' => $companyId])->first();

            if (is_null($existingSearch)) {
                Search::create(['keyword' => $keyword, 'company_id' => $companyId]);
            } else {
                $existingSearch->update(['count' => $existingSearch->count + 1]);
            }
        } catch (\Exception $e) {
            Log::error('Error creating search record: ' . $e->getMessage());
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
        $categories = Category::search($keyword)->get();
        $subcategories = Subcategory::search($keyword)->get();
        $subcategories->load('category');
        $groupedSubcategories = $subcategories->groupBy('category_id');

        return [
            'matchingCategories'    => $categories,
            'groupedSubcategories' => $groupedSubcategories,
            'keyword'              => $keyword,
        ];
    }
}
