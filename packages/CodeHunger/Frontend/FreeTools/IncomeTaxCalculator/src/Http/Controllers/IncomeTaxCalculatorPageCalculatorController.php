<?php

namespace CodeHunger\Frontend\FreeTools\IncomeTaxCalculator\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class IncomeTaxCalculatorPageCalculatorController extends Controller
{
    use SEOToolsTrait;

    /**
     * "Income Tax Calculator" page.
     * @return \Illuminate\View\View The view for the Income Tax calculator page..
     * @method GET /free/income-tax-calculator
     */
    public function incomeTaxCalculatorPage()
    {
        $this->seo()->setTitle('Free Income Tax Calculator: Accurate Tax Computation for Your Transactions');
        $this->seo()->setCanonical(url('/free/income-tax-calculator'));
        SEOMeta::addKeyword([
            'Income tax calculator',
            'free income tax calculator',
            'tax calculation tool',
            'calculate income tax online',
            'accurate income tax calculations',
            'income tax calculator for businesses',
            'online income tax calculator',
        ]);
        $this->seo()->setDescription('Use our free Income Tax calculator to quickly and accurately compute taxes for your transactions. Ideal for businesses and individuals, this tool simplifies your tax calculations, ensuring compliance and precise financial management. Enter your amounts and get instant results to streamline your processes.');
        return view('incometax-calculator::index');
    }
    
}
