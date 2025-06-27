<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Jobs\CreateLanguageSetting;
use App\Jobs\NotifyAdmins;
use App\Jobs\SendEmail;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Services\Company\CompanyServiceInterface;
use App\Services\Mail\MailServiceInterface;
use App\Services\User\UserServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $roles = [UserServiceInterface::ROLE_SELLER, UserServiceInterface::ROLE_BUYER];

        return view('auth.register', ['roles' => $roles]);
    }

    public function store(
        RegisterRequest         $request,
        UserServiceInterface    $userService,
        CompanyServiceInterface $companyService,
    ): RedirectResponse
    {
        try {
            $validated = $request->validated();
            // honeypot input. if this is filled, the message is sent by bots, does not save the message nor sent email
            if (!is_null($validated['favourite_restaurant'])) {
                return redirect()->route('pages.home');
            }

            $user     = $userService->create($validated);
            $language = App::getLocale();

            if ($user instanceof User) {
                Bus::chain(
                    [
                        NotifyAdmins::dispatch(
                            subject:  sprintf('New %s registered', $user->roles->last()->name),
                            template: MailServiceInterface::NEW_USER,
                            params:   ['user' => $user]
                        ),
                        new SendEmail(
                            user:     $user,
                            params:   ['user' => $user, 'language' => $language],
                            template: MailServiceInterface::WELCOME_TEMPLATE,
                        ),
                        new CreateLanguageSetting($user, $language),
                    ]
                )->dispatch();
            }

            Auth::login($user);

            if ($user->isSupplier()) {
                $companyService->createLite($user);

                return redirect()->route('offering_categories');
            }

            return redirect(RouteServiceProvider::DASHBOARD);
        } catch (\Exception $e) {
            Log::error(sprintf('Register went wrong: %s', $e->getMessage()));

            return redirect()->route('error.generic');
        }
    }
}
