<?php

namespace App\Services\Mail;

interface MailServiceInterface
{
    public function getLanguageData(): array;
    public function getEmails(array $validated): array;
    public function getMessage(array $data): string;
}
