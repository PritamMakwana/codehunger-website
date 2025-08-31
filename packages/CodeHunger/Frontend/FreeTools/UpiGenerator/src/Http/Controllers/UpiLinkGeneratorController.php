<?php

namespace CodeHunger\Frontend\FreeTools\UpiGenerator\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class UpiLinkGeneratorController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display a UPI generator tool.
     * @return \Illuminate\View\View The view for the UPI generator page.
     * @method GET /free/upi-generator
     */
    public function UpIGeneratorPage()
    {
        $this->seo()->setTitle('Free UPI QR Code Generator | Create UPI QR Codes Instantly Online');
        $this->seo()->setCanonical(url('/free/upi-generator'));
        SEOMeta::addKeyword([
            'Free UPI QR Code Generator',
            'UPI QR Code Maker',
            'Create UPI QR Codes Online',
            'UPI QR Code Generator Free',
            'Custom UPI QR Code Creator',
            'UPI QR Code Design Tool',
            'Generate UPI QR Codes Instantly',
            'UPI QR Code Generator No Signup',
            'Online UPI QR Code Generator',
            'Free UPI QR Code Tool',
        ]);
        $this->seo()->setDescription('Create and customize your own UPI QR codes instantly with our free online UPI QR code generator. No signup required—design your UPI QR code with ease and download in seconds. Perfect for personal and business use!');
        return view('upi::upi.index');
    }

    /**
     * Displaying the QR code and payment details
     * @return \Illuminate\View\View The view displaying the QR code and payment details
     * @param string $upi The UPI ID of the paye.
     * @param float $amount The amount to be paid.
     * @method GET /free/upi-generator-data
     */
    public function UpIGeneratorLink($upi, $amount)
    {
        $data = 'upi://pay?pa=' . $upi . '&am=' . $amount . '&cu=INR';
        $qrCode = QrCode::size(300)->generate($data);
        return view('upi::upi.upi-page', compact('qrCode', 'upi', 'amount', 'data'));
    }
}
