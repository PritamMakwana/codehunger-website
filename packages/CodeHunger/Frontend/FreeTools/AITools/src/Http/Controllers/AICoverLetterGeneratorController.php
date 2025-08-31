<?php

namespace CodeHunger\Frontend\FreeTools\AITools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class AICoverLetterGeneratorController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the AI Cover Letter Generator tool page.
     *
     * @method GET /free/ai-text-summarizer
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('AI Cover Letter Generator – Create Professional Resume Cover Letters Instantly | Free Tool');
        $this->seo()->setCanonical(url('/free/ai-cover-letter-generator'));
        SEOMeta::addKeyword([
            'AI cover letter generator',
            'free tool',
            'resume cover letter',
            'cover letter builder',
            'generate cover letter online',
            'AI tools for job applications',
            'cover letter latex form',
        ]);
        $this->seo()->setDescription('Generate professional and personalized resume cover letters instantly with our **free AI Cover Letter Generator**. Perfect for job seekers looking to make a great first impression. Simply enter your details and get a tailored cover letter in seconds, even in a format suitable for **cover letter LaTeX form** if needed.');
        $key = env('GEMINI_API_KEY');
        return view('ai-tools::ai-cover-letter-generator.index', compact('key'));
    }
}
