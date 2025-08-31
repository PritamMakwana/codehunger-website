<?php

namespace CodeHunger\Admin\Theme\Http\Controllers;

use Exception;
use Carbon\Carbon;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Providers\RouteServiceProvider;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
     */

    // use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Authenticate the admin user.
     *
     * @method POST /admin/login
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('admin.showLoginForm');
        }
    }

    /**
     * Validate email and send OTP.
     *
     * @method POST /admin/send-otp
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function sendOtp(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
            ]);
            $user = Admin::where('email', $request->email)->first();
            if (!$user) {
                return response("Admin user not found", 404);
            }
            $otp = rand(1000, 9999);
            $details = [
                'name' => $user->name,
                'otp' => $otp,
            ];
            Mail::send('email.loginOtpEmail', compact('details'), function ($message) use ($request) {
                $message->to($request->email, $request->name)->subject('Your OTP For Login');
            });
            $user->otp = $otp;
            $user->otp_expiration = Carbon::now()->toDateTimeString();
            $user->update();
            return response('Check Your E-Mail For OTP. You Will Receive OTP Within 50-60 Seconds', 200);
        } catch (Exception $e) {
            return response($e->getMessage(), 422);
        }
    }

    /**
     * Verify OTP and login user.
     *
     * @method POST /admin/verify-otp
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function verifyOtp(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'otp' => 'required|min:4|max:4',
            ]);
            $user = Admin::where('email', $request->email)->firstOrFail();
            if ($user->otp == $request->otp) {
                $start = Carbon::parse($user->otp_expiration);
                $end = Carbon::parse(Carbon::now()->toDateTimeString());
                $diff = $start->diffInMinutes($end);
                if ($diff <= 5) {
                    Auth::guard('admin')->loginUsingId($user->id);
                    $data = [
                        'redirection' => route('admin.dashboard')
                    ];
                    return response($data, 200);
                } else {
                    return response("OTP Expired, Please Generate New One", 422);
                }
            } else {
                return response("Invalid OTP, Please Try Again", 422);
            }
        } catch (Exception $e) {
            return response($e->getMessage(), 422);
        }
    }

    /**
     * Log the admin out of the application.
     *
     * @method GET /admin/logout
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect()->route('admin.login');
    }

    /**
     * Show the admin login form.
     *
     * @method GET /admin/
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('admin.login');
    }
}
