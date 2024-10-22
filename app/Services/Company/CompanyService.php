<?php

namespace App\Services\Company;

use App\Models\Company;
use App\Models\User;
use App\Services\Address\AddressServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Support\Str;

class CompanyService implements CompanyServiceInterface
{
    use AuthUser;

    public function __construct(private readonly AddressServiceInterface $addressService)
    {
    }

    public function create(array $validated): Company
    {
        $validated['name'] = $this->getName($validated['name']);
        $validated['phone'] = $this->getPhone($validated);
        $validated['website'] = $this->getWebsite($validated['website']);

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
        $this->addressService->update($company->address, $validated);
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

    private function getName(?string $name = null): string
    {
        return $name ?? $this->authUser()->getFullName();
    }

    private function getPhone(array $data): string
    {
        $prefix = $data['phone_code'];
        $phone = $data['phone'];
        $withPlus = '+40';
        $withDoubleZero = '0040';
        $withZero = '0';

        if ($prefix === '+40') {
            if (Str::startsWith($phone, $withPlus)) {
                return $phone;
            }

            if (Str::startsWith($phone, $withDoubleZero)) {
                return Str::replaceStart($withDoubleZero, $prefix, $phone);
            }

            if (Str::startsWith($phone, $withZero)) {
                return Str::replaceStart($withZero, $prefix, $phone);
            }

            if (Str::startsWith($phone, '7') && Str::length($phone) === 9) {
                return sprintf('%s%s', $prefix, $phone);
            }
        }

        return sprintf('%s%s', $data['phone_code'], trim($data['phone']));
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
