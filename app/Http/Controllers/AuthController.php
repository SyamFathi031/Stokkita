<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses masuk (Login)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah, coba cek lagi ya!',
        ]);
    }

    // Proses keluar (Logout)
    public function logout(Request $request)
    {
        Auth::logout();

        // Menghancurkan session agar tidak bisa diakses kembali tanpa login
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}