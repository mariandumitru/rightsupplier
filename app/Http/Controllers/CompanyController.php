<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Company;
use App\Notifications\SendSignupBonusReceivedNotification;
use App\Services\Address\AddressServiceInterface;
use App\Services\Company\CompanyServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;

class CompanyController extends Controller
{
    use AuthUser;

    public function store(
        StoreCompanyRequest     $request,
        CompanyServiceInterface $companyService,
        AddressServiceInterface $addressService
    ): RedirectResponse
    {
        $user = $this->authUser();
        $validated = $request->validated();
        $company = $companyService->create($validated);
        $addressService->create($validated, $company->id);
        $user->notify(new SendSignupBonusReceivedNotification());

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
