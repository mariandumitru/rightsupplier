<?php

namespace App\Http\Controllers;

use App\Services\Pages\PagesServiceInterface;
use App\Traits\AuthUser;
use Illuminate\View\View;

class PagesController extends Controller
{
    use AuthUser;

    public function showDashboard(PagesServiceInterface $service): View
    {
        return view('dashboard', $service->getDashboardData());
    }

    public function showHomepage(): View
    {
        return view('pages.home.main_new');
    }

    public function showPricing(): View
    {
        return view('credits.index');
    }

    public function showCredits(): View
    {
        return view('credits.index');
    }

    public function showRegisterError(): View
    {
        return view('errors.register');
    }

    public function showHowItWorks(): View
    {
        return view('pages.how_it_works.index');
    }

    public function showHowItWorksForSellers(): View
    {
        return view('pages.how_it_works.index');
    }

    public function showHowItWorksForBuyers(): View
    {
        return view('pages.how_it_works.index');
    }
}
