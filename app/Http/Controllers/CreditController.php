<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddCreditsRequest;
use App\Models\Company;
use App\Services\Credit\CreditServiceInterface;
use Illuminate\Http\RedirectResponse;

class CreditController extends Controller
{
    public function allocateCredit(
        CreditServiceInterface $creditService,
        AddCreditsRequest      $request
    ): RedirectResponse
    {
        $validated = $request->validated();
        $company   = Company::findOrFail($validated['company_id']);
        $creditService->addCredits($company, $validated['amount']);

        return redirect()->back();
    }
}
