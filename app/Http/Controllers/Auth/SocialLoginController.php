<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Models\User;
use App\Notifications\SendAccountDetailsNotification;
use App\Services\Company\CompanyServiceInterface;
use App\Services\User\UserServiceInterface;
use Exception;
use Illuminate\Support\Facades\App;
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
        try {
            return Socialite::driver('google')->redirect();
        } catch (Exception $e) {
            Log::error(sprintf('Error redirect to google: %s', $e->getMessage()));

            return redirect()->route('error.generic');
        }

    }

    public function handleGoogleCallback(
        UserServiceInterface $userService,
        CompanyServiceInterface $companyService,
    ): RedirectResponse {
        try {
            $language   = App::getLocale();
            $googleUser = Socialite::driver('google')->user();
            $user       = User::where('email', $googleUser->email)->first();

            if (!$user instanceof User) {
                $user = $userService->createFromGoogle($googleUser, $language);
                $pass = $userService->getPlainPassword($googleUser);

                $user->notify(new SendAccountDetailsNotification($pass));

                Auth::login($user);

                return redirect()->route('choose.role', ['userId' => $user->id]);
            }

            Auth::login($user);

            if ($user->isSupplier()) {
                $companyService->createLite($user);

                return redirect()->route('offering_categories');
            }

            return redirect()->route('pages.dashboard');
        } catch (Exception $e) {
            Log::error(sprintf('Error handle google callback: %s', $e->getMessage()));

            return redirect()->route('error.generic');
        }
    }

    public function chooseRole(int $userId): View|RedirectResponse
    {
        try {
            $roles = [UserServiceInterface::ROLE_SELLER, UserServiceInterface::ROLE_BUYER];

            return view('auth.choose-role', ['userId' => $userId, 'roles' => $roles]);
        } catch (\Exception $e) {
            Log::error(sprintf('Error choose role view after google auth: %s', $e->getMessage()));

            return redirect()->route('error.generic');
        }
    }

    public function storeRole(StoreRoleRequest $request): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $user      = User::findOrFail($validated['user_id']);
            $role      = Role::firstOrCreate(['name' => $validated['role']]);
            $user->assignRole($role);

            return redirect()->route('pages.dashboard');
        } catch (\Exception $e) {
            Log::error(sprintf('Error store role after google auth: %s', $e->getMessage()));

            return redirect()->route('error.generic');
        }
    }
}
