<?php

namespace App\Services\Company;

use App\Models\Company;
use App\Models\User;

interface CompanyServiceInterface
{
    public const int SIGNUP_BONUS_CREDITS = 20;

    public function create(array $validated): Company;
    public function createLite(User $user): Company;
    public function update(array $validated): void;
    public function toggleActive(User $user, bool $activate): void;
}
