<?php

namespace CodeHunger\Frontend\FreeTools\ImageTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class WebpConverterController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Webp Converter Tool page.
     *
     * @method GET /free/webp-converter
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('WebP Converter Online – Convert Images to WebP for Free');
        $this->seo()->setCanonical(url('/free/webp-converter'));
        SEOMeta::addKeyword([
            'webp converter',
            'convert to webp',
            'webp online',
            'image to webp',
            'free webp converter',
            'png to webp',
            'jpg to webp',
            'convert image format'
        ]);
        $this->seo()->setDescription('Convert your images to WebP format online for free! Easily convert JPG, PNG, and GIF images to WebP to optimize your website\'s loading speed and improve image quality. No software installation required.');
        return view('image-tools::webp-converter.index');
    }
}
