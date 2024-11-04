<?php

namespace App\Services\Company;

use App\Helpers\CompanyNameExtractor;
use App\Models\Address;
use App\Models\Company;
use App\Models\User;
use App\Services\Address\AddressServiceInterface;
use App\Services\PhoneServiceInterface;
use App\Services\User\UserServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Support\Str;

class CompanyService implements CompanyServiceInterface
{
    use AuthUser;

    public function __construct(
        private readonly AddressServiceInterface $addressService,
        private readonly PhoneServiceInterface   $phoneService,
        private readonly UserServiceInterface $userService,
    )
    {
    }

    public function create(array $validated): Company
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

            $this->userService->update($this->authUser(), 'company_id', $company->id);

            $company->update(['has_details_completed' => true]);
        } catch (\Exception $e) {
            throw $e;
        }

        return $company;
    }

    public function createLite(User $user, ?string $name = null): Company
    {
        try {
            $companyName = $name;

            if (is_null($companyName)) {
                $companyName = CompanyNameExtractor::getCompanyName($user->email) ?? $user->getFullName();
            }

            $company = Company::create(
                [
                    'email' => $user->email,
                    'name' => $companyName,
                ]
            );

            $this->userService->update($user, 'company_id', $company->id);

            return $company;
        } catch (\Exception $e) {
            throw new \Exception(sprintf('Unable to create lite company: %s', $e->getMessage()));
        }
    }

    public function update(array $validated): void
    {
        $company = $this->authUserCompany();
        $phoneCode = '+40';

        if ($company->address instanceof Address) {
            $this->addressService->update($company->address, $validated);
            $phoneCode          = $company->address->getCountry()->phone_code;
        }

        if (!empty($validated['phone'])) {
            $validated['phone'] = $this->phoneService->getWithPrefix($phoneCode, $validated['phone']);
        }

        if (!empty($validated['website'])) {
            $validated['website'] = $this->getWebsite($validated['website']);
        }

        $company->update($validated);
    }

    public function toggleActive(User $user, bool $activate): void
    {
        $company            = $user->company;
        $company->is_active = $activate;
        $company->save();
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
