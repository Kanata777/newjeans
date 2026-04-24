<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * AuthController
 * Mengelola autentikasi pengguna (login, register, logout)
 * Admin diarahkan ke /admin/dashboard
 * User biasa diarahkan ke /home
 */
class AuthController extends Controller
{
    /**
     * Menampilkan halaman login
     */
    public function loginPage()
    {
        return view('auth.login');
    }

    /**
     * Memproses login pengguna
     * Mengecek role is_admin untuk menentukan redirect
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt login dengan kredensial yang diberikan
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();

            // Cek role: admin atau user biasa
            if (auth()->user()->is_admin == 1) {
                return redirect('/admin/dashboard');
            }
            return redirect('/home');
        }

        // Login gagal, kembalikan error
        return back()->withErrors(['email' => 'Email atau password salah!']);
    }

    /**
     * Menampilkan halaman register
     */
    public function registerPage()
    {
        return view('auth.register');
    }

    /**
     * Memproses registrasi pengguna baru
     * Semua pengguna baru otomatis is_admin = 0 (user biasa)
     */
    public function register(Request $request)
    {
        // Validasi input registrasi
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        // Buat user baru dengan password ter-hash
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => 0, // Default sebagai user biasa
        ]);

        // Auto login setelah register
        Auth::attempt(['email' => $request->email, 'password' => $request->password]);
        return redirect('/home');
    }

    /**
     * Proses logout pengguna
     * Menghapus session dan token
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
