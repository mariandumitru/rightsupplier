<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Models\Category;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    use AuthUser;
    public function edit()
    {
        $user = $this->authUser();

        return view(
            'user.forms.edit',
            [
                'user' => $user,
                'categories' => Category::all(),
                'userCategoriesIds' => $user->categories->pluck('id')->toArray(),
            ]
        );
    }
    public function update(UpdateUserRequest $request): RedirectResponse
    {
        $user = $this->authUser();
        $validated = $request->validated();

        if (array_key_exists('categories', $validated)) {
            $categoryIds = $validated['categories'];
            $user->categories()->sync($categoryIds);
        }

        $user->update($validated);

        return redirect(RouteServiceProvider::HOME);
    }
}
