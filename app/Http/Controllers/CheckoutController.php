<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function showCreditsCheckout45(): View
    {
        $user = $this->authUser();

        return view('credits.checkout_45', ['user' => $user]);
    }

    public function showCreditsCheckout80(): View
    {
        $user = $this->authUser();

        return view('credits.checkout_80', ['user' => $user]);
    }

    public function showCreditsCheckout350(): View
    {
        $user = $this->authUser();

        return view('credits.checkout_350', ['user' => $user]);
    }
}
