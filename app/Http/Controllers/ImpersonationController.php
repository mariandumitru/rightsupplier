<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ImpersonationController extends Controller
{
    public function start(User $user): RedirectResponse
    {
        try {
            session(['impersonator_id' => Auth::id()]);

            Auth::login($user);

            return redirect()->route('pages.dashboard')->with('success', 'Now impersonating ' . $user->getFullName());
        } catch (\Exception $e) {
            Log::error('Cannot impersonate: ' . $e->getMessage());
        }

        return redirect('/')->with('error', 'An error occurred while trying to impersonate the user.');
    }

    public function stop(): RedirectResponse
    {
        try {
            if (!session()->has('impersonator_id')) {
                return redirect('/admin')->with('error', 'Not impersonating anyone.');
            }

            $adminId = session('impersonator_id');
            session()->forget('impersonator_id');

            $admin = User::find($adminId);
            Auth::login($admin);

            return redirect('/admin')->with('success', 'Returned to admin session.');
        } catch (\Exception $e) {
            Log::error('Cannot stop impersonation: ' . $e->getMessage());

            return redirect('/')->with('error', 'An error occurred while trying to impersonate the user.');
        }
    }
}
