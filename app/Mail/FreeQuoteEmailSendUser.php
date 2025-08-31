<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FreeQuoteEmailSendUser extends Mailable
{
    use Queueable, SerializesModels;

    public $Title, $Message, $UserEmail, $pdfPath;


    /**
     * Create a new message instance.
     */
    public function __construct($Title, $Message, $UserEmail)
    {
        $this->Title = $Title;
        $this->Message = $Message;
        $this->UserEmail = $UserEmail;
        $this->pdfPath = public_path('codehungeremail/codehunger-quote.pdf');
    }

    public function build()
    {

        return $this->from(env('MAIL_FROM_ADDRESS'), 'No reply')
            ->to($this->UserEmail)
            ->subject($this->Title)
            ->markdown('email.free-quote-email-send-user')
            ->with([
                'Title' => $this->Title,
                'Message' => $this->Message,
            ])
            ->attach($this->pdfPath, [
                'as' => 'codehunger-quote.pdf',
                'mime' => 'application/pdf',
            ]);

    }
}
