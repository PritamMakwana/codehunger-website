<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadSubmitted extends Mailable
{
    use Queueable, SerializesModels;
    public $requirementData,$UserEmail,$Title;

    /**
     * Create a new message instance.
     */
    public function __construct($Title,$requirementData,$UserEmail)
    {
        $this->requirementData = $requirementData;
        $this->UserEmail = $UserEmail;
        $this->Title = $Title;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(env('MAIL_FROM_ADDRESS'), 'No reply')
                    ->to(env('RECIPIENT_EMAIL'))
                    ->subject($this->Title)
                    ->markdown('email.lead-submit')
                    ->with([
                        'Title' => $this->Title,
                        'requirementData' => $this->requirementData,
                    ]);
    }
}
