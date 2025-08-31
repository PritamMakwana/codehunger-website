<?php

namespace CodeHunger\Frontend\FreeTools\WritingTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class ParaphrasingToolController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Paraphrasing Tool page.
     *
     * @method GET /free/free-sentence-rephraser-tool
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Free Paraphrasing Tool Online - Rewrite Text Instantly');
        $this->seo()->setCanonical(url('/free/free-sentence-rephraser-tool'));
        SEOMeta::addKeyword([
            'paraphrasing tool',
            'free paraphrasing tool',
            'online rewriter',
            'text rephraser',
            'sentence rewriter',
            'article rewriter',
            'plagiarism remover',
            'content spinner',
            'word changer',
            'academic paraphrasing tool'
        ]);
        $this->seo()->setDescription('Rewrite any text in seconds with our free online paraphrasing tool. Improve clarity, avoid plagiarism, and enhance your writing with our powerful rephraser. Perfect for students, writers, and professionals.');
        $key = env('GEMINI_API_KEY');
        return view('writing-tools::paraphrasing-tool.index', compact('key'));
    }
}
