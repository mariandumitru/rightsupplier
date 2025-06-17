<?php

namespace App\Http\Controllers;

use App\Http\Requests\ToggleRoleRequest;
use App\Http\Requests\ToggleUserActiveRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Services\Company\CompanyServiceInterface;
use App\Services\File\FileServiceInterface;
use App\Services\User\UserServiceInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): View
    {
        try {
            $buyerRoleExists  = Role::where('name', 'buyer')->exists();
            $sellerRoleExists = Role::where('name', 'seller')->exists();
            $buyers           = $buyerRoleExists ? User::role('buyer')->paginate(20) : collect();
            $sellers          = $sellerRoleExists ? User::role('seller')->paginate(20) : collect();

            return view(
                'admin.users.index',
                [
                    'buyers'  => $buyers,
                    'sellers' => $sellers,
                ]
            );
        } catch (\Exception $e) {
            return view('errors.detailed', ['exception' => $e]);
        }

    }

    public function listSuppliers(): View
    {
        try {
            $sellerRoleExists = Role::where('name', 'seller')->exists();
            $sellers          = $sellerRoleExists ? User::role('seller')->paginate(20) : collect();

            return view('admin.users.suppliers', ['sellers' => $sellers]);
        } catch (\Exception $e) {
            return view('errors.detailed', ['exception' => $e]);
        }

    }

    public function listClients(): View
    {
        try {
            $buyerRoleExists = Role::where('name', 'buyer')->exists();
            $clients         = $buyerRoleExists ? User::role('buyer')->paginate(20) : collect();

            return view('admin.users.clients', ['clients' => $clients]);
        } catch (\Exception $e) {
            return view('errors.detailed', ['exception' => $e]);
        }

    }

    public function uploadProfileImage(Request $request, FileServiceInterface $fileService): RedirectResponse
    {
        try {
            $fileService->uploadProfilePicture($request);
        } catch (\Exception $e) {
            Log::error(sprintf('Upload image went wrong: %s', $e->getMessage()));

            return redirect()->back()->withErrors(['error' => 'Something went wrong']);
        }

        return redirect()->back()->with('success', 'Profile image uploaded successfully.');
    }

    public function toggleRole(ToggleRoleRequest $request): RedirectResponse
    {
        $validated   = $request->validated();
        $user        = $this->authUser();
        $currentRole = $user->getRoleNames()->first();
        $newRole     = $validated['role'];

        if ($newRole === $currentRole) {
            return redirect()->back();
        }

        $user->removeRole($currentRole);
        $user->assignRole($newRole);

        return redirect()->back();
    }

    public function toggleActive(
        ToggleUserActiveRequest $request,
        UserServiceInterface    $userService,
        CompanyServiceInterface $companyService,
        int                     $id
    ): RedirectResponse
    {
        $validated = $request->validated();
        $user      = User::find($id);
        $userService->toggleActive($user, $validated['activate'], $validated['deleted_at']);
        $companyService->toggleActive($user, $validated['activate']);

        if ($validated['activate']) {
            return redirect()->route('account.reactivated.page');
        }

        Auth::logout();
        Session::flush();

        return redirect()->route('account.deactivated.page');
    }

    public function edit(): View
    {
        $user = $this->authUser();

        return view('users.forms.edit', ['user' => $user]);
    }

    public function update(UpdateUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user      = $this->authUser();
        $user->update($validated);

        return redirect()->route('pages.dashboard');
    }

    public function delete(UserServiceInterface $service, int $id): RedirectResponse
    {
        try {
            /** @var User $user */
            $user = User::findOrFail($id);
            $service->delete($user);

            return redirect()->route('admin.users.index', [
                'view' => request()->input('active_role', 'seller'),
            ])->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
