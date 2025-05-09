<?php

namespace App\Services\Contact;

class ContactService implements ContactServiceInterface
{
    public function shouldStoreMessage(array $validated): bool
    {
        if (in_array($validated['company'], self::SPAM_COMPANIES, true)) {
            return false;
        }

        foreach (self::SPAM_WORDS as $keyword) {
            if (stripos(strtolower($validated['message']), $keyword) !== false) {
                return false;
            }
        }

        return true;
    }
}
