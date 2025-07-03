<?php

namespace App\Services\Verification;

use App\Dto\BillingDetailsDto;
use App\Models\BillingProfile;

interface CompanyVerificationServiceInterface
{
    public function getPublicDetailsFromAnaf(BillingProfile $billingProfile): ?BillingDetailsDto;
}
