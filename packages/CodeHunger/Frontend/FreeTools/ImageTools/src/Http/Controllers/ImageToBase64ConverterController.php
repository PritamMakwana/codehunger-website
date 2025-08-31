<?php

namespace CodeHunger\Frontend\FreeTools\ImageTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class ImageToBase64ConverterController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Image to Base64 Converter tool page.
     *
     * @method GET /free/image-to-base64-converter
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Base64 Converter – Encode and Decode Easily Online');
        $this->seo()->setCanonical(url('/free/base64-converter'));
        SEOMeta::addKeyword([
            'Base64 converter',
            'encode to base64',
            'decode base64 online',
            'online base64 encoder decoder',
        ]);
        $this->seo()->setDescription('Quickly encode or decode Base64 with our online Base64 Converter tool. Perfect for developers and anyone working with encoded data. Fast, secure, and easy to use.');
        return view('image-tools::image-to-base64-converter.index');
    }
}
