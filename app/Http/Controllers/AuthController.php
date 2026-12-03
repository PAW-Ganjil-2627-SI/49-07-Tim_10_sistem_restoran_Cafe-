<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Kolom "email" menerima email (admin@meja.test) maupun username lama
        // dari modul Buku Menu (admin / petugas), jadi tidak divalidasi sebagai format email.
        $credentials = $request->validate([
            'email'    => ['required', 'string'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email atau username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('beranda'));
        }

        return back()
            ->withErrors(['email' => 'Email/username atau password salah.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
