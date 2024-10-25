<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Jobs\CreateLanguageSetting;
use App\Jobs\NotifyAdmins;
use App\Jobs\NotifyUser;
use App\Jobs\SendEmail;
use App\Models\User;
use App\Notifications\NewUserRegisteredNotification;
use App\Notifications\WelcomeEmail;
use App\Providers\RouteServiceProvider;
use App\Services\Mail\MailServiceInterface;
use App\Services\User\UserServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\App;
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
            $user      = $userService->create($validated);
            $language  = App::getLocale();

            if ($user instanceof User) {
                Bus::chain(
                    [
                        new NotifyAdmins(new NewUserRegisteredNotification($user)),
                        new SendEmail(
                            recipient: $user->email,
                            params:    ['user' => $user, 'language' => $language],
                            template:  MailServiceInterface::WELCOME_TEMPLATE,
                        ),
                        new CreateLanguageSetting($user, $language),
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
