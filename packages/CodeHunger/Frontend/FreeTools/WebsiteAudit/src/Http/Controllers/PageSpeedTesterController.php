<?php

namespace CodeHunger\Frontend\FreeTools\WebsiteAudit\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class PageSpeedTesterController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Page Speed Tester Tool page.
     *
     * @method GET /free/test-page-speed-free-online
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Page Speed Tester – Analyze Your Website Performance Instantly');
        $this->seo()->setCanonical(url('/free/test-page-speed-free-online'));
        SEOMeta::addKeyword([
            'page speed tester',
            'website speed checker',
            'site performance analyzer',
            'free page speed tool',
            'test website load time',
            'page load speed checker',
            'GTmetrix alternative',
            'core web vitals tester',
            'online speed test for website',
            'website performance audit'
        ]);
        $this->seo()->setDescription('Use our free online Page Speed Tester tool to check how fast your website loads. Get detailed insights on performance, loading time, and optimization suggestions.');
        $key = env('GEMINI_API_KEY');
        return view('website-audit-tools::page-speed-tester.index', compact('key'));
    }
}
