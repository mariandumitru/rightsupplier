<?php

namespace App\Services\Search;

use App\Models\Search;
use App\Models\Subcategory;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;

class SearchService implements SearchServiceInterface
{
    public function globalSearch(string $keyword): Collection
    {
        $subcategories = Subcategory::search($keyword)->get();

        return $subcategories->groupBy(function ($item) {
            return $item->category->id;
        });
    }

    public function create(string $keyword, int $companyId): void
    {
        $existingSearch = Search::where(['keyword' => $keyword, 'company_id' => $companyId])->first();

        if (is_null($existingSearch)) {
            Search::create(['keyword' => $keyword, 'company_id' => $companyId]);
        } else {
            $existingSearch->update(['count' => $existingSearch->count + 1]);
        }
    }
}
