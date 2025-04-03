<?php

namespace App\Http\Controllers;

use App\Services\Stats\StatsServiceInterface;
use Exception;
use Illuminate\Contracts\View\View;

class AdminController extends Controller
{
    public function showAdminPage(): View
    {
        return view('admin.index');
    }

    public function displayStats(StatsServiceInterface $statsService): View
    {
        return view('admin.stats', ['data' => $statsService->getStatsForAdmin()]);
    }
}
