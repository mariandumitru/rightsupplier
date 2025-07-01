<?php

namespace App\Services;

use App\Services\Notification\MailNotificationServiceInterface;
use Illuminate\Support\Facades\Log;
use SendGrid\Mail\Mail;
use SendGrid\Mail\TypeException;
use SendGrid\Response as SendGridResponse;

class SendgridEmailClient implements MailNotificationServiceInterface
{
    /**
     * @throws TypeException
     */
    public function send(
        string  $subject,
        string  $recipientEmail,
        string  $content,
        ?string $filePath = null,
    ): SendGridResponse
    {
        $email = new Mail();
        $email->setFrom(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        $email->setSubject($subject);
        $email->addTo($recipientEmail);
        $email->addContent('text/html', sprintf('<h1>%s</h1>', $content));

        if ($filePath) {
            $file_encoded = base64_encode(file_get_contents($filePath));
            $email->addAttachment(
                $file_encoded,
                "application/pdf",
                sprintf('rs_%s.pdf', now()->format('d-m-Y')),
                "attachment"
            );
        }

        $sendgrid = new \SendGrid(env('MAIL_SENDGRID_API_KEY'));
        $response = $sendgrid->send($email);

        if (!in_array($response->statusCode(), [200, 202])) {
            Log::error(sprintf('Could not send sendgrid email: %s', $response->body()));
        }

        return $response;
    }
}
