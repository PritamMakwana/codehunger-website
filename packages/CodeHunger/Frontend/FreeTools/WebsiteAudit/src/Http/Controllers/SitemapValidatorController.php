<?php

namespace CodeHunger\Frontend\FreeTools\WebsiteAudit\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class SitemapValidatorController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Sitemap Validator Tool page.
     *
     * @method GET /free/sitemap-checker-free-tool
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Sitemap Validator Tool – Check & Validate Your XML Sitemap Online');
        $this->seo()->setCanonical(url('/free/sitemap-checker-free-tool'));

        SEOMeta::addKeyword([
            'sitemap validator',
            'xml sitemap checker',
            'sitemap testing tool',
            'seo sitemap audit',
            'sitemap status checker',
            'free sitemap validator',
            'sitemap error checker',
            'sitemap analyzer tool',
            'validate sitemap url',
            'seo tools sitemap checker'
        ]);

        $this->seo()->setDescription('Use our free Sitemap Validator Tool to test and validate your website’s XML sitemap for errors, broken URLs, and compliance with SEO best practices.');
        $key = env('GEMINI_API_KEY');
        return view('website-audit-tools::sitemap-validator.index', compact('key'));
    }
}
