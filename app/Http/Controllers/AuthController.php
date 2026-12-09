<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau password yang kamu masukkan salah.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        if (Auth::user()->status !== 'active') {
            $this->invalidateSession($request);

            return back()->withErrors([
                'email' => 'Akun kamu sedang tidak aktif.',
            ])->onlyInput('email');
        }

        return Auth::user()->role->name === 'Admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('student.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->invalidateSession($request);

        return redirect()->route('login');
    }

    private function invalidateSession(Request $request): void
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
