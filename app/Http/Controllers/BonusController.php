<?php

namespace App\Http\Controllers;

use App\Traits\AuthUser;
use Illuminate\View\View;

class BonusController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        $total   = $this->authUser()->bonuses()->sum('bonus_earned');
        $bonuses = $this->authUser()->bonuses()->latest()->paginate(10);

        return view('bonus.index', [
            'bonuses' => $bonuses,
            'total'   => $total,
        ]);
    }
}
