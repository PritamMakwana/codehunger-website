<?php

namespace CodeHunger\Frontend\FreeTools\AITools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class AITextSummarizerController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the AI Text Summarizer tool page.
     *
     * @method GET /free/ai-text-summarizer
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Best AI Text Summarizer Tool – Convert Long Text to Short Summaries Instantly');
        $this->seo()->setCanonical(url('/free/ai-text-summarizer'));
        SEOMeta::addKeyword([
            'Best AI text summarizer tool',
            'Summarize long text to short',
            'Free text summarization tool',
            'AI tools for summarizing text',
            'Best tool for text summaries'
        ]);
        $this->seo()->setDescription('Use the best AI Text Summarizer tool to instantly convert long articles, documents, or essays into short, meaningful summaries. Perfect for students, professionals, and content creators.');
        return view('ai-tools::ai-text-summarizer.index');
    }
}
