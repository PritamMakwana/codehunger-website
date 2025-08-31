<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AiWebsiteAppCostEstimatorMailOtp extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $title;

    public function __construct($otp, $title)
    {
        $this->otp = $otp;
        $this->title = $title;
    }

    public function build()
    {
        return $this->subject($this->title)
            ->view('email.website-app-cost-estimator-verify-otp')
            ->with(['otp' => $this->otp, 'title' => $this->title]);
    }
}
