<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class AccountController extends Controller
{
    public function showActivateAccount(): View
    {
        return view('account.activate');
    }

    public function showAccountDeactivatedConfirmationPage(): View
    {
        return view('account.deactivated-confirmation');
    }

    public function showAccountReactivatedConfirmationPage(): View
    {
        return view('account.reactivated-confirmation');
    }
}
