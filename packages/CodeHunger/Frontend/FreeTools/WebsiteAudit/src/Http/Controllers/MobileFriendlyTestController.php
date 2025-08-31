<?php

namespace CodeHunger\Frontend\FreeTools\WebsiteAudit\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class MobileFriendlyTestController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Mobile Friendly Test Tool page.
     *
     * @method GET /free/mobile-responsiveness-check-free
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Mobile Friendly Test Tool – Check Website Responsiveness Instantly');
        $this->seo()->setCanonical(url('/free/mobile-responsiveness-check-free'));

        SEOMeta::addKeyword([
            'mobile friendly test',
            'responsive website checker',
            'mobile responsiveness test',
            'check site mobile view',
            'mobile device compatibility tool',
            'website mobile test',
            'free mobile-friendly checker',
            'mobile screen preview',
            'mobile layout checker',
            'responsive web design tester'
        ]);

        $this->seo()->setDescription('Use our free Mobile Friendly Test Tool to instantly check if your website is optimized for smartphones and tablets. Improve usability, SEO, and mobile performance.');
        $key = env('GEMINI_API_KEY');
        return view('website-audit-tools::mobile-friendly-test.index', compact('key'));
    }
}
