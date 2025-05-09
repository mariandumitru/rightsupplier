<?php

namespace App\Services\Contact;

interface ContactServiceInterface
{
    public const array SPAM_WORDS = [
        'buy now',
        'click here',
        'companies like yours',
        'company like yours',
        'contact me on whatsApp',
        'contact us on whatsApp',
        'contact whatsApp',
        'purchase',
        'free gift',
        'money-back',
        'full access',
    ];

    public const array SPAM_COMPANIES = [
        'google',
    ];

    public function shouldStoreMessage(array $validated): bool;
}
