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
        'upgrade your',
        'refresh your wardrobe',
        'go-to stop',
        'timeless classic',
        'denim outerwear',
        'cozy sherpa',
        'looking sharp',
        'staying warm',
        'shop classic',
        'shop sherpa',
        'don’t miss out',
        'won’t last long',
        'opt-out',
        'unsubform',
        'we respect your privacy',
        'your information remains confidential',
        'supplier',
        'SEO',
        'digital marketing',
        'lead generation',
        'increase sales',
        'guaranteed',
        'free trial',
        'limited time offer',
    ];

    public const array SPAM_COMPANIES = [
        'google',
    ];

    public const SPAM_REGEX_PATTERNS = [
        '/https?:\/\/[^\s]+/', // Any URL
        '/bit\.ly/', // URL shorteners
        '/\#\w+/', // Hashtags
    ];

    public function shouldStoreMessage(array $validated): bool;
}
