<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        $user = Auth::user();

        if ($user) {
            if ($user->role === 'ews_department') {
                return redirect('/ews/department/dashboard');
            }

            if ($user->role === 'department') {
                return redirect('/mmsay-department-dashboard');
            }

            if ($user->role === 'district_officer') {
                return redirect()->route('pp.officer.dashboard');
            }

            if ($user->role === 'citizen') {
                return redirect()->route('citizen.dashboard');
            }

            return redirect($user->dashboardRoute());
        }

        $captcha = random_int(1000, 9999);
        session(['captcha' => $captcha]);

        return view('mmsay.departmentLogin', compact('captcha'));
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
            'captcha' => ['required'],
        ]);

        if ((string) $credentials['captcha'] !== (string) session('captcha')) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', '❌ Invalid CAPTCHA');
        }

        $login = trim($credentials['email']);

        // Sirf department role ka user search hoga
        $user = User::query()
            ->where('role', 'department')
            ->where(function ($query) use ($login) {
                $query->where('email', $login)
                    ->orWhere('mobile', $login);
            })
            ->first();

        // Other roles, invalid username aur invalid password:
        // sabko same error message milega.
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', '❌ Invalid username or password');
        }

        Auth::login($user);

        $request->session()->regenerate();
        $request->session()->forget(['captcha', 'url.intended']);

        if ($user->role === 'department') {
            return redirect('/mmsay-department-dashboard')
                ->with('success', 'Login Successful');
        }

        if ($user->role === 'district_officer') {
            return redirect()->route('pp.officer.dashboard')
                ->with('success', 'Login Successful');
        }

        if ($user->role === 'citizen') {
            return redirect()->route('citizen.dashboard')
                ->with('success', 'Login Successful');
        }

        if ($user->role === 'ews_department') {
            return redirect('/ews/department/dashboard')
                ->with('success', 'Login Successful');
        }

        try {
            return redirect($user->dashboardRoute())
                ->with('success', 'Login Successful');
        } catch (\Throwable $e) {
            return redirect('/mmsay-department-dashboard')
                ->with('success', 'Login Successful');
        }
    }


    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('logout_toast', [
                'portal' => 'MMSAY • Department Portal',
                'title' => 'Logged Out Successfully',
                'message' => 'You have been securely signed out of your session.',
            ]);
    }
}