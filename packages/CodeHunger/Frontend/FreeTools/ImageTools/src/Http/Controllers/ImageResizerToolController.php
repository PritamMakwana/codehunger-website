<?php

namespace CodeHunger\Frontend\FreeTools\ImageTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class ImageResizerToolController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Image Resizer Tool page.
     *
     * @method GET /free/image-resizer
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Image Resizer Online – Resize Images for Free');
        $this->seo()->setCanonical(url('/free/image-resizer'));
        SEOMeta::addKeyword([
            'image resizer',
            'resize image online',
            'photo resizer',
            'image size editor',
            'online image resizer',
            'free image resizer',
            'resize photo online',
            'change image dimensions'
        ]);
        $this->seo()->setDescription('Resize your images online for free! Easily adjust the width and height of your photos to meet specific requirements for social media, websites, or printing. No software installation required.');
        return view('image-tools::image-resizer.index');
    }
}
