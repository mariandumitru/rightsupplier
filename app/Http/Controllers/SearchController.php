<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Services\Search\SearchServiceInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function globalSearch(SearchRequest $request, SearchServiceInterface $service): View
    {
        $validated = $request->validated();
        $keyword   = $validated['keyword'];


        $groupedSubcategories = $service->globalSearch($keyword);

        return view(
            'search.results',
            [
                'groupedSubcategories' => $groupedSubcategories,
                'keyword' => $keyword
            ]
        );
    }
}
