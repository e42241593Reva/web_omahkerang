<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    // Proses Login
    public function login(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // 2. Coba Login
        // Kita cek username & password, DAN pastikan role-nya 'admin'
        if (Auth::attempt(['username' => $request->username, 'password' => $request->password, 'role' => 'admin'])) {
            
            // Jika Sukses
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }

        // 3. Jika Gagal
        return back()->withErrors([
            'username' => 'Login gagal! Username atau password salah, atau Anda bukan Admin.',
        ]);
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }
}