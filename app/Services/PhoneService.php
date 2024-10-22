<?php

namespace App\Services;


use Exception;
use Illuminate\Support\Str;

class PhoneService implements PhoneServiceInterface
{

    /**
     * @throws Exception
     */
    public function getWithPrefix(string $phoneCode, string $phone): string
    {
        if ($phoneCode === self::RO_PHONE_CODE) {
            return $this->getRomanianPhoneCode($phoneCode, $phone);
        }

        return sprintf('%s%s', $phoneCode, trim($phone));
    }

    /**
     * @throws Exception
     */
    private function getRomanianPhoneCode(string $phoneCode, string $phone): string
    {
        $withPlus = '+40';
        $withDoubleZero = '0040';
        $withZero = '0';

        if (Str::startsWith($phone, $withPlus)) {
            return $phone;
        }

        if (Str::startsWith($phone, $withDoubleZero)) {
            return Str::replaceStart($withDoubleZero, $phoneCode, $phone);
        }

        if (Str::startsWith($phone, $withZero)) {
            return Str::replaceStart($withZero, $phoneCode, $phone);
        }

        if (Str::startsWith($phone, '7') && Str::length($phone) === 9) {
            return sprintf('%s%s', $phoneCode, $phone);
        }

        throw new Exception(__('company.ro_phone_format'));
    }
}
