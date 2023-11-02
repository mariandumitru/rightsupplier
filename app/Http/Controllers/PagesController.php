<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PagesController extends Controller
{
    public function renderHomepage(): View
    {
        return view('pages.home.main', ['categories' => Category::all()]);
    }

    public function renderDashboard(): View
    {
        return view('dashboard');
    }
}
