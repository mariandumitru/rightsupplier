<?php

namespace App\Services\Contact;

class ContactService implements ContactServiceInterface
{
    public function shouldStoreMessage(array $validated): bool
    {
        if (in_array($validated['company'], self::SPAM_COMPANIES, true)) {
            return false;
        }

        $messageContent = strtolower($validated['message'] . ' ' . $validated['subject']);
        foreach (self::SPAM_WORDS as $keyword) {
            if (stripos($messageContent, $keyword) !== false) {
                return false;
            }
        }

        foreach (self::SPAM_REGEX_PATTERNS as $pattern) {
            if (preg_match($pattern, $messageContent)) {
                return false;
            }
        }

        return true;
    }
}
