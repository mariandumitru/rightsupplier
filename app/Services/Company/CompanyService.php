<?php

namespace App\Services\Company;

use App\Models\Company;
use App\Models\User;
use App\Services\Address\AddressServiceInterface;
use App\Services\PhoneServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Support\Str;

class CompanyService implements CompanyServiceInterface
{
    use AuthUser;

    public function __construct(
        private readonly AddressServiceInterface $addressService,
        private readonly PhoneServiceInterface $phoneService,
    )
    {
    }

    public function create(array $validated, ?User $user = null): Company
    {
        try {
            $validated['name'] = $this->getName($validated['name']);

            if (!empty($validated['phone'])) {
                $validated['phone'] = $this->phoneService->getWithPrefix($validated['phone_code'], $validated['phone']);
            }

            if (!empty($validated['website'])) {
                $validated['website'] = $this->getWebsite($validated['website']);
            }

            $company = Company::create($validated);

            $this->assignCompanyToAuthUser($company->id, $user);

            $company->update(
                [
                    'has_details_completed' => true,
                    'credits'               => self::SIGNUP_BONUS_CREDITS,
                ]
            );
        } catch (\Exception $e) {
            throw $e;
        }

        return $company;
    }

    public function update(array $validated): void
    {
        $company = $this->authUserCompany();
        $this->addressService->update($company->address, $validated);
        $validated['website'] = $this->getWebsite($validated['website']);

        $phoneCode  = $company->address->getCountry()->phone_code;
        $validated['phone'] = $this->phoneService->getWithPrefix($phoneCode, $validated['phone']);

        $company->update($validated);
    }

    public function toggleActive(User $user, bool $activate): void
    {
        $company            = $user->company;
        $company->is_active = $activate;
        $company->save();
    }

    private function assignCompanyToAuthUser(int $companyId, ?User $user = null): void
    {
        $userToUpdate = $user ?? $this->authUser();
        $user->update(['company_id' => $companyId]);
    }

    private function getName(?string $name = null): string
    {
        return $name ?? $this->authUser()->getFullName();
    }

    private function getWebsite(?string $website): ?string
    {
        if (is_null($website)) {
            return null;
        }

        if (Str::startsWith($website, 'http://')) {
            return $website;
        }

        if (!Str::startsWith($website, 'https://')) {
            return sprintf('https://%s', $website);
        }

        return $website;
    }
}
