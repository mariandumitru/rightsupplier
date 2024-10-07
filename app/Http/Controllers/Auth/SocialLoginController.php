<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Models\User;
use App\Notifications\SendAccountDetailsNotification;
use App\Providers\RouteServiceProvider;
use App\Services\User\UserServiceInterface;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\RedirectResponse;

class SocialLoginController extends Controller
{
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(UserServiceInterface $userService): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return redirect()->route('login')->withErrors(['user' => 'Something went wrong']);
        }

        $user = User::where('email', $googleUser->email)->first();

        if (!$user instanceof User) {
            try {
                $user = $userService->createFromGoogle($googleUser);
                $pass = $userService->getPlainPassword($googleUser);
                $user->notify(new SendAccountDetailsNotification($pass));
                event(new Registered($user));
                Auth::login($user);
            } catch (\Exception $e) {
                Log::error($e->getMessage());

                return redirect()->route('login')->withErrors(['user' => 'Something went wrong']);
            }

            return redirect()->route('choose.role', ['userId' => $user->id]);
        }

        Auth::login($user);

        return redirect(RouteServiceProvider::DASHBOARD);
    }

    public function chooseRole(int $userId): View
    {
        $roles = [UserServiceInterface::ROLE_SELLER, UserServiceInterface::ROLE_BUYER];

        return view('auth.choose-role', ['userId' => $userId, 'roles' => $roles]);
    }

    public function storeRole(StoreRoleRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = User::findOrFail($validated['user_id']);
        $role = Role::firstOrCreate(['name' => $validated['role']]);
        $user->assignRole($role);

        return redirect()->route(RouteServiceProvider::DASHBOARD);
    }
}
