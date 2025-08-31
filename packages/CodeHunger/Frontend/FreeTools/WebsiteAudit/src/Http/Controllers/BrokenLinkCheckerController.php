<?php

namespace CodeHunger\Frontend\FreeTools\WebsiteAudit\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class BrokenLinkCheckerController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Broken Link Checker Tool page.
     *
     * @method GET /free/scan-broken-links-free
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Broken Link Checker – Find & Fix Dead Links Instantly');
        $this->seo()->setCanonical(url('/free/scan-broken-links-free'));
        SEOMeta::addKeyword([
            'broken link checker',
            'dead link finder',
            'check website for broken links',
            'SEO link audit',
            'link checker tool',
            '404 link finder',
            'free broken link checker online',
            'link validation tool',
            'website link scanner',
            'broken url detector'
        ]);
        $this->seo()->setDescription('Use our free online Broken Link Checker to quickly scan any webpage or website for broken, dead, or invalid links. Perfect for SEO audits, developers, and website owners.');
        $key = env('GEMINI_API_KEY');
        return view('website-audit-tools::broken-link-checker.index', compact('key'));
    }
}
