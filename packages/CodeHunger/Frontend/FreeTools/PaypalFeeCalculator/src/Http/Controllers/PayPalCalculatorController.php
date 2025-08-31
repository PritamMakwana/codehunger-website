<?php

namespace CodeHunger\Frontend\FreeTools\PaypalFeeCalculator\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;
use Illuminate\Http\Request;

class PayPalCalculatorController extends Controller
{
    use SEOToolsTrait;
    protected $feeStructures = [
        'US Domestic' => [
            'Invoicing, PayPal Checkout, Venmo' => ['percentage' => 3.49, 'fixed' => 0.49],
            'Credit and Debit Cards' => ['percentage' => 2.99, 'fixed' => 0.49],
            'Goods and Services, Donations' => ['percentage' => 2.89, 'fixed' => 0.49],
            'Charity' => ['percentage' => 1.99, 'fixed' => 0.49],
            'Micropayment' => ['percentage' => 4.99, 'fixed' => 0.09],
            'PayPal Guest Checkout - American Express Payments' => ['percentage' => 3.5, 'fixed' => 0.00],
            'QR code - $10.01 and above' => ['percentage' => 1.9, 'fixed' => 0.10],
            'QR code - $10 and below' => ['percentage' => 2.4, 'fixed' => 0.05],
        ],
        'US International' => [
            'Invoicing, PayPal Checkout, Venmo' => ['percentage' => 4.99, 'fixed' => 0.49],
            'Credit and Debit Cards' => ['percentage' => 4.49, 'fixed' => 0.49],
            'Goods and Services, Donations' => ['percentage' => 4.39, 'fixed' => 0.49],
            'Charity' => ['percentage' => 3.49, 'fixed' => 0.49],
            'Micropayment' => ['percentage' => 6.49, 'fixed' => 0.09],
        ],
        'Canada Domestic' => [
            'Standard' => ['percentage' => 2.9, 'fixed' => 0.30],
            'Charitable Organizations' => ['percentage' => 1.6, 'fixed' => 0.30],
            'PayPal Payments Pro' => ['percentage' => 2.9, 'fixed' => 0.30],
            'Virtual Terminal' => ['percentage' => 3.1, 'fixed' => 0.30],
            'Micropayment' => ['percentage' => 5.0, 'fixed' => 0.05],
        ],
        'Canada From U.S.' => [
            'Standard' => ['percentage' => 3.7, 'fixed' => 0.30],
            'Charitable Organizations' => ['percentage' => 1.6, 'fixed' => 0.30],
            'PayPal Payments Pro' => ['percentage' => 3.7, 'fixed' => 0.30],
            'Virtual Terminal' => ['percentage' => 3.9, 'fixed' => 0.30],
            'Micropayment' => ['percentage' => 5.0, 'fixed' => 0.05],
        ],
        'Canada From Outside Canada or U.S.' => [
            'Standard' => ['percentage' => 3.9, 'fixed' => 0.30],
            'Charitable Organizations' => ['percentage' => 2.6, 'fixed' => 0.30],
            'PayPal Payments Pro' => ['percentage' => 3.9, 'fixed' => 0.30],
            'Virtual Terminal' => ['percentage' => 4.1, 'fixed' => 0.30],
            'Micropayment' => ['percentage' => 6.0, 'fixed' => 0.05],
        ],
        'Canada American Express' => [
            'Standard' => ['percentage' => 3.5, 'fixed' => 0.00],
        ],
        'India Local' => [
            'Standard' => ['percentage' => 2.5, 'fixed' => 3.00],
        ],
        'India International' => [
            'Up to $3000 monthly sales' => ['percentage' => 4.4, 'fixed' => 3.00],
            '$3000+ to $10,000 monthly sales' => ['percentage' => 3.9, 'fixed' => 3.00],
            '$10,000+ to $100,000 monthly sales' => ['percentage' => 3.7, 'fixed' => 3.00],
            '$100,000+ monthly sales' => ['percentage' => 3.4, 'fixed' => 3.00],
        ],
        'United Kingdom' => [
            'Domestic' => ['percentage' => 2.9, 'fixed' => 0.30],
            'From Europe I, Northern Europe' => ['percentage' => 3.4, 'fixed' => 0.30],
            'From Canada, USA, Europe II, rest of the world' => ['percentage' => 4.9, 'fixed' => 0.30],
            'Charity' => ['percentage' => 1.4, 'fixed' => 0.20],
            'Micropayment' => ['percentage' => 5.0, 'fixed' => 0.05],
        ],
    ];

