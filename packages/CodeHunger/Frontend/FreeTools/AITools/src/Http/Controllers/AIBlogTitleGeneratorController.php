<?php

namespace CodeHunger\Frontend\FreeTools\AITools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class AIBlogTitleGeneratorController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the AI Blog Title Generator tool page.
     *
     * @method GET /free/ai-text-summarizer
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('AI Blog Title Generator – Create Meta Titles & Short Titles Instantly');
        $this->seo()->setCanonical(url('/free/ai-blog-title-generator'));
        SEOMeta::addKeyword([
            'AI blog title generator',
            'blog title ideas',
            'generate blog titles',
            'AI tools for blogging',
            'meta title generator',
            'short title ideas',
            'AI meta title tool',
        ]);
        $this->seo()->setDescription('Generate catchy meta titles, short titles, and blog headings effortlessly with our AI Blog Title Generator. Perfect for bloggers, marketers, and SEO professionals.');
        return view('ai-tools::ai-blog-title-generator.index');
    }
}
