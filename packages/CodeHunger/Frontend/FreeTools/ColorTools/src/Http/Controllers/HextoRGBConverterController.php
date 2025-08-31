<?php

namespace CodeHunger\Frontend\FreeTools\ColorTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class HextoRGBConverterController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Hex to RGB Converter Tool page.
     *
     * @method GET /free/hex-to-rgb-free-convertor
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Hex to RGB Converter – Free Online Color Code Conversion Tool');
        $this->seo()->setCanonical(url('/free/hex-to-rgb-free-convertor'));
        SEOMeta::addKeyword([
            'hex to rgb',
            'color code converter',
            'hex color to rgb',
            'hex to rgba',
            'convert hex to rgb online',
            'color format converter',
            'free hex converter',
            'web color converter',
            'hex color utility',
            'hex rgb tool'
        ]);
        $this->seo()->setDescription('Easily convert HEX color codes to RGB values using our free online tool. Fast, accurate, and perfect for web designers, developers, and digital artists.');
        return view('color-tools::hex-to-rgb-converter.index');
    }
}
