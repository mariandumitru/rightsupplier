<?php

namespace App\Http\Controllers;

use App\Traits\AuthUser;
use Illuminate\Contracts\View\View;

class PurchaseController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        $purchases = $this->authUserCompany()->purchases;

        return view('purchases.index', ['purchases' => $purchases]);
    }
}
