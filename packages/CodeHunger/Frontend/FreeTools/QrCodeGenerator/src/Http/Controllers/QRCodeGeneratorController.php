<?php
namespace CodeHunger\Frontend\FreeTools\QrCodeGenerator\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRCodeGeneratorController extends Controller
{
    use SEOToolsTrait;
    /**
     * Display a QR code generator tool.
     * @return \Illuminate\View\View The view for the qr code generator page.
     * @method GET /free/qrcode-generator
     */
    public function qrCodeGeneratorPage()
    {
        $this->seo()->setTitle('Free QR Code Generator | Create Custom QR Codes Instantly Online');
        $this->seo()->setCanonical(url('/free/qrcode-generator'));
        SEOMeta::addKeyword([
            'Free QR Code Generator',
            'QR Code Maker',
            'Create QR Codes Online',
            'QR Code Generator Free',
            'Custom QR Code Creator',
            'QR Code Design Tool',
            'Generate QR Codes Instantly',
            'QR Code Generator No Signup',
            'Online QR Code Generator',
            'Free QR Code Tool',
        ]);
        $this->seo()->setDescription('Create and customize your own QR codes instantly with our free online QR code generator. No signup required—design your QR code with ease and download in seconds. Perfect for personal and business use!');
        return view('qrcode::qrcode.index');
    }

    /**
     * Generator QR code generator functionality.
     * @return \Illuminate\View\View The view for the qr code generator page.
     * @param Request $request
     * @method POSt /free/qrcode-generator-data
     */
    public function qrCodeGeneratorData(Request $request)
    {
        $request->validate([
            'text' => 'required',
        ]);

        $text = $request->text;
        $qrCode = QrCode::size(300)->generate($request->text);
        return view('qrcode::qrcode.index', compact('qrCode', 'text'));
    }

}
