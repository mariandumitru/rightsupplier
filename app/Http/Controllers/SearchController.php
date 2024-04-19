<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Models\Category;
use App\Models\Search;
use App\Models\Subcategory;
use App\Services\Search\SearchServiceInterface;
use App\Services\User\UserServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SearchController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        $searches    = Search::orderBy('count', 'desc')->paginate(50);
        $topKeywords = Search::query()
                             ->select('keyword', \Illuminate\Support\Facades\DB::raw('SUM(count) as total_count'))
                             ->groupBy('keyword')
                             ->orderBy('total_count', 'desc')
                             ->take(10)
                             ->get();

        return view(
            'admin.search.index',
            [
                'searches'    => $searches,
                'topKeywords' => $topKeywords,
            ]
        );
    }

    public function globalSearch(SearchRequest $request, SearchServiceInterface $service): RedirectResponse
    {
        $validated = $request->validated();
        $keyword   = $validated['keyword'];

        return redirect()->route('search.results', ['keyword' => $keyword, 'company' => $this->authUserCompany()]);
    }

    public function showResults(Request $request, SearchServiceInterface $service): View
    {
        $keyword = $request->query('keyword');

        $categories    = Category::search($keyword)->get();
        $subCategories = Subcategory::search($keyword)->get()->groupBy('category_id');
        $company       = $this->authUserCompany();
        $user          = $this->authUser();

        if ($categories->count() === 0) {
            $service->create($keyword, $company->id);
        }

        $demandsSubcategoriesIds   = $company->demands()->pluck('subcategory_id')->toArray();
        $offeringsSubcategoriesIds = $company->offerings()->pluck('subcategory_id')->toArray();

        return view(
            'search.results',
            [
                'isSeller'                  => $user->hasRole(UserServiceInterface::ROLE_SELLER),
                'isBuyer'                   => $user->hasRole(UserServiceInterface::ROLE_BUYER),
                'company'                   => $this->authUserCompany(),
                'categories'                => $categories,
                'subCategories'             => $subCategories,
                'keyword'                   => $keyword,
                'demandsSubcategoriesIds'   => $demandsSubcategoriesIds,
                'offeringsSubcategoriesIds' => $offeringsSubcategoriesIds,
            ]
        );
    }
}
