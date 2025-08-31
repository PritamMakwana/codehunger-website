<?php

namespace CodeHunger\Frontend\FreeTools\AITools\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Artesaos\SEOTools\Facades\SEOMeta;
use Illuminate\Support\Facades\Session;
use App\Mail\AiWebsiteAppCostEstimatorMailOtp;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;
use CodeHunger\Frontend\FreeTools\AITools\Jobs\SendAnalysisEmails;

class WebsiteDesignCostCalculatorController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Website Design Cost Calculator tool page.
     *
     * @method GET /free/website-design-cost-calculator
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Get Instant Project Estimates with Our Website Design Cost Calculator');
        $this->seo()->setCanonical(url('/free/website-design-cost-calculator'));
        SEOMeta::addKeyword([
            'website design cost calculator',
            'app design cost estimator',
            'digital product cost estimation',
            'budget planning tool',
            'tech stack estimation',
        ]);
        $this->seo()->setDescription('Estimate website or app development costs instantly. Use our free cost calculator to plan your digital product’s budget, timeline, and tech stack.');
        $key = env('GEMINI_API_KEY');
        return view('ai-tools::website-design-cost-calculator.index', compact('key'));
    }

    /**
     * Save the analysis and send OTP to user's email.
     *
     * @method POST /free/save-analysis-website
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveAnalysisWebsite(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'idea' => 'required',
                'analysis' => 'required'
            ]);

            Session::forget(['otp', 'email', 'idea', 'analysis', 'otp_expires']);

            $otp = rand(100000, 999999);
            $otpExpires = now()->addMinutes(10);

            Session::put([
                'otp' => $otp,
                'email' => $request->email,
                'idea' => $request->idea,
                'analysis' => $request->analysis,
                'otp_expires' => $otpExpires
            ]);

            $title = 'Your OTP for Website Design Cost Calculator';
            Mail::to($request->email)->send(new AiWebsiteAppCostEstimatorMailOtp($otp, $title));

            return response()->json([
                'success' => true,
                'message' => 'OTP sent to email',
                'expires_at' => $otpExpires->toDateTimeString()
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify the OTP and send analysis to user's email.
     *
     * @method POST /free/verify-otp-website
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyOtpWebsite(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'otp' => 'required|numeric'
            ]);

            $sessionEmail = Session::get('email');
            $sessionOtp = Session::get('otp');
            $otpExpires = Session::get('otp_expires');

            if ($request->email !== $sessionEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email does not match'
                ], 400);
            }

            if (!$sessionOtp || !$otpExpires || now()->gt($otpExpires)) {
                return response()->json([
                    'success' => false,
                    'message' => 'OTP has expired. Please request a new one.'
                ], 400);
            }

            if ($request->otp != $sessionOtp) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid OTP'
                ], 400);
            }

            $title = 'Website Design Cost Calculator';
            SendAnalysisEmails::dispatch(
                $request->email,
                Session::get('idea'),
                Session::get('analysis'),
                $title
            );

            return response()->json([
                'success' => true,
                'message' => 'OTP verified successfully. Analysis sent to your email.'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify OTP',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
