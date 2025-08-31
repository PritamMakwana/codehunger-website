<?php

namespace CodeHunger\Frontend\FreeTools\WritingTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class ReadabilityCheckerController extends Controller
{
    use SEOToolsTrait;


    /**
     * Display the Readability Checker Tool page.
     *
     * @method GET /free/content-readability-check-free
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Free Readability Checker Online - Analyze Text Difficulty & Improve Writing');
        $this->seo()->setCanonical(url('/free/content-readability-check-free'));
        SEOMeta::addKeyword([
            'readability checker',
            'free readability test',
            'online readability analyzer',
            'text difficulty checker',
            'Flesch-Kincaid calculator',
            'writing improvement tool',
            'readability score',
            'grade level checker',
            'content analysis tool',
            'improve writing clarity'
        ]);
        $this->seo()->setDescription('Analyze your text\'s readability with our free online tool. Get instant scores (Flesch-Kincaid, Gunning Fog, etc.) and improve your writing for better comprehension.');
        $key = env('GEMINI_API_KEY');
        return view('writing-tools::readability-checker.index', compact('key'));
    }
}
