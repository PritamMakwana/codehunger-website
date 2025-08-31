<?php

namespace CodeHunger\Frontend\FreeTools\WritingTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class GrammarCheckerController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Grammar Checker Tool page.
     *
     * @method GET /free/check-grammar-free-tool
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Grammar Checker Online – Free Grammar and Punctuation Corrector');
        $this->seo()->setCanonical(url('/free/check-grammar-free-tool'));
        SEOMeta::addKeyword([
            'grammar checker',
            'free grammar checker',
            'online grammar check',
            'punctuation checker',
            'spell checker',
            'grammar correction',
            'proofread online',
            'check grammar and spelling',
            'essay checker'
        ]);
        $this->seo()->setDescription('Check your writing for grammar, spelling, and punctuation errors online for free! Our grammar checker helps improve your text instantly. Perfect for essays, emails, and reports.');
        $key = env('GEMINI_API_KEY');
        return view('writing-tools::grammar-checker.index', compact('key'));
    }
}
