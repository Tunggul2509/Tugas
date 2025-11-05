<?php

// Hapus deklarasi namespace ganda. Gunakan hanya yang ini.
namespace App\Http\Controllers\Admin\auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// Gunakan Base Controller Laravel yang benar.
use App\Http\Controllers\Controller;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        // Pastikan file view ada di resources/views/admin/auth/login.blade.php
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        // Lakukan validasi input sebelum mencoba login
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        // Menggunakan array_merge untuk menambahkan kondisi 'is_admin'
        // Jika kolom 'is_admin' tidak ada di tabel user, ini akan gagal.
        if (Auth::attempt(array_merge($credentials, ['is_admin' => 1]), $request->filled('remember'))) {

            // Regenerasi ID sesi untuk mencegah Session Fixation
            $request->session()->regenerate();

            return redirect()->intended('/admin/dashboard');
        }

        // Jika login gagal, kembalikan ke halaman sebelumnya dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau Password Salah.',
        ])->onlyInput('email'); // Hanya simpan input email, jangan password
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // Hapus session dan regenerasi token untuk keamanan
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }
}
