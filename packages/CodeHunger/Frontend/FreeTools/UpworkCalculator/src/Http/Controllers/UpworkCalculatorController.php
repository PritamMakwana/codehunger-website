<?php

namespace CodeHunger\Frontend\FreeTools\UpworkCalculator\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;
use Illuminate\Http\Request;

class UpworkCalculatorController extends Controller
{
    use SEOToolsTrait;
    /**
     * The view for the Upwork tools page.
     * @return \Illuminate\View\View The view for the Upwork tools page.
     * @method GET /free/upwork-fee-calculator
     */
    public function upworkPage()
    {
        $this->seo()->setTitle('Upwork Fee Calculator: Calculate Client Fees & Freelancer Earnings');
        $this->seo()->setCanonical(url('/free/upwork-fee-calculator'));
        SEOMeta::addKeyword([
            'Upwork fee calculator',
            'Upwork client fees calculator',
            'Calculate Upwork freelancer fees',
            'Upwork service fee estimator',
            'Upwork transaction cost calculator',
            'Freelancer earnings calculator Upwork',
            'Upwork fixed-price fee calculator',
            'Upwork hourly contract fees',
            'Client payment fees Upwork',
            'Upwork project cost calculator',
            'Freelance platform fee calculator',
            'Upwork payment processing fees',
            'Calculate Upwork service charges',
            'Upwork commission calculator'
        ]);
        $this->seo()->setDescription('Our free Upwork fee calculator helps both clients and freelancers estimate transaction costs. Calculate Upwork service fees for fixed-price and hourly contracts, including client payment processing fees and freelancer net earnings. Essential tool for Upwork users.');
        return view('upworkcalculator::upwork.index');
    }

    /**
     * calculated earnings, Upwork fee, and fee percentage.
     * @param \Illuminate\Http\Request $request The request object containing invoiceTotal and lifetimeBillings parameters.
     * @return \Illuminate\Http\JsonResponse JSON response containing the calculated earnings, Upwork fee, and fee percentage.
     * @method POST /free/upwork-calculate
     */
    public function calculate(Request $request)
    {
        $invoiceTotal = $request->input('invoiceTotal');
        $lifetimeBillings = $request->input('lifetimeBillings');

        $feePercentage = $this->getFeePercentage($lifetimeBillings);
        $upworkFee = $invoiceTotal * ($feePercentage / 100);
        $earnings = $invoiceTotal - $upworkFee;

        return response()->json([
            'earnings' => $earnings,
            'upworkFee' => $upworkFee,
            'feePercentage' => $feePercentage,
        ]);
    }

    /**
     * The total lifetime billings of the freelancer on Upwork.
     * @param mixed $lifetimeBillings The total lifetime billings of the freelancer on Upwork.
     * @return int The fee percentage based on the lifetime billings.
     */
    private function getFeePercentage($lifetimeBillings)
    {
        if ($lifetimeBillings == 0 || $lifetimeBillings == '') {
            return 0;
        } elseif ($lifetimeBillings <= 500) {
            return 20;
        } elseif ($lifetimeBillings <= 10000) {
            return 10;
        } else {
            return 5;
        }
    }
}
