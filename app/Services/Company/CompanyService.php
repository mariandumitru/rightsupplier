<?php

namespace App\Services\Company;

use App\Models\Company;
use App\Models\User;
use App\Traits\AuthUser;
use Illuminate\Support\Str;

class CompanyService implements CompanyServiceInterface
{
    use AuthUser;

    public function create(array $validated): Company
    {
        $validated['name']  = $validated['name'] ?? $this->authUser()->getFullName();
        $validated['phone'] = sprintf('%s%s', $validated['phone_code'], trim($validated['phone']));

        if (!Str::startsWith($validated['website'], 'https://')) {
            $validated['website'] = sprintf('https://%s', $validated['website']);
        }
        $company = Company::create($validated);

        $this->assignCompanyToAuthUser($company->id);

        $company->update(
            [
                'has_details_completed' => true,
                'credits'               => self::SIGNUP_BONUS_CREDITS,
            ]
        );

        return $company;
    }

    public function update(array $validated): void
    {
        $company = $this->authUserCompany();
        $company->address->update($validated);
        $company->update($validated);
    }

    public function toggleActive(User $user, bool $activate): void
    {
        $company            = $user->company;
        $company->is_active = $activate;
        $company->save();
    }

    private function assignCompanyToAuthUser(int $companyId): void
    {
        $user = $this->authUser();
        $user->update(['company_id' => $companyId]);
    }
}
