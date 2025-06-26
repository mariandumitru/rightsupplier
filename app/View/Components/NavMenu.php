<?php

namespace App\View\Components;

use App\Traits\AuthUser;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class NavMenu extends Component
{
    use AuthUser;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $hasCompany = $this->hasCompany();
        $showSearchBar = Auth::check() && $hasCompany;

        return view('components.nav-menu', ['showSearchBar' => $showSearchBar]);
    }
}
