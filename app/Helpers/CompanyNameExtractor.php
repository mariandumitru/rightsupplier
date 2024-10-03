<?php

namespace App\Helpers;

class CompanyNameExtractor
{
    public static function getCompanyName(string $email): ?string
    {
        $domain = explode('@', $email)[1];
        $domain = explode('.', $domain)[0];

        if (!in_array($domain, ['gmail', 'yahoo', 'outlook', 'aol'])) {
            return ucfirst($domain);
        }

        return null;
    }
}
