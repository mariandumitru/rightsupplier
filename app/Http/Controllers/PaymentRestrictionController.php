<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePaymentRestrictionRequest;
use App\Models\PaymentRestriction;
use Illuminate\View\View;

class PaymentRestrictionController extends Controller
{
    public function index(): View
    {
        return view('admin.restrictions.payment.index');
    }

    public function create(): View
    {
        return view('admin.restrictions.payment.create');
    }

    public function store(UpdatePaymentRestrictionRequest $request)
    {
        $validated = $request->validated();
        PaymentRestriction::create($validated);

        return to_route('admin.restrictions.index');
    }
}
