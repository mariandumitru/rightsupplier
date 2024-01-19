<?php

namespace App\Services\Search;

use App\Models\Subcategory;
use Illuminate\Support\Collection;

class SearchService implements SearchServiceInterface
{
    public function globalSearch(string $keyword): Collection
    {
        $subcategories = Subcategory::search($keyword)->get();

        return $subcategories->groupBy(function ($item) {
            return $item->category->id;
        });
    }
}
