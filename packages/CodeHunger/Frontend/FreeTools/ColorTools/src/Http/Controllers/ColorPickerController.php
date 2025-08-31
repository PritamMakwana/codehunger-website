<?php

namespace CodeHunger\Frontend\FreeTools\ColorTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class ColorPickerController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Color Picker Toolpage.
     *
     * @method GET /free/pick-colors-online-free
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Free Online Color Picker Tool - Select, Convert & Identify Colors Easily');
        $this->seo()->setCanonical(url('/free/pick-colors-online-free'));
        SEOMeta::addKeyword([
            'color picker',
            'online color picker',
            'hex color picker',
            'rgb color picker',
            'hsl color picker',
            'color converter',
            'color palette generator',
            'web color tool',
            'color scheme tool',
            'free color picker'
        ]);
        $this->seo()->setDescription('Our free online color picker tool helps you identify, convert, and work with colors in HEX, RGB, HSL formats. Perfect for designers, developers, and artists.');
        return view('color-tools::color-picker.index');
    }
}
