<?php

namespace App\Http\Controllers;

use App\Services\Stats\StatsServiceInterface;
use Illuminate\Contracts\View\View;

class StatsController extends Controller
{
    public function index(StatsServiceInterface $statsService): View
    {
        return view('admin.stats.index', ['data' => $statsService->getStatsForAdmin()]);
    }

    public function showSuppliersWithoutOffers(StatsServiceInterface $statsService): View
    {
        return view('admin.stats.suppliers-without-offers', ['suppliers' => $statsService->getSuppliersWithoutOffers()]);
    }

    public function showBuyersWithoutDemands(StatsServiceInterface $statsService): View
    {
        return view('admin.stats.buyers-without-demands', ['buyers' => $statsService->getBuyersWithoutDemands()]);
    }
}
