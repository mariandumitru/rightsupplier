<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Services\User\UserServiceInterface;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\RedirectResponse;

class SocialRegisterController extends Controller
{
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google_register')->redirect();
    }

    public function handleGoogleCallback(UserServiceInterface $userService): RedirectResponse
    {
        $googleUser = Socialite::driver('google_register')->user();

        if (User::where('email', $googleUser->email)->first() instanceof User) {
            return redirect()->back()->withErrors(['email' => __('auth.email_exist')]);
        }

        try {
            $user = $userService->createFromGoogle($googleUser);
            event(new Registered($user));
            Auth::login($user);
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return redirect()->back()->withErrors(['user' => 'Something went wrong']);
        }

        return redirect()->route('choose-role');
    }

    public function chooseRole(int $userId): View
    {
        return view('auth.choose-role', ['userId' => $userId]);
    }

    public function storeRole(StoreRoleRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = User::findOrFail($validated['user_id']);
        $role = Role::firstOrCreate(['name' => $validated['role']]);
        $user->assignRole($role);

        return redirect(RouteServiceProvider::DASHBOARD);
    }
}
