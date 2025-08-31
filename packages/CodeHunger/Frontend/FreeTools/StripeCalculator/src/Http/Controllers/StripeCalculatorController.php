<?php

namespace CodeHunger\Frontend\FreeTools\StripeCalculator\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class StripeCalculatorController extends Controller
{
    use SEOToolsTrait;

    /**
     * The view for the Stripe fee calculator page.
     * @return \Illuminate\View\View The view for the Stripe fee calculator page.
     * @method GET /free/stripe-calculator
     */
    public function stripePage()
    {
        $this->seo()->setTitle('Stripe Fee Calculator: Calculate Seller Fees for International & Card Transactions');
        $this->seo()->setCanonical(url('/free/stripe-fee-calculator-for-sellers'));
        SEOMeta::addKeyword([
            'Stripe fee calculator',
            'Stripe seller fees calculator',
            'Stripe international transaction calculator',
            'Stripe card processing fees',
            'Goods and services fee calculator Stripe',
            'Calculate Stripe transaction fees',
            'Stripe merchant fees estimator',
            'Stripe payment processing costs',
            'Ecommerce Stripe fee calculator',
            'Stripe cross-border fees',
            'Stripe business transaction calculator',
            'Online payment fee calculator Stripe',
            'Stripe processing fee breakdown'
        ]);
        $this->seo()->setDescription('Our free Stripe fee calculator helps businesses and sellers estimate transaction costs for card payments, international sales, and goods & services. Calculate Stripe processing fees, seller costs, and cross-border charges instantly.');
        return view('stripecalculator::stripe.index');
    }
}
