<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        return view('login');
    }

    // Memproses autentikasi karyawan
    
public function authenticate(Request $request)
{
    $request->validate([
        'login' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    // Memeriksa apakah input berupa email atau Employee ID
    $field = filter_var($request->login, FILTER_VALIDATE_EMAIL)
        ? 'email'
        : 'employee_id';

    $credentials = [
        $field => $request->login,
        'password' => $request->password,
    ];

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    return back()->withErrors([
        'login' => 'Employee ID, email, atau password salah.',
    ])->onlyInput('login');
}


    // Logout karyawan
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}