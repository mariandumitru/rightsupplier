<?php

namespace App\Mail;

use App\Models\Offering;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;

class PendingOfferCreated extends Mailable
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

        /** @var Offering $offering */
        $offering = $this->params['offering'];

        $offer = App::isLocale('ro') ? $offering->subcategory->name_ro : $offering->subcategory->name;

        return new Envelope(
            subject: __('offer.created_notification.subject', ['offer' => $offer]),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        /** @var  User $user */
        $user = $this->params['user'];

        $offering = $this->params['offering'];
        App::setLocale($user->getLanguage());

        $offer = App::isLocale('ro') ? $offering->subcategory->name_ro : $offering->subcategory->name;

        return new Content(
            view: 'mail.pending_offer_created',
            with: [
                      'user'  => $user,
                      'offer' => $offer,
                      'image' => $offering->subcategory->image_url,
                  ]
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
