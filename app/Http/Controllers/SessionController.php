<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function index()
    {
        return view('sesi/loginadmin/index');
    }

    public function loginadmin(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'NIP wajib diisi terlebih dahulu',
            'password.required' => 'Password wajib diisi terlebih dahulu',
        ]);

        $infologin = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::guard('loginadmin')->attempt($infologin)) {
            $request->session()->regenerate();

            return redirect()->intended('/dashboard/dashboardadmin');
        }

        return redirect('sesi/loginadmin')
            ->withErrors(['email' => 'Email/NIP atau password yang Anda masukkan salah.'])
            ->withInput();
    }

    public function registrasi()
    {
        // Contoh jika ingin membuat akun admin baru
        // Loginadmin::create([
        //     'email' => 'admin@example.com',
        //     'password' => Hash::make('password123'),
        // ]);
    }

    public function logoutadmin(Request $request)
    {
        Auth::guard('loginadmin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('sesi/loginadmin');
    }
}
