<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AiWebsiteAppCostEstimatorMail extends Mailable
{
    use Queueable, SerializesModels;

    public $idea;
    public $analysis;
    public $title;

    public function __construct($idea, $analysis, $title)
    {
        $this->idea = $idea;
        $this->analysis = $analysis;
        $this->title = $title;
    }

    public function build()
    {
        return $this->subject($this->title . '- AI Analysis Report')
            ->view('email.website-app-cost-estimator-analysis-report')
            ->with([
                'idea' => $this->idea,
                'analysis' => $this->analysis,
                'title' => $this->title,
            ]);
    }
}
