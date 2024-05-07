<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Notifications\WelcomeEmail;
use App\Providers\RouteServiceProvider;
use App\Services\User\UserServiceInterface;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $roles = [UserServiceInterface::ROLE_SELLER, UserServiceInterface::ROLE_BUYER];

        return view('auth.register', ['roles' => $roles]);
    }

    public function store(RegisterRequest $request, UserServiceInterface $userService): RedirectResponse
    {
        try {
            $validated = $request->validated();

            $user = $userService->create($validated);
            event(new Registered($user));
            Auth::login($user);

            return redirect(RouteServiceProvider::DASHBOARD);
        } catch (\Exception $e) {
            return redirect()->route('register.error', ['error' => $e->getMessage()]);
        }
    }
}
