<?php

namespace CodeHunger\Frontend\FreeTools\TextTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class CaseConverterController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Case Converter Tool page.
     *
     * @method GET /free/text-case-converter-free
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Case Converter Tool – Convert Text to Uppercase, Lowercase, Sentence & More');
        $this->seo()->setCanonical(url('/free/text-case-converter-free'));

        SEOMeta::addKeyword([
            'case converter',
            'text case converter',
            'uppercase to lowercase',
            'lowercase to uppercase',
            'sentence case tool',
            'title case online',
            'text format converter',
            'convert text case online',
            'free case converter tool',
            'online case changer'
        ]);

        $this->seo()->setDescription('Use our free Case Converter Tool to quickly change your text to uppercase, lowercase, sentence case, title case, or capitalized case online. No sign-up needed.');

        return view('text-tools::case-converter.index');
    }
}
