<?php

namespace App\Http\Controllers;

use App\Traits\AuthUser;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        $invoices = $this->authUser()->getMedia('invoices')->sortByDesc('created_at')->slice(0,5);

        return view('invoices.index', ['invoices' => $invoices]);
    }
}
