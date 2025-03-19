<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use SendGrid;
use SendGrid\Mail\Mail;
use SendGrid\Mail\TypeException;

class SendgridEmailClient
{
    public function __construct(
        private string $recipientEmail,
        private string $subject,
        private string $content
    )
    {
    }

    /**
     * @throws TypeException
     */
    public function send(): void
    {
        $email = new Mail();
        $email->setFrom(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        $email->setSubject($this->subject);
        $email->addTo($this->recipientEmail);
        $email->addContent('text/html', sprintf('<h1>%s</h1>>', $this->content));
        $sendgrid = new SendGrid(env('MAIL_SENDGRID_API_KEY'));
        $response = $sendgrid->send($email);

        if ($response->statusCode() !== 202) {
            throw new Exception(sprintf('Could not send sendgrid email: %s', $response->body()));
        }
    }
}
