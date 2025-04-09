<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ImpersonatePolicy
{
    public function impersonate(User $user): bool
    {
        return $user->id !== Auth::id();
    }
}
