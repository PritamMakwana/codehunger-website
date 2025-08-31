<?php

namespace CodeHunger\Frontend\FreeTools\TextTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class TextReverserController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Text Reverser Tool page.
     *
     * @method GET /free/reverse-your-text-free-tool
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Text Reverser Tool – Instantly Reverse Your Text Online');
        $this->seo()->setCanonical(url('/free/reverse-your-text-free-tool'));

        SEOMeta::addKeyword([
            'text reverser',
            'reverse text tool',
            'reverse your text',
            'flip text online',
            'text backwards generator',
            'online text reverser',
            'free reverse text converter',
            'mirror text generator',
            'reverse letters or words',
            'backward text tool'
        ]);

        $this->seo()->setDescription('Use our free Text Reverser Tool to flip your text backwards instantly. Reverse entire text, words, or characters with one click.');

        return view('text-tools::text-reverser.index');
    }
}
