<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Jobs\CreateLanguageSetting;
use App\Jobs\NotifyAdmins;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Services\Company\CompanyServiceInterface;
use App\Services\Mail\MailServiceInterface;
use App\Services\Notification\MailNotificationServiceInterface;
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
        RegisterRequest                  $request,
        UserServiceInterface             $userService,
        CompanyServiceInterface          $companyService,
        MailNotificationServiceInterface $mailService,
    ): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $user      = $userService->create($validated);
            $language  = App::getLocale();

            if ($user instanceof User) {
                Bus::chain(
                    [
                        new NotifyAdmins(
                            maiService: $mailService,
                            subject: 'We have a new user',
                            content: sprintf(sprintf('%s just registered', $user->getFullName()))
                        ),
                        //                        new SendEmail(
                        //                            recipient: $user->email,
                        //                            params:    ['user' => $user, 'language' => $language],
                        //                            template:  MailServiceInterface::WELCOME_TEMPLATE,
                        //                        ),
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
