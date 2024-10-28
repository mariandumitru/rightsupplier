<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;

class NewLead extends Mailable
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
        /** @var  User $user */
        $user = $this->params['user'];

        App::setLocale($user->getLanguage());

        return new Envelope(
            subject: __('lead_notification.subject', ['company' => $user->company->name]),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        /** @var  User $user */
        $user = $this->params['user'];

        App::setLocale($user->getLanguage());

        return new Content(
            view: 'mail.new_lead',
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
