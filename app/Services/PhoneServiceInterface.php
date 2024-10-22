<?php

namespace App\Services;

interface PhoneServiceInterface
{
    public const string RO_PHONE_CODE = '+40';

    public function getWithPrefix(string $phoneCode, string $phone): string;
}
