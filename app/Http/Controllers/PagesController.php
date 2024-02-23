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
        return view('pages.home.main');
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

    public function showHowItWorksForSuppliers(): View
    {
        return view('pages.how_it_works.suppliers');
    }

    public function showHowItWorksForOwners(): View
    {
        return view('pages.how_it_works.owners');
    }

    public function showLeadCost(): View
    {
        return view('pages.lead_cost');
    }
}
