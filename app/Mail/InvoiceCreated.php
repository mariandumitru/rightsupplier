<?php

namespace App\Mail;

use App\Dto\Invoice\ResponseInvoiceDto;
use App\Services\Mail\MailServiceInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceCreated extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(private ResponseInvoiceDto $responseInvoiceDto)
    {
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $supplierName = $this->responseInvoiceDto->companyName ?? 'Unknown Supplier';

        return new Envelope(
            subject: sprintf('Invoice Created for %s', $supplierName),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: MailServiceInterface::INVOICE_CREATED,
            with: ['invoiceDto' => $this->responseInvoiceDto]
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
