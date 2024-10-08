<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Jobs\CreateLanguageSetting;
use App\Jobs\NotifyAdmins;
use App\Jobs\NotifyUser;
use App\Jobs\SendWelcomeEmail;
use App\Models\User;
use App\Notifications\NewUserRegisteredNotification;
use App\Notifications\WelcomeEmail;
use App\Providers\RouteServiceProvider;
use App\Services\User\UserServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Bus;
use Illuminate\View\View;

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

            if ($user instanceof User) {
                Bus::chain(
                  [
                      new NotifyAdmins(new NewUserRegisteredNotification($user)),
                      new NotifyUser($user, new WelcomeEmail()),
                      new CreateLanguageSetting($user),
                  ]
                )->dispatch();
            }

            Auth::login($user);

            return redirect(RouteServiceProvider::DASHBOARD);
        } catch (\Exception $e) {
            return redirect()->route('register.error', ['error' => $e->getMessage()]);
        }
    }
}
