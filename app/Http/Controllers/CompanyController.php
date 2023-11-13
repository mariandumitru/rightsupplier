<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Services\Address\AddressServiceInterface;
use App\Services\Company\CompanyServiceInterface;
use Illuminate\Http\RedirectResponse;

class CompanyController extends Controller
{
    public function store(
        StoreCompanyRequest     $request,
        CompanyServiceInterface $companyService,
        AddressServiceInterface $addressService
    ): RedirectResponse
    {
        $validated = $request->validated();

        $company = $companyService->create($validated);
        $addressService->create($validated, $company->id);
        $company->update(['has_details_completed' => true]);

        return redirect()->route('pages.dashboard');
    }

    public function update(
        UpdateCompanyRequest $request,
        CompanyServiceInterface $companyService
    ): RedirectResponse
    {
        $validated = $request->validated();
        $companyService->update($validated);

        return redirect()->route('pages.dashboard');
    }
}
