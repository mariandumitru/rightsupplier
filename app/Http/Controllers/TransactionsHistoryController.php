<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\AuthUser;
use Illuminate\Contracts\View\View;

class TransactionsHistoryController extends Controller
{
    use AuthUser;

    public function adminIndex(User $user): View
    {
        return view('admin.transactions.index', ['user' => $user]);
    }

    public function index(): View
    {
        $user = $this->authUser();

        return view('transactions.index', ['user' => $user]);
    }
}
