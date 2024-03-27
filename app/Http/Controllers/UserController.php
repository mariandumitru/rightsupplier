<?php

namespace App\Http\Controllers;

use App\Http\Requests\ToggleRoleRequest;
use App\Models\User;
use App\Services\File\FileServiceInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): View
    {
        $buyerRoleExists = Role::where('name', 'buyer')->exists();
        $sellerRoleExists = Role::where('name', 'seller')->exists();
        $buyers  = $buyerRoleExists ? User::role('buyer')->paginate(20) : collect();
        $sellers = $sellerRoleExists ? User::role('seller')->paginate(20) : collect();

        return view(
            'admin.users.index',
            [
                'buyers' => $buyers,
                'sellers' => $sellers
            ]
        );
    }

    public function uploadProfileImage(Request $request, FileServiceInterface $fileService): RedirectResponse
    {
        try {
            $fileService->uploadProfilePicture($request);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

        return redirect()->back()->with('success', 'Profile image uploaded successfully.');
    }

    public function toggleRole(ToggleRoleRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $this->authUser();
        $currentRole = $user->getRoleNames()->first();
        $newRole = $validated['role'];

        if ($newRole === $currentRole) {
            return redirect()->back();
        }

        $user->removeRole($currentRole);
        $user->assignRole($newRole);

        return redirect()->back();
    }
}
