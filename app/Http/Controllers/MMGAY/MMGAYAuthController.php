<?php

namespace App\Http\Controllers\MMGAY;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\IndianMobileNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MMGAYAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->scheme === 'MMGAY' && $user->roleSlug() === 'villager') {
                return redirect()->route('mmgav.villager.dashboard');
            }

            if ($user->scheme === 'MMGAY' && $user->roleSlug() === 'mmgav_bdeo') {
                return redirect()->route('mmgay.bdo.dashboard');
            }

            if ($user->scheme === 'MMGAY') {
                return redirect($user->dashboardRoute());
            }

            return redirect($user->dashboardRoute());
        }

        $captcha = rand(1000, 9999);
        session(['captcha' => $captcha]);

        return view('mmgay.authLogin', compact('captcha'));
    }

    public function refreshCaptcha()
    {
        $captcha = rand(1000, 9999);

        session(['captcha' => $captcha]);

        return response()->json([
            'captcha' => $captcha,
        ]);
    }


    public function login(Request $request): RedirectResponse
    {
        $login = trim((string) $request->input('email', ''));

        if ($redirect = $this->redirectVillagerToOtpPortal($login)) {
            return $redirect;
        }

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'captcha' => 'required',
        ]);

        if ($request->captcha != session('captcha')) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Invalid captcha.');
        }

        // Is login page par sirf super_admin aur district_ceo allowed hain.
        $user = User::query()
            ->where('email', $login)
            ->where('scheme', 'MMGAY')
            ->whereIn('role', ['super_admin', 'district_ceo'])
            ->where('Is_Active', '1')
            ->where('Is_Deleted', '0')
            ->first();

        if (
            !$user || !\Illuminate\Support\Facades\Hash::check(
                $request->password,
                $user->password
            )
        ) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Invalid login credentials.');
        }

        Auth::login($user);

        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        $user = Auth::user();

        if ($user->roleSlug() === 'villager') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('mmgav.villager.login')
                ->with('info', 'Villager accounts must use Mobile OTP login.');
        }

        $roleSlug = $user->roleSlug();

        // BDPO Dashboard
        if ($roleSlug === 'mmgav_bdeo') {
            return redirect()
                ->route('mmgay.bdo.dashboard')
                ->with('success', 'Welcome ' . $user->name);
        }

        // District CEO
        if ($roleSlug === 'district_ceo') {
            return redirect()
                ->route('district.dashboard')
                ->with('success', 'Welcome ' . $user->name);
        }

        // Super Admin
        if ($roleSlug === 'super_admin') {
            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Welcome ' . $user->name);
        }

        // Fallback
        return redirect($user->dashboardRoute())
            ->with('success', 'Welcome ' . $user->name);
    }


    public function logout(Request $request): RedirectResponse
    {
        $portalLabel = 'MMGAY • Officer Portal';
        if (Auth::check()) {
            $role = Auth::user()->roleSlug();
            if ($role === 'district_ceo') {
                $portalLabel = 'MMGAY • CEO Portal';
            } elseif ($role === 'dc') {
                $portalLabel = 'MMGAY • DC Portal';
            } elseif ($role === 'super_admin') {
                $portalLabel = 'MMGAY • Super Admin';
            }
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('mmgay.login')
            ->with('logout_toast', [
                'portal' => $portalLabel,
                'title' => 'Logged Out Successfully',
                'message' => 'You have been securely signed out of your session.',
            ]);
    }

    private function redirectVillagerToOtpPortal(string $login): ?RedirectResponse
    {
        $mobile = IndianMobileNumber::normalize($login);

        if ($mobile) {
            return redirect()
                ->route('mmgav.villager.login')
                ->with('info', 'Villagers must log in with their registered mobile number and OTP.');
        }

        $villager = User::query()
            ->where('scheme', 'MMGAY')
            ->where('email', $login)
            ->first();

        if ($villager && $villager->roleSlug() === 'villager') {
            return redirect()
                ->route('mmgav.villager.login')
                ->with('info', 'Villager accounts use Mobile OTP login, not email/password.');
        }

        return null;
    }
}
