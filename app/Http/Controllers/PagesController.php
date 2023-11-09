<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use App\Traits\AuthUser;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PagesController extends Controller
{
    use AuthUser;
    public function renderHomepage(): View
    {
        return view('pages.home.main');
    }

    public function renderDashboard(): View
    {
        return view('dashboard');
    }

    public function renderMyProductAndServices(): View
    {
        $user = $this->authUser();
        $categories = $user->categories;

        return view('pages.my_products_and_services', ['categories' => $categories]);
    }
}
