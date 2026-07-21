<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin(): View|RedirectResponse
    {
        // Jika sudah login, redirect sesuai role
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        return view('auth.login');
    }

    /**
     * Proses login.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.');
            }

            $request->session()->regenerate();

            return $this->redirectByRole()
                ->with('success', 'Selamat datang, ' . $user->name . '!');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau kata sandi tidak cocok. Silakan coba lagi.');
    }

    /**
     * Proses logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    private function redirectByRole(): RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin() || $user->isPetugas()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->isRuangan()) {
            return redirect()->intended(route('ruangan.dashboard'));
        }

        if ($user->isPeserta()) {
            return redirect()->intended(route('peserta.dashboard'));
        }

        return redirect()->intended(route('home'));
    }
}
