<?php

namespace CodeHunger\Frontend\FreeTools\RobotsTxt\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class RobotsTxtGenerator extends Controller
{
    use SEOToolsTrait;

    /**
     * Display a robots.txt generator tool.
     * @return \Illuminate\View\View The view for the robots.txt generator page.
     * @method GET /free/robots-generator
     */
    public function robotsGeneratorPage()
    {
        $this->seo()->setTitle('Free Robots.txt Generator: Optimize Your Website\'s SEO and Crawl Efficiency');
        $this->seo()->setCanonical(url('/free/robots-generator'));
        SEOMeta::addKeyword([
            'robots.txt generator',
            'free robots.txt generator',
            'SEO robots.txt',
            'create robots.txt file',
            'robots.txt file for SEO',
            'optimize website crawl',
            'search engine indexing control',
            'website crawl efficiency',
            'robots.txt tool',
            'SEO optimization tool',
        ]);
        $this->seo()->setDescription('Easily create a customized robots.txt file with our free generator to optimize your website\'s SEO. Control which pages search engines can crawl and index, improving your site\'s visibility and performance. Enhance your SEO strategy with a properly configured robots.txt file for better search engine rankings.');
        return view('robots-txt::robots_txt.index');
    }
}
