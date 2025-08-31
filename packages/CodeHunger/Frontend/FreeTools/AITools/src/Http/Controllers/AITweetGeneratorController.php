<?php

namespace CodeHunger\Frontend\FreeTools\AITools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class AITweetGeneratorController extends Controller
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
        $this->seo()->setTitle('AI Tweet Generator – Instantly Create Engaging Tweets with AI | Post Generation Tool');
        $this->seo()->setCanonical(url('/free/ai-tweet-generator'));
        SEOMeta::addKeyword([
            'AI tweet generator',
            'generate tweets online',
            'AI social media tools',
            'tweet ideas generator',
            'post generation',
        ]);
        $this->seo()->setDescription('Effortlessly generate creative and engaging tweets with our AI Tweet Generator. Perfect for boosting your social media presence and simplifying **post generation**. Enter your topic and get instant tweet suggestions powered by AI.');
        $key = env('GEMINI_API_KEY');
        return view('ai-tools::ai-tweet-generator.index', compact('key'));
    }
}
