<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function edit()
    {
        /** @var User $user */
        $user = Auth::user();

        return view('user.forms.edit', ['user' => $user]);
    }
    public function update(UpdateUserRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $validated = $request->validated();
        $user->update($validated);

        return redirect(RouteServiceProvider::HOME);
    }
}
