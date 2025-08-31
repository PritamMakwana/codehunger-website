<?php

namespace CodeHunger\Frontend\FreeTools\ImageTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class ImageCompressorController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Image Compressor Tool page.
     *
     * @method GET /free/image-compressor
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Online Image Compressor – Compress Images for Free');
        $this->seo()->setCanonical(url('/free/image-compressor'));
        SEOMeta::addKeyword([
            'image compressor',
            'compress image online',
            'free image compressor',
            'reduce image size',
            'optimize image',
            'compress jpg',
            'compress png',
            'compress webp'
        ]);
        $this->seo()->setDescription('Compress your images online for free! Easily reduce the file size of JPG, PNG, GIF, and WebP images to optimize your website\'s loading speed and save storage space. No software installation required.');
        return view('image-tools::image-compressor.index');
    }
}
