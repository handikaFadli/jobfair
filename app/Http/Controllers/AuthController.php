<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        // Jika sudah login & admin, langsung masuk dashboard
        if (Auth::check() && (Auth::user()->role ?? null) === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Sesuaikan view login-mu
        return view('login'); // atau: return view('auth.admin-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);


        $credentials = $request->only('email', 'password');

        // Attempt login
        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Kredensial tidak cocok.'])
                ->withInput();
        }

        if ((Auth::user()->role ?? null) !== 'admin') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput();
        }

        // Regenerate session ID untuk keamanan
        $request->session()->regenerate();

        // Redirect ke intended (jika ada), fallback dashboard admin
        return redirect()->intended(route('admin.dashboard'))->with('notification', [
            'type'    => 'success',
            'message' => 'Selamat datang di Dashboard Admin.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('notification', [
            'type'    => 'success',
            'message' => 'Anda telah logout.',
        ]);
    }
}
