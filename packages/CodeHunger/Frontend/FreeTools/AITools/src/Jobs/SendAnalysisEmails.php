<?php

namespace CodeHunger\Frontend\FreeTools\AITools\Jobs;

use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Mail\AiWebsiteAppCostEstimatorMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendAnalysisEmails implements ShouldQueue
{

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $userEmail;
    public $idea;
    public $analysis;
    public $title;

    public function __construct($userEmail, $idea, $analysis, $title)
    {
        $this->userEmail = $userEmail;
        $this->idea = $idea;
        $this->analysis = $analysis;
        $this->title = $title;
    }

    public function handle()
    {
        // Send to user
        Mail::to($this->userEmail)
            ->send(new AiWebsiteAppCostEstimatorMail(
                $this->idea,
                $this->analysis,
                $this->title
            ));

        // Send to admin
        Mail::to("hungerforcode@gmail.com")
            ->send(new AiWebsiteAppCostEstimatorMail(
                $this->idea,
                $this->analysis,
                $this->title
            ));
    }
}
