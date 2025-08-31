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

class AndroidAppCostEstimatorController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Android App Cost Estimator tool page.
     *
     * @method GET /free/android-app-cost-estimator
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Estimate Your Android App Development Cost in Minutes');
        $this->seo()->setCanonical(url('/free/android-app-cost-estimator'));
        SEOMeta::addKeyword([
            'android app cost estimator',
            'mobile app budget calculator',
            'app development cost analysis',
            'android app project estimation',
            'app design cost planning',
        ]);
        $this->seo()->setDescription('Estimate the cost to build your Android app in minutes. Use our free Android App Cost Estimator to get real-time budget insights based on your features and tech stack.');
        $key = env('GEMINI_API_KEY');
        return view('ai-tools::android-app-cost-estimator.index', compact('key'));
    }

    /**
     * Save the analysis and send OTP to user's email.
     *
     * @method POST /free/save-analysis-app
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveAnalysisApp(Request $request)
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

            $title = 'Your OTP for Android App Cost Estimator';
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
     * @method POST /free/verify-otp-app
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyOtpApp(Request $request)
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

            $title = 'Android App Cost Estimator';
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
