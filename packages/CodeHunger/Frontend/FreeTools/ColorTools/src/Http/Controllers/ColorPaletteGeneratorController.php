<?php

namespace CodeHunger\Frontend\FreeTools\ColorTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class ColorPaletteGeneratorController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Color Palette Generator Tool page.
     *
     * @method GET /free/generate-color-palettes-free
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Free Online Color Palette Generator - Create Perfect Color Schemes');
        $this->seo()->setCanonical(url('/free/generate-color-palettes-free'));
        SEOMeta::addKeyword([
            'color palette generator',
            'color scheme generator',
            'online color tool',
            'color palette creator',
            'color combination generator',
            'web color palette',
            'design color palette',
            'color wheel generator',
            'free palette generator',
            'custom color schemes'
        ]);
        $this->seo()->setDescription('Generate beautiful color palettes with our free online tool. Perfect for designers, artists, and developers. Create harmonious color schemes for websites, branding, and graphic design.');
        return view('color-tools::color-palette-generator.index');
    }
}
