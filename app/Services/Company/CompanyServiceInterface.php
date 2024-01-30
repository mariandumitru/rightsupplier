<?php

namespace App\Services\Company;

use App\Models\Company;

interface CompanyServiceInterface
{
    public const SIGNUP_BONUS_CREDITS = 100;

    public function create(array $validated): Company;

    public function update(array $validated): void;
}