    /**
     * The view for the PayPal fee calculator page.
     * @return \Illuminate\View\View The view for the PayPal fee calculator page.
     * @method GET /free/paypal-calculator
     */
    public function payPalPage()
    {

        $this->seo()->setTitle('PayPal Fee Calculator for Sellers | Calculate Goods & Services & International Fees');
        $this->seo()->setCanonical(url('/free/paypal-fee-calculator-for-sellers-and-international-transactions'));
        SEOMeta::addKeyword([
            'PayPal fee calculator',
            'PayPal seller fees calculator',
            'Goods and services fee calculator',
            'PayPal international transaction calculator',
            'Calculate PayPal fees for sellers',
            'PayPal business fee estimator',
            'PayPal goods & services fee tool',
            'International PayPal fee calculator',
            'PayPal transaction cost calculator',
            'Ecommerce PayPal fee calculator',
            'Freelancer PayPal fees calculator',
            'PayPal cross-border fee estimator',
            'Online payment fee calculator',
            'PayPal merchant fees calculator'
        ]);
        $this->seo()->setDescription('Our free PayPal fee calculator helps sellers accurately estimate transaction costs for goods & services, international payments, and cross-border sales. Calculate PayPal seller fees, currency conversion charges, and business transaction costs to optimize your pricing strategy.');

        return view('paypalfeecalculator::paypal.index', [
            'feeStructures' => $this->feeStructures,
            'selectedCountry' => null,
            'selectedFeeType' => null,
            'amount' => null,
            'fee' => null,
            'totalAmount' => null,
            'youPay' => null,
            'percentage' => null,
            'fixed' => null,
        ]);
    }

    /**
     * fee structures added for the selected country.
     * @param \Illuminate\Http\Request $request The request object containing the country parameter.
     * @return \Illuminate\Http\JsonResponse JSON response containing the fee structures for the selected country.
     * @method POST /free/paypal-fee-structures
     */
    public function getFeeStructures(Request $request)
    {
        $country = $request->input('country');
        $data = $this->feeStructures[$country] ?? [];
        return response()->json(['data' => $data]);
    }

    /**
     * Calculated fee details and transaction amounts.
     * @param \Illuminate\Http\Request $request The request object containing the amount, country, and fee type parameters.
     * @return \Illuminate\Http\JsonResponse JSON response containing the calculated fee details and transaction amounts.
     * @method POST /free/paypal-submit
     */
    public function getSubmitData(Request $request)
    {
        $amount = $request->input('amount');
        $country = $request->input('country');
        $feeType = $request->input('fee_type');

        $selectedFeeStructure = $this->feeStructures[$country][$feeType] ?? null;

        if ($selectedFeeStructure) {
            $percentageFee = $selectedFeeStructure['percentage'] / 100;
            $fixedFee = $selectedFeeStructure['fixed'];

            $fee = ($amount * $percentageFee) + $fixedFee;
            $totalAmount = $amount - $fee;
        }

        return response()->json([
            'totalAmount' => $totalAmount,
            'selectedCountry' => $country,
            'selectedFeeType' => $feeType,
            'amount' => $amount,
            'fee' => $fee,
            'youPay' => $amount + $fee,
            'percentage' => $selectedFeeStructure['percentage'],
            'fixed' => $selectedFeeStructure['fixed'],
        ]);
    }
}
