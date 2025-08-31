<?php

namespace CodeHunger\Frontend\FreeTools\ColorTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class ContrastCheckerToolController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Contrast Checker Tool page.
     *
     * @method GET /free/check-color-contrast-free
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Free Online Color Contrast Checker - WCAG 2.1 Compliance Tool');
        $this->seo()->setCanonical(url('/free/check-color-contrast-free'));
        SEOMeta::addKeyword([
            'color contrast checker',
            'WCAG compliance tool',
            'accessibility checker',
            'color contrast ratio',
            'web accessibility tool',
            'AA AAA compliance',
            'text contrast checker',
            'foreground background contrast',
            'free contrast analyzer',
            'color accessibility tool'
        ]);
        $this->seo()->setDescription('Test color combinations for WCAG 2.1 compliance with our free contrast checker. Ensure your designs meet accessibility standards for text readability and ADA compliance.');
        return view('color-tools::contrast-checker.index');
    }
}
