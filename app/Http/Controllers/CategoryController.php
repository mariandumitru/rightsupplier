<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Traits\AuthUser;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        return view('categories.index', ['allCategories' => Category::all()]);
    }

    public function show(int $id): View
    {
        $category = Category::find($id);

        return view(
            'categories.show',
            [
                'company' => $this->authUserCompany(),
                'category' => $category
            ]
        );
    }
}
