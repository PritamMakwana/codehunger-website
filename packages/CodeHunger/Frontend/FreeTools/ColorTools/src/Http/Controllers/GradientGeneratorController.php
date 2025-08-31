<?php

namespace CodeHunger\Frontend\FreeTools\ColorTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class GradientGeneratorController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Gradient Generator Tool page.
     *
     * @method GET /free/free-gradient-css-maker
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Free Online Gradient Generator - Create Beautiful CSS Gradients');
        $this->seo()->setCanonical(url('/free/free-gradient-css-maker'));
        SEOMeta::addKeyword([
            'gradient generator',
            'css gradient generator',
            'online gradient tool',
            'color gradient maker',
            'linear gradient generator',
            'radial gradient creator',
            'web gradient tool',
            'background gradient maker',
            'free gradient generator',
            'custom css gradients'
        ]);
        $this->seo()->setDescription('Create stunning CSS gradients with our free online gradient generator. Perfect for web designers and developers. Generate linear and radial gradients with custom color stops and angles.');
        return view('color-tools::gradient-generator.index');
    }
}
