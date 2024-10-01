<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse;

class SocialLoginController extends Controller
{
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }


    public function handleGoogleCallback(): RedirectResponse
    {
        $googleUser = Socialite::driver('google')->user();
        $name = explode(' ', $googleUser->name);
        $firstName  = $name[0];
        $lastName  = $name[1];
        $user = User::updateOrCreate([
                                         'email' => $googleUser->email,
                                     ], [
                                         'first_name' => $firstName,
                                         'last_name' => $lastName,
                                         'email' => $googleUser->email,
                                     ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect(RouteServiceProvider::DASHBOARD);
    }
}
