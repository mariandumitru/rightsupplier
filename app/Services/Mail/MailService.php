<?php

namespace App\Services\Mail;

use Illuminate\Support\Facades\Validator;
use Nnjeim\World\Models\Country;

class MailService implements MailServiceInterface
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

    public function getEmails(array $validated): array
    {
        $emails        = array_map('trim', explode(',', $validated['emails']));
        $invalidEmails = [];
        $validEmails   = [];

        foreach ($emails as $email) {
            $validator = Validator::make(
                ['email' => $email],
                ['email' => 'required|email']
            );

            if ($validator->fails()) {
                $invalidEmails[] = $email;
            } else {
                $validEmails[] = $email;
            }
        }

        return [
            'valid_emails'   => $validEmails,
            'invalid_emails' => $invalidEmails,
        ];
    }

    public function getMessage(array $data): string
    {
        if (empty($data['invalid_emails'])) {
            return 'All emails were sent successfully.';
        }

        return sprintf(
            'The following email addresses were invalid and not sent: %s',
            implode(', ', $data['invalid_emails'])
        );
    }
}
