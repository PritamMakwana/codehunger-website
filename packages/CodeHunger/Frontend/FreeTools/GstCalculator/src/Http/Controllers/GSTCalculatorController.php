<?php

namespace CodeHunger\Frontend\FreeTools\GstCalculator\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class GSTCalculatorController extends Controller
{
    use SEOToolsTrait;

    /**
     * "GST Calculator" page.
     * @return \Illuminate\View\View The view for the GST calculator page..
     * @method GET /free/gst-calculator
     */
    public function gstCalculatorPage()
    {
        $this->seo()->setTitle('Free GST Calculator: Accurate and Easy GST Computation for Your Transactions');
        $this->seo()->setCanonical(url('/free/gst-calculator'));
        SEOMeta::addKeyword([
            'GST calculator',
            'free GST calculator',
            'GST calculation tool',
            'GST tax calculator',
            'calculate GST online',
            'GST calculator for businesses',
            'GST rate calculator',
            'accurate GST calculations',
            'GST tax tool',
            'online GST calculator',
        ]);
        $this->seo()->setDescription('Use our free GST calculator to quickly and accurately compute Goods and Services Tax for any transaction. Ideal for businesses and individuals, this tool simplifies your GST calculations, ensuring compliance and precise tax management. Enter your amount and get instant results to streamline your financial processes.');
        return view('gst-calculator::gst.index');
    }
}
