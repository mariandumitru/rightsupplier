<?php

namespace App\Services\Notification;

use SendGrid\Response as SendGridResponse;

interface MailNotificationServiceInterface
{
    public function send(
        string  $subject,
        string  $recipientEmail,
        string  $content,
        ?string $filePath = null,
    ): SendGridResponse;
}
