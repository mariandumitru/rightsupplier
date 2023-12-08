<?php

namespace App\Services\Company;

use App\Models\Company;
use App\Traits\AuthUser;

class CompanyService implements CompanyServiceInterface
{
    use AuthUser;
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

        $company->update(
            [
                'has_details_completed' => true,
                'credits' => self::SIGNUP_BONUS_CREDITS,
            ]
        );

        return $company;
    }

    public function update(array $validated): void
    {
        $company = $this->authUserCompany();

        if (array_key_exists('mcc', $validated) && $validated['mcc'] === 'Select your merchant category code') {
            $validated['mcc'] = null;
        }

        $company->address->update($validated);
        $company->update($validated);
    }

    private function assignCompanyToAuthUser(int $companyId): void
    {
        $user = $this->authUser();
        $user->update(['company_id' => $companyId]);
    }
}
