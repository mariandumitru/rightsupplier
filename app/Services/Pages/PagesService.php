<?php

namespace App\Services\Pages;

use App\Models\MerchantCategoryCode;
use App\Services\User\UserServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Support\Collection;

class PagesService implements PagesServiceInterface
{
    use AuthUser;

    public function getDashboardData(): array
    {
        $user    = $this->authUser();
        $company = $this->authUserCompany();

        return [
            'user'    => $user,
            'company' => $company ?? null,
            'mccs'       => $this->getShortMccList(),
            'hasSellerRole'      => $user->hasRole(UserServiceInterface::ROLE_SELLER),
            'hasBuyerRole'       => $user->hasRole(UserServiceInterface::ROLE_BUYER),
        ];
    }

    private function getShortMccList(): Collection
    {
        //todo identify right mcss for right supplier
        $allowedCodes = [5047, 5122, 5999, 7230, 7299, 5411, 5172, 5968, 5045, 7311, 7392];

        return MerchantCategoryCode::whereIn('code', $allowedCodes)->get();
    }
}
