<?php

namespace App\Http\Controllers;

use App\Services\Pages\PagesServiceInterface;
use App\Traits\AuthUser;
use Illuminate\View\View;

class PagesController extends Controller
{
    use AuthUser;
    public function renderHomepage(): View
    {
        return view('pages.home.main');
    }

    public function renderDashboard(PagesServiceInterface $service): View
    {
        return view('dashboard', $service->getDashboardData());
    }

    public function renderMyProductAndServices(): View
    {
        $company = $this->authUserCompany();
        $categories = $company->offeredCategories;

        return view('pages.my_products_and_services', ['categories' => $categories]);
    }
}
