<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Services\Search\SearchServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    use AuthUser;

    public function globalSearch(SearchRequest $request, SearchServiceInterface $service): RedirectResponse
    {
        $validated = $request->validated();
        $keyword   = $validated['keyword'];

        return redirect()->route('search.results', ['keyword' => $keyword]);
    }

    public function showResults(Request $request, SearchServiceInterface $service): View
    {
        $keyword = $request->query('keyword');
        $groupedSubcategories = $service->globalSearch($keyword);
        $company = $this->authUserCompany();
        $demandsSubcategoriesIds   = $company->demands()->pluck('subcategory_id')->toArray();
        $offeringsSubcategoriesIds   = $company->offerings()->pluck('subcategory_id')->toArray();

        return view(
            'search.results',
            [
                'company' => $this->authUserCompany(),
                'groupedSubcategories' => $groupedSubcategories,
                'keyword' => $keyword,
                'demandsSubcategoriesIds' => $demandsSubcategoriesIds,
                'offeringsSubcategoriesIds' => $offeringsSubcategoriesIds,
            ]
        );
    }
}
