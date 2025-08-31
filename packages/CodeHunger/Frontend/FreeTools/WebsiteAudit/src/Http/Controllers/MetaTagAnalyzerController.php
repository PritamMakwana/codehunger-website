<?php

namespace CodeHunger\Frontend\FreeTools\WebsiteAudit\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class MetaTagAnalyzerController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Meta Tag Analyzer Tool page.
     *
     * @method GET /free/analyze-meta-tags-free
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Meta Tag Analyzer Tool – Check and Improve Your Website SEO Meta Tags');
        $this->seo()->setCanonical(url('/free/meta-tag-analyzer-tool'));

        SEOMeta::addKeyword([
            'meta tag analyzer',
            'seo meta tag checker',
            'website meta tag analysis',
            'html tag audit tool',
            'meta description tester',
            'title tag checker',
            'free meta tag tester',
            'on-page seo analyzer',
            'meta seo tool',
            'meta tag optimization'
        ]);

        $this->seo()->setDescription('Use our free Meta Tag Analyzer Tool to evaluate your website’s title, description, keywords, and other important meta tags. Improve your on-page SEO easily.');
        $key = env('GEMINI_API_KEY');
        return view('website-audit-tools::meta-tag-analyzer.index', compact('key'));
    }
}
