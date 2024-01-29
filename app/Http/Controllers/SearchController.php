<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Services\Search\SearchServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    use AuthUser;

    public function globalSearch(SearchRequest $request, SearchServiceInterface $service): View
    {
        $validated = $request->validated();
        $keyword   = $validated['keyword'];


        $groupedSubcategories = $service->globalSearch($keyword);

        return view(
            'search.results',
            [
                'company' => $this->authUserCompany(),
                'groupedSubcategories' => $groupedSubcategories,
                'keyword' => $keyword,
            ]
        );
    }
}
