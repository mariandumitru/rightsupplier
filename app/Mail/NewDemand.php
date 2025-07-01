<?php

namespace App\Mail;

use App\Models\Demand;
use App\Services\Mail\MailServiceInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewDemand extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(private Demand $demand)
    {
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Demand',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $client = $this->demand->buyer->name;

        return new Content(
            view: MailServiceInterface::NEW_DEMAND,
            with: [
                      'client'      => $client,
                      'demand'      => $this->demand,
                      'subcategory' => $this->demand->subcategory->name,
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
