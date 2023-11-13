<?php

namespace App\Services\Company;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CompanyService implements CompanyServiceInterface
{
    public function create(array $validated): Company
    {
        $company = Company::create(
            [
                'name'        => $validated['name'],
                'email'       => $validated['email'],
                'phone'       => $validated['phone'],
                'description' => $validated['description'],
                'website'     => $validated['website'],
                'tax_id'      => $validated['tax_id'],
                'vat_id'      => $validated['vat_id'],
                'mcc'         => $validated['mcc'],
            ]
        );

        $this->assignCompanyToAuthUser($company->id);

        return $company;
    }

    public function update(array $validated): void
    {
        /** @var Company $company */
        $company = Company::find($validated['company_id']);

        if (array_key_exists('mcc', $validated) && $validated['mcc'] === 'Select your merchant category code') {
            $validated['mcc'] = null;
        }

        $company->address->update($validated);
        $company->update($validated);
    }

    private function assignCompanyToAuthUser(int $companyId): void
    {
        /** @var User $user */
        $user = Auth::user();
        $user->update(['company_id' => $companyId]);
    }
}
