<?php

namespace CodeHunger\Frontend\FreeTools\WritingTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class PlagiarismCheckerController extends Controller
{
    use SEOToolsTrait;


    /**
     * Display the Plagiarism Checker Tool page.
     *
     * @method GET /free/free-plagiarism-check-online
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Free Plagiarism Checker Tool - Scan Text for Duplicate Content Online');
        $this->seo()->setCanonical(url('/free/free-plagiarism-check-online'));
        SEOMeta::addKeyword([
            'plagiarism checker',
            'free plagiarism scanner',
            'check duplicate content online',
            'text originality tool',
            'online plagiarism detector',
            'plagiarism checker for students',
            'free content checker',
            'duplicate text checker',
            'check copied content',
            'academic plagiarism tool'
        ]);
        $this->seo()->setDescription('Use our free Plagiarism Checker Tool to scan your text for duplicate content. Get instant results, ensure originality, and avoid academic or content penalties.');
        $key = env('GEMINI_API_KEY');
        return view('writing-tools::plagiarism-checker.index', compact('key'));
    }
}
