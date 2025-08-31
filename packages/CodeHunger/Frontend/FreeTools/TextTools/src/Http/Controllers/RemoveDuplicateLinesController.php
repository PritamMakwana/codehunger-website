<?php

namespace CodeHunger\Frontend\FreeTools\TextTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class RemoveDuplicateLinesController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Remove Duplicate Lines Tool page.
     *
     * @method GET /free/free-duplicate-line-cleaner
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Remove Duplicate Lines Tool – Clean & Deduplicate Text Instantly');
        $this->seo()->setCanonical(url('/free/free-duplicate-line-cleaner'));

        SEOMeta::addKeyword([
            'remove duplicate lines',
            'duplicate line cleaner',
            'text deduplicator tool',
            'online duplicate remover',
            'clean duplicate lines',
            'text cleaner tool',
            'remove repeated lines',
            'unique lines extractor',
            'free text deduplication tool',
            'duplicate text line remover'
        ]);

        $this->seo()->setDescription('Use our free Remove Duplicate Lines Tool to clean and deduplicate your text. Eliminate repeated lines instantly with options to sort and trim whitespace.');

        return view('text-tools::remove-duplicate-lines.index');
    }
}
