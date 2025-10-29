<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesiController extends Controller
{
    function index()
    {
        return view('login');
    }

    function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi'
        ]);

        $infoLogin = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($infoLogin)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $redirectMap = [
                'user' => '/admin/user',
                'staff' => '/admin/staff',
                'admin' => '/admin/admin'
            ];

            $redirectUrl = $redirectMap[$user->role] ?? '/admin';
            $welcomeMessage = "Login berhasil! Selamat datang " . ucfirst($user->role);

            return redirect($redirectUrl)->with('success', $welcomeMessage);
        } else {
            return redirect('/')
                ->with('auth_error', 'Email atau password salah')
                ->withInput();
        }
    }

    function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berhasil logout');
    }
}
