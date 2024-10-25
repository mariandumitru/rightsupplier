<?php

namespace App\Services\Mail;

interface MailServiceInterface
{
    public const string WELCOME_TEMPLATE = 'welcome';

    public function getLanguageData(): array;
    public function getEmails(array $validated): array;
    public function getMessage(array $data): string;
}
