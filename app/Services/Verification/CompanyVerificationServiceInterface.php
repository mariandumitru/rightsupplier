<?php

namespace App\Services\Verification;

use App\Dto\BillingDetailsDto;
use App\Models\BillingProfile;
use App\Models\User;

interface CompanyVerificationServiceInterface
{
    public function getPublicDetailsByBillingProfile(BillingProfile $billingProfile): ?BillingDetailsDto;

    public function buildBillingProfileFromAnafData(User $user, $cui): BillingProfile;

    public function getAnafData(User $user, int $cui): array;
}
