<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Single-user login. Identifier is `username`; password is hashed in
 * the `password_hash` column (handled by User::getAuthPassword()).
 */
class LoginController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // Daily-rotating hero headline.
        $headlines = app_content('login.headlines', []);
        $headline  = $headlines ? $headlines[(int) date('z') % count($headlines)] : 'SyauqiPro';

        return view('auth.login', [
            'headline'     => $headline,
            'subtext'      => app_content_random('login.subtext'),
            'form_tagline' => app_content_random('login.form_tagline'),
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'username' => app_content('login.error.password', 'Username atau password salah. Coba lagi?'),
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
