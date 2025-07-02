<?php

namespace App\Services\Verification;

use App\Dto\BillingDetailsDto;

interface CompanyVerificationServiceInterface
{
    public function getPublicDetails(int $cui): BillingDetailsDto;
}
