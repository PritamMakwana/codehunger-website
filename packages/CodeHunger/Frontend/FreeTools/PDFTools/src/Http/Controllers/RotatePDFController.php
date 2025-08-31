<?php

namespace CodeHunger\Frontend\FreeTools\PDFTools\Http\Controllers;


use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class RotatePDFController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Rotate PDF Tool page.
     *
     * @method GET /free/rotate-pdf
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Rotate PDF Online – Fix PDF Orientation Quickly and Easily');
        $this->seo()->setCanonical(url('/free/rotate-pdf'));
        SEOMeta::addKeyword([
            'rotate pdf',
            'fix pdf orientation',
            'pdf rotation tool',
            'free pdf rotator',
            'online pdf rotation',
            'pdf tool',
            'adjust pdf pages'
        ]);
        $this->seo()->setDescription('Rotate PDF pages online for free. Easily correct the orientation of your PDF documents without any software installation or registration. Fast, secure, and accurate PDF rotation.');
        return view('pdf-tools::rotate-pdf.index');
    }
}
