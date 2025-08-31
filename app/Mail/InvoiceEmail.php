<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;

class InvoiceEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $subject, $senderEmail, $emailMessage, $pdf;
    /**
     * Create a new message instance.
     */
    public function __construct(string $senderEmail, $subject, $emailMessage, $pdf)
    {
        $this->senderEmail = $senderEmail;
        $this->subject = $subject;
        $this->emailMessage = $emailMessage;
        $this->pdf = $pdf;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'invoicegenerator::invoice.email',
            with: ['subject' => $this->subject, 'senderEmail' => $this->senderEmail, 'emailMessage' => $this->emailMessage],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->pdf->getRealPath())
                ->as('invoice.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
