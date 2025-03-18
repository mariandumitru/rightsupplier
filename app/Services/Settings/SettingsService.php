<?php

namespace App\Services\Settings;

use App\Models\Country;

class SettingsService implements SettingsServiceInterface
{
    public function getLanguageData(): array
    {
        $codeToFlagMap = [
            'ro' => Country::where('iso2', 'RO')->first()->emoji,
            'en' => Country::where('iso2', 'GB')->first()->emoji,
        ];

        $codeToLanguageMap = [
            'ro' => 'Română',
            'en' => 'English',
        ];

        $flags = [];

        foreach ($codeToFlagMap as $code => $flag) {
            $flags[$code] = $flag;
        }

        return [
            'flags'        => $flags,
            'language_map' => $codeToLanguageMap,
        ];
    }
}
