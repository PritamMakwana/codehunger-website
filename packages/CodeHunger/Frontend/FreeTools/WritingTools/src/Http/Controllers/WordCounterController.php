<?php

namespace CodeHunger\Frontend\FreeTools\WritingTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class WordCounterController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Word Counter Tool page.
     *
     * @method GET /free/online-word-counter-free
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Free Word Counter Online - Count Words, Characters & Sentences Instantly');
        $this->seo()->setCanonical(url('/free/online-word-counter-free'));
        SEOMeta::addKeyword([
            'word counter',
            'free word counter',
            'online word counter',
            'character counter',
            'sentence counter',
            'paragraph counter',
            'word count tool',
            'text analysis',
            'word calculator',
            'count words online'
        ]);
        $this->seo()->setDescription('Instantly count words, characters, sentences, and paragraphs with our free online word counter tool. Perfect for writers, students, and professionals to analyze text quickly.');
        return view('writing-tools::word-counter.index');
    }
}
