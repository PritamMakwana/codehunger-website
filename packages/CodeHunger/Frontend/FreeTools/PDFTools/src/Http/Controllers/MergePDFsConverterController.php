<?php

namespace CodeHunger\Frontend\FreeTools\PDFTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class MergePDFsConverterController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Merge PDFs Tool page.
     *
     * @method GET /free/combine-pdf-files-free-tool
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Merge PDFs Online – Combine Multiple PDF Files into One Document');
        $this->seo()->setCanonical(url('/free/combine-pdf-files-free-tool'));
        SEOMeta::addKeyword([
            'merge pdfs',
            'combine pdfs',
            'join pdf files',
            'free pdf merger',
            'online pdf joiner',
            'pdf tool',
            'pdf combiner'
        ]);
        $this->seo()->setDescription('Merge multiple PDF files into a single document online for free. Easily combine your PDF files without any software installation or registration. Fast, secure, and accurate PDF merging.');
        return view('pdf-tools::merge-pdfs.index');
    }
}
