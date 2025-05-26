<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBillingProfileRequest;
use App\Models\BillingProfile;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BillingProfileController extends Controller
{
    use AuthUser;

    public function create(): View
    {
        $user = $this->authUser();

        return view('billing_profile.create', ['user' => $user]);
    }

    public function store(StoreBillingProfileRequest $request): RedirectResponse
    {
        $validated            = $request->validated();
        $user                 = $this->authUser();
        $validated['user_id'] = $user->id;


        BillingProfile::create($validated);

        return redirect()->route('pages.dashboard');
    }
}
