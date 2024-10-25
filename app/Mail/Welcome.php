<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;

class Welcome extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(private array $params)
    {
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        App::setLocale($this->params['language']);

        /** @var  User $user */
        $user = $this->params['user'];

        $subject = $user->isSupplier() ? __('welcome_email_supplier.subject') : __('welcome_email_client.subject');
        return new Envelope(
            from:    'support@rightsupplier.eu',
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        App::setLocale($this->params['language']);

        /** @var  User $user */
        $user = $this->params['user'];

        $view = $user->isSupplier() ? 'mail.welcome_supplier' : 'mail.welcome_client';
        return new Content(
            view: $view,
            with: ['user' => $user]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
