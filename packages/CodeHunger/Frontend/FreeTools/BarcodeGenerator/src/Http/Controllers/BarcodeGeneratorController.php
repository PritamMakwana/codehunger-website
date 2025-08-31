<?php

namespace CodeHunger\Frontend\FreeTools\BarcodeGenerator\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;
use DNS1D;
use Illuminate\Http\Request;

class BarcodeGeneratorController extends Controller
{
    use SEOToolsTrait;
    /**
     *"Free Barcode Generator" page
     * @return \Illuminate\View\View The view for the barcode generator page.
     * @method GET /free/barcode-generator
     */
    public function barcodeGeneratorPage()
    {
        $this->seo()->setTitle('Free Barcode Generator: Create Customized and High-Quality Barcodes Easily');
        $this->seo()->setCanonical(url('/free/barcode-generator'));
        SEOMeta::addKeyword([
            'Free barcode generator',
            'Barcode creation tool',
            'Generate barcodes online',
            'Custom barcode generator',
            'Barcode maker',
            'Professional barcode creation',
            'Barcode generator for products',
            'Easy barcode creation',
            'High-quality barcodes',
            'Barcode software',
        ]);
        $this->seo()->setDescription('Use our free barcode generator to create customized and high-quality barcodes for your products quickly and easily. Ideal for retail, inventory, and packaging needs, this tool offers accuracy and compatibility with various systems. Streamline your business operations with our easy-to-use barcode creation tool.');
        return view('barcode::barcode.index');
    }

    /**
     * Displaying the generated barcode or an error message.
     * @param \Illuminate\Http\Request $request The request object containing user input.
     * @return \Illuminate\View\View The view displaying the generated barcode or an error message.
     * @method POST /free/barcode-generator-data
     */
    public function barcodeGeneratorData(Request $request)
    {
        $data = $request->validate([
            'barcode_type' => 'required',
            'barcode_data' => 'required',
            'barcode_title' => 'nullable',
            'barcode_note' => 'nullable',
        ]);

        try {
            $barcode = DNS1D::getBarcodeSVG($data['barcode_data'], $data['barcode_type']);
        } catch (\Exception $e) {
            $Merror = "Please Enter Valid Barcode Value Related Type.";
            return view('barcode::barcode.index', compact('Merror'));
        }
        return view('barcode::barcode.index', compact('barcode', 'data'));
    }
}
