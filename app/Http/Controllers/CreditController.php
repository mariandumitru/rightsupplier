<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddCreditsRequest;
use App\Models\Company;
use App\Services\Credit\CreditServiceInterface;
use Illuminate\Http\RedirectResponse;

class CreditController extends Controller
{
    public function allocateCredit(AddCreditsRequest $request, CreditServiceInterface $service): RedirectResponse
    {
        $validated = $request->validated();

        /** @var Company $company */
        $company = Company::findOrFail($validated['company_id']);
        $amount  = $validated['amount'];

        $service->handleCreditsAllocationByRSAdmin($company, $amount);

        return redirect()->back();
    }
}
