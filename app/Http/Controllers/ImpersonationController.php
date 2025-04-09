<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    public function start(User $user): RedirectResponse
    {
        if (Auth::user()->cannot('impersonate', $user)) {
            return redirect('/')->with('error', 'You cannot impersonate this user.');
        }

        session(['impersonator_id' => Auth::id()]);
        Auth::login($user);

        return redirect('/')->with('success', 'Now impersonating ' . $user->name);
    }

    public function stop(): RedirectResponse
    {
        if (!session()->has('impersonator_id')) {
            return redirect('/admin')->with('error', 'Not impersonating anyone.');
        }

        $adminId = session('impersonator_id');
        session()->forget('impersonator_id');

        Auth::loginUsingId($adminId);

        return redirect('/admin')->with('success', 'Returned to admin session.');
    }
}
