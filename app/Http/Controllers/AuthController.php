<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginPage()
    {
        return view('login');
    }

    public function loginAction(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter'
        ]);

        $credentials = $request->only('email', 'password');

        // Cek apakah user dengan email tersebut ada
        $admin = User::where('email', $request->email)->first();

        if (!$admin) {
            return redirect()->route('login')->with('error', 'Account tidak ditemukan');
        }

        // Attempt login
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $request->session()->regenerate();

            return redirect()->route('films.index')->with('success', 'Login berhasil! Selamat datang ' . $user->name);
        }

        return redirect()->route('login')->with('error', 'Email atau password yang Anda masukkan salah');
    }

    public function logoutAction(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout berhasil! Sampai jumpa lagi');
    }
}