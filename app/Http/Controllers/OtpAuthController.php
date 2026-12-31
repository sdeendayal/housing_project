<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendOtpRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Models\User;
use App\Services\OtpVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class OtpAuthController extends Controller
{
    public function __construct(
        private OtpVerificationService $otpService
    ) {}

    public function showLogin(string $context): View|RedirectResponse
    {
        $config = config("otp-login.contexts.{$context}");

        if (! $config) {
            abort(404);
        }

        if (Auth::check()) {
            return redirect(Auth::user()->dashboardRoute());
        }

        $captcha = rand(1000, 9999);
        session(['captcha' => $captcha]);

        return view($config['login_view'], compact('captcha', 'context', 'config'));
    }

    public function sendOtp(SendOtpRequest $request, string $context): RedirectResponse|JsonResponse
    {
        
        $config = config("otp-login.contexts.{$context}");

        if (! $config) {
            abort(404);
        }

        if ($request->captcha != session('captcha')) {
            return $this->otpErrorResponse($request, 'Invalid captcha. Please try again.', 'error', 'captcha');
        }

        $mobile = $request->mobile;
        $user = User::where('mobile', $mobile)->first();

       

        if (! $user) {
            return $this->otpErrorResponse($request, $config['not_registered_message']);
        }

        if (! $user->roleType || ! $user->roleType->role_id) {
            return $this->otpErrorResponse($request, 'Your account does not have a configured role mapping.');
        }
       

        if (isset($config['scheme']) && $user->scheme !== $config['scheme']) {
            return $this->otpErrorResponse($request, $config['not_registered_message']);
        }

        if ($user->isAccountDisabled()) {
            return $this->otpErrorResponse($request, 'Your account is inactive. Please contact administrator.', 'warning');
        }

         

        $userRole = $user->roleSlug();
        if ($context === 'citizen') {
            if ($userRole !== 'citizen') {
                return $this->otpErrorResponse($request, 'Mobile number is not registered as a citizen account.');
            }
        } elseif ($context === 'mmgav_villager') {
            if ($userRole !== 'villager') {
                return $this->otpErrorResponse($request, 'Mobile number is not registered as an MMGAV villager account.');
            }
        } elseif ($context === 'ews_citizen') {
            if ($userRole !== 'ews_user') {
                return $this->otpErrorResponse($request, 'Mobile number is not registered as an EWS citizen account.');
            }
        } elseif ($context === 'ews_developer') {
            if (!in_array($userRole, ['ews_developer'], true)) {
                return $this->otpErrorResponse($request, 'Mobile number is not registered as an EWS Developer account.');
            }
        } elseif ($context === 'ews_stp') {
            if (!in_array($userRole, ['ews_stp', 'stp'], true)) {
                return $this->otpErrorResponse($request, 'Mobile number is not registered as an EWS STP account.');
            }
        } elseif ($context === 'department') {
            if (in_array($userRole, ['citizen', 'villager', 'mmgav_bdeo'], true)) {
                return $this->otpErrorResponse($request, 'Mobile number is not registered as a department officer account.');
            }
        }

        

        if ($context === 'mmgav_villager') {
            $owner = DB::table('ownermaster')->where('MobileNo', $mobile)->first();
            if (! $owner) {
                return $this->otpErrorResponse($request, 'You have not been allotted a flat yet.');
            }

            $flatExists = DB::table('flatmaster')->where('FlatId', $owner->FlatId)->exists();
            if (! $flatExists) {
                return $this->otpErrorResponse($request, 'You have not been allotted a flat yet.');
            }
        }

        $purpose = $config['otp_purpose'];

        try {
            $result = $this->otpService->send(
                $mobile,
                $purpose,
                $user->id,
                $config['log_label']
            );
        } catch (\Exception $e) {
            Log::error("{$config['log_label']} OTP generation failed", ['mobile' => $mobile, 'error' => $e->getMessage()]);

            return $this->otpErrorResponse($request, 'Unable to send OTP. Please try again.');
        }

        if (! $result['success']) {
            $isCooldown = isset($result['resend_after']);

            return $this->otpErrorResponse(
                $request,
                $result['message'],
                $isCooldown ? 'warning' : 'error',
                null,
                $isCooldown ? 429 : 422
            );
        }

        session([
            config('otp-login.session_context_key') => $context,
            config('otp-login.session_mobile_key') => $mobile,
        ]);

        if ($request->expectsJson()) {
            session()->flash('success', 'OTP sent successfully to your mobile number.');

            return response()->json([
                'success' => true,
                'message' => 'OTP sent successfully to your mobile number.',
                'redirect' => route($config['verify_page_route']),
            ]);
        }

        return redirect()->route($config['verify_page_route'])
            ->with('success', 'OTP sent successfully to your mobile number.');
    }

    private function otpErrorResponse(
        Request $request,
        string $message,
        string $type = 'error',
        ?string $field = null,
        int $status = 422
    ): RedirectResponse|JsonResponse {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'type' => $type,
                'field' => $field,
                'message' => $message,
            ], $status);
        }

        return back()->withInput()->with($type, $message);
    }

    public function showVerifyOtp(string $context): View|RedirectResponse
    {
        $config = config("otp-login.contexts.{$context}");

        if (! $config) {
            abort(404);
        }

        $sessionContext = session(config('otp-login.session_context_key'));
        $mobile = session(config('otp-login.session_mobile_key'));

        if (! $mobile || $sessionContext !== $context) {
            return redirect()->route($config['login_route'])
                ->with('error', 'Please enter your mobile number first.');
        }

        return view($config['verify_view'], [
            'mobile' => $mobile,
            'usesFixedOtp' => false,
        ]);
    }

    public function verifyOtp(VerifyOtpRequest $request, string $context): RedirectResponse
    {
        $config = config("otp-login.contexts.{$context}");

        if (! $config) {
            abort(404);
        }

        $sessionContext = session(config('otp-login.session_context_key'));
        $mobile = session(config('otp-login.session_mobile_key'));

        if (! $mobile || $sessionContext !== $context) {
            return redirect()->route($config['login_route'])
                ->with('error', 'Session expired. Please start again.');
        }

        $user = User::where('mobile', $mobile)->first();

        if (! $user) {
            return redirect()->route($config['login_route'])->with('error', $config['not_registered_message']);
        }

        if (! $user->roleType || ! $user->roleType->role_id) {
            return redirect()->route($config['login_route'])->with('error', 'Your account does not have a configured role mapping.');
        }

        if (isset($config['scheme']) && $user->scheme !== $config['scheme']) {
            return redirect()->route($config['login_route'])->with('error', $config['not_registered_message']);
        }

        if ($user->isAccountDisabled()) {
            return redirect()->route($config['login_route'])->with('error', 'Your account is inactive. Please contact administrator.');
        }

        $userRole = $user->roleSlug();
        if ($context === 'citizen') {
            if ($userRole !== 'citizen') {
                return redirect()->route($config['login_route'])->with('error', 'Mobile number is not registered as a citizen account.');
            }
        } elseif ($context === 'mmgav_villager') {
            if ($userRole !== 'villager') {
                return redirect()->route($config['login_route'])->with('error', 'Mobile number is not registered as an MMGAV villager account.');
            }
        } elseif ($context === 'ews_citizen') {
            if ($userRole !== 'ews_user') {
                return redirect()->route($config['login_route'])->with('error', 'Mobile number is not registered as an EWS citizen account.');
            }
        } elseif ($context === 'ews_developer') {
            if (!in_array($userRole, ['ews_developer'], true)) {
                return redirect()->route($config['login_route'])->with('error', 'Mobile number is not registered as an EWS Developer account.');
            }
        } elseif ($context === 'ews_stp') {
            if (!in_array($userRole, ['ews_stp', 'stp'], true)) {
                return redirect()->route($config['login_route'])->with('error', 'Mobile number is not registered as an EWS STP account.');
            }
        } elseif ($context === 'department') {
            if (in_array($userRole, ['citizen', 'villager', 'mmgav_bdeo'], true)) {
                return redirect()->route($config['login_route'])->with('error', 'Mobile number is not registered as a department officer account.');
            }
        }

        if ($context === 'mmgav_villager') {
            $owner = DB::table('ownermaster')->where('MobileNo', $mobile)->first();
            if (! $owner) {
                return redirect()->route($config['login_route'])->with('error', 'You have not been allotted a flat yet.');
            }

            $flatExists = DB::table('flatmaster')->where('FlatId', $owner->FlatId)->exists();
            if (! $flatExists) {
                return redirect()->route($config['login_route'])->with('error', 'You have not been allotted a flat yet.');
            }
        }

        $purpose = $config['otp_purpose'];
        $result = $this->otpService->verify($mobile, $purpose, $request->otp);

        if (! $result['success']) {
            Log::warning("{$config['log_label']} OTP verification failed", [
                'mobile' => $mobile,
                'purpose' => $purpose,
            ]);

            return back()->with('error', $result['message']);
        }

        try {
            DB::transaction(function () use ($mobile, $user, $request, $config, $purpose) {
                Auth::login($user);
                $request->session()->regenerate();

                session()->forget([
                    config('otp-login.session_context_key'),
                    config('otp-login.session_mobile_key'),
                ]);
            });

            Log::info("{$config['log_label']} logged in via OTP", [
                'user_id' => $user->id,
                'mobile' => $mobile,
                'purpose' => $purpose,
            ]);
        } catch (\Exception $e) {
            Log::error("{$config['log_label']} login failed", ['mobile' => $mobile, 'error' => $e->getMessage()]);

            return back()->with('error', 'Login failed. Please try again.');
        }

        session()->forget('url.intended');

        if ($context === 'mmgav_villager' && $user->roleSlug() === 'villager') {
            return redirect()->route('mmgav.villager.dashboard')
                ->with('success', 'Login successful! Welcome back.');
        }

        if ($context === 'citizen' && $user->roleSlug() === 'citizen') {
            return redirect()->route('citizen.dashboard')
                ->with('success', 'Login successful! Welcome back.');
        }

        if ($context === 'department' && $user->roleSlug() === 'district_officer') {
            return redirect()->route('pp.officer.dashboard')
                ->with('success', 'Login successful! Welcome back.');
        }

        if ($context === 'ews_stp' || ($user && in_array($user->role, ['ews_stp', 'stp']))) {
            return redirect()->route('ews.stp.dashboard')->with('success', 'Login successful! Welcome to STP Portal.');
        }

        return redirect($user->dashboardRoute())
            ->with('success', 'Login successful! Welcome back.');
    }

    public function resendOtp(Request $request, string $context): RedirectResponse
    {
        $config = config("otp-login.contexts.{$context}");

        if (! $config) {
            abort(404);
        }

        $sessionContext = session(config('otp-login.session_context_key'));
        $mobile = session(config('otp-login.session_mobile_key'));

        if (! $mobile || $sessionContext !== $context) {
            return redirect()->route($config['login_route'])
                ->with('error', 'Session expired. Please start again.');
        }

        $user = User::where('mobile', $mobile)->first();

        if (! $user) {
            return redirect()->route($config['login_route'])->with('error', $config['not_registered_message']);
        }

        if (isset($config['scheme']) && $user->scheme !== $config['scheme']) {
            return redirect()->route($config['login_route'])->with('error', $config['not_registered_message']);
        }

        if ($user->isAccountDisabled()) {
            return redirect()->route($config['login_route'])->with('error', 'Your account is inactive. Please contact administrator.');
        }

        $userRole = $user->roleSlug();
        if ($context === 'citizen') {
            if ($userRole !== 'citizen') {
                return redirect()->route($config['login_route'])->with('error', 'Mobile number is not registered as a citizen account.');
            }
        } elseif ($context === 'mmgav_villager') {
            if ($userRole !== 'villager') {
                return redirect()->route($config['login_route'])->with('error', 'Mobile number is not registered as an MMGAV villager account.');
            }
        } elseif ($context === 'ews_citizen') {
            if ($userRole !== 'ews_user') {
                return redirect()->route($config['login_route'])->with('error', 'Mobile number is not registered as an EWS citizen account.');
            }
        } elseif ($context === 'ews_developer') {
            if (!in_array($userRole, ['ews_developer', 'developer'], true)) {
                return redirect()->route($config['login_route'])->with('error', $config['not_registered_message']);
            }
        } elseif ($context === 'ews_stp') {
            if (!in_array($userRole, ['ews_stp', 'stp'], true)) {
                return redirect()->route($config['login_route'])->with('error', $config['not_registered_message']);
            }
        } elseif ($context === 'department') {
            if (in_array($userRole, ['citizen', 'villager', 'mmgav_bdeo'], true)) {
                return redirect()->route($config['login_route'])->with('error', 'Mobile number is not registered as a department officer account.');
            }
        }

        if ($context === 'mmgav_villager') {
            $owner = DB::table('ownermaster')->where('MobileNo', $mobile)->first();
            if (! $owner) {
                return redirect()->route($config['login_route'])->with('error', 'You have not been allotted a flat yet.');
            }

            $flatExists = DB::table('flatmaster')->where('FlatId', $owner->FlatId)->exists();
            if (! $flatExists) {
                return redirect()->route($config['login_route'])->with('error', 'You have not been allotted a flat yet.');
            }
        }

        $purpose = $config['otp_purpose'];

        try {
            $result = $this->otpService->resend(
                $mobile,
                $purpose,
                $user->id,
                $config['log_label']
            );
        } catch (\Exception $e) {
            return back()->with('error', 'Unable to resend OTP. Please try again.');
        }

        if (! $result['success']) {
            return back()->with('warning', $result['message']);
        }

        return back()->with('success', 'A new OTP has been sent to your mobile number.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $loginRoute = 'citizen.login';
        $portalLabel = 'MMSAY • Citizen Portal';

        if (Auth::check()) {
            $userRole = Auth::user()->roleSlug();
            if ($userRole === 'villager') {
                $loginRoute = 'mmgav.villager.login';
                $portalLabel = 'MMGAY • Villager Portal';
            } elseif ($userRole === 'ews_user') {
                $loginRoute = 'ews.citizen.login';
                $portalLabel = 'EWS • Citizen Portal';
            } elseif ($userRole === 'ews_developer') {
                $loginRoute = 'ews.developer.login';
                $portalLabel = 'EWS • Developer Portal';
            } elseif (in_array($userRole, ['ews_stp', 'stp'], true)) {
                $loginRoute = 'ews.stp.login';
                $portalLabel = 'EWS • STP Portal';
            } elseif ($userRole === 'mmgay-dtp') {
                $loginRoute = 'pp.dtp.login';
                $portalLabel = 'DTP • Officer Portal';
            } elseif (!in_array($userRole, ['citizen', 'villager', 'mmgav_bdeo'], true)) {
                $loginRoute = 'pp.department.login';
                $portalLabel = 'Site Engineer • Officer Portal';
            }
        }

        $referrer = $request->headers->get('referer');
        $redirectToHome = false;
        if ($referrer) {
            $parsedReferrer = parse_url($referrer, PHP_URL_PATH);
            if (in_array(rtrim($parsedReferrer, '/'), ['', '/hfa'], true)) {
                $redirectToHome = true;
            }
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $logoutToast = [
            'portal' => $portalLabel,
            'title' => 'Logged Out Successfully',
            'message' => 'You have been securely signed out of your session.',
        ];

        if ($request->has('redirect_to')) {
            return redirect($request->input('redirect_to'))->with('logout_toast', $logoutToast);
        }

        if ($redirectToHome) {
            return redirect()->route('home')->with('logout_toast', $logoutToast);
        }

        return redirect()->route($loginRoute)->with('logout_toast', $logoutToast);
    }

    public function showDtpLogin()
    {
        $user = Auth::user();
        if ($user) {
            return redirect($user->dashboardRoute());
        }

        $captcha = random_int(1000, 9999);
        session(['captcha' => $captcha]);

        return view('physical-possession.dtp_login', compact('captcha'));
    }

    public function dtpLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'string'],
            'password' => ['required', 'string'],
            'captcha'  => ['required'],
        ]);

        if ((string) $credentials['captcha'] !== (string) session('captcha')) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', '❌ Invalid CAPTCHA');
        }

        $login = trim($credentials['email']);

        $user = User::where('email', $login)->first();

        if (!$user) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', '❌ User does not exist');
        }

        if ($user->role !== 'mmgay-dtp') {
            return back()
                ->withInput($request->only('email'))
                ->with('error', '❌ Unauthorized role');
        }

        if (!\Illuminate\Support\Facades\Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', '❌ Invalid password');
        }

        Auth::login($user);

        $request->session()->regenerate();
        $request->session()->forget('captcha');

        return redirect($user->dashboardRoute())
            ->with('success', 'Login successful! Welcome back DTP.');
    }
}
