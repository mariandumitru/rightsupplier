<?php

namespace App\Http\Controllers;

use App\Http\Requests\ToggleRoleRequest;
use App\Services\File\FileServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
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
