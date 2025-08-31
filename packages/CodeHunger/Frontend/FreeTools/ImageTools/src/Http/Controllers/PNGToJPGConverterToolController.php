<?php

namespace CodeHunger\Frontend\FreeTools\ImageTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class PNGToJPGConverterToolController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the PNG to JPG Converter tool page.
     *
     * @method GET /free/png-to-jpg-converte
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('PNG to JPG Converter – Convert Images Online for Free');
        $this->seo()->setCanonical(url('/free/png-to-jpg-converter'));
        SEOMeta::addKeyword([
            'PNG to JPG converter',
            'convert PNG to JPG online',
            'image format converter',
            'online PNG to JPG tool',
            'free image converter',
        ]);
        $this->seo()->setDescription('Convert PNG images to JPG format instantly with our free online tool. No installation needed - simply upload and download your converted images in seconds. Preserve quality while reducing file size.');
        return view('image-tools::png-to-jpg-converter.index');
    }
}
