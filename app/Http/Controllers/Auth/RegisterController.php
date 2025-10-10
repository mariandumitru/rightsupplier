<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Jobs\ExecutePostRegisterActions;
use App\Models\PaymentRestriction;
use App\Providers\RouteServiceProvider;
use App\Services\Company\CompanyServiceInterface;
use App\Services\User\UserServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        if (PaymentRestriction::hasCardRestrictionForCredits()) {
            $role = Role::Buyer->value;

            return view('auth.register-without-roles', ['role' => $role]);
        }

        return view('auth.register', ['roles' => Role::customerRoles()]);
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

            ExecutePostRegisterActions::dispatch($user, $language);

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
