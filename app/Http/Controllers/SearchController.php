<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Services\Search\SearchServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class SearchController extends Controller
{
    use AuthUser;

    public function index(SearchServiceInterface $searchService): View
    {
        try {
            $searches    = $searchService->getSearchedKeywords();
            $topKeywords = $searchService->getTopSearchedKeywords();

            return view('admin.search.index', ['searches' => $searches, 'topKeywords' => $topKeywords]);
        } catch (\Exception $e) {
            Log::error(sprintf('Error getting search data. %s', $e->getMessage()));

            return view('errors.generic');
        }
    }

    public function globalSearch(SearchRequest $request): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $keyword   = $validated['keyword'];

            return redirect()->route('search.results', ['keyword' => $keyword, 'company' => $this->authUserCompany()]);
        } catch (\Exception $e) {
            Log::error(sprintf('global serach ERROR: %s', $e->getMessage()));

            return redirect()->route('error.generic');
        }
    }

    public function showResults(Request $request, SearchServiceInterface $service): View|RedirectResponse
    {
        $user    = $this->authUser();
        $keyword = trim($request->query('keyword'));

        if (!$keyword) {
            return redirect()->route('categories.index');
        }

        try {
            $data = $service->getSearchResults($user, $keyword);

            return view('search.results', $data);
        } catch (\Throwable $e) {
            Log::error(
                sprintf(
                    'Show search results ERROR: %s | User: %s | Keyword: %s',
                    $e->getMessage(),
                    $user?->id ?? 'guest',
                    $keyword
                )
            );

            return redirect()->route('error.generic');
        }
    }
}
