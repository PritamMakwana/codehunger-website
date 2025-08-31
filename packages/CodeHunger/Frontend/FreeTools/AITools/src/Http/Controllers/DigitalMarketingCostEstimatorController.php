<?php

namespace CodeHunger\Frontend\FreeTools\AITools\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Artesaos\SEOTools\Facades\SEOMeta;
use Illuminate\Support\Facades\Session;
use App\Mail\AiWebsiteAppCostEstimatorMail;
use App\Mail\AiWebsiteAppCostEstimatorMailOtp;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class DigitalMarketingCostEstimatorController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Digital Marketing Cost Estimator tool page.
     *
     * @method GET /free/digital-marketing-cost-estimator
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Digital Marketing Cost Estimator - Free Tool');
        $this->seo()->setCanonical(url('/free/digital-marketing-cost-estimator'));
        SEOMeta::addKeyword([
            'digital marketing cost estimator',
            'marketing budget calculator',
            'online marketing cost analysis',
            'digital campaign cost planning',
            'marketing strategy cost estimation',
        ]);
        $this->seo()->setDescription('Get real-time digital marketing budget estimates. Use our free Digital Marketing Cost Estimator to calculate costs across SEO, PPC, social media, email, and more.');
        $key = env('GEMINI_API_KEY');
        return view('ai-tools::digital-marketing-cost-estimator.index', compact('key'));
    }

    /**
     * Save the analysis and send OTP to user's email.
     *
     * @method POST /free/save-analysis-marketing
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveAnalysisMarketing(Request $request)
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

            $title = 'Your OTP for Digital Marketing Cost Estimator';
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
     * @method POST /free/verify-otp-marketing
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyOtpMarketing(Request $request)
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

            $title = 'Digital Marketing Cost Estimator';
            Mail::to($request->email)->send(new AiWebsiteAppCostEstimatorMail(
                Session::get('idea'),
                Session::get('analysis'),
                $title
            ));

            Session::forget(['otp', 'email', 'idea', 'analysis', 'otp_expires']);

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
