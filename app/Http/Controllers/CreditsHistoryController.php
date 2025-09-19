<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\AuthUser;
use Illuminate\View\View;

class CreditsHistoryController extends Controller
{
    use AuthUser;

    public function adminIndex(User $user): View
    {
        return view('admin.credits-history.index', ['user' => $user]);
    }

    public function index(): View
    {
        $user = $this->authUser();

        return view('credits-history.show', ['user' => $user]);
    }
}
