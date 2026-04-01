<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        return view('login.index');
    }

public function authenticate(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Ambil data user yang baru saja login
        $user = Auth::user();

        // Cek Role secara otomatis untuk menentukan halaman dashboard
        if ($user->role == 'kepala_perpustakaan') {
            return redirect('/dashboard-kepala');
        } elseif ($user->role == 'petugas') {
            return redirect()->route('dashboard-petugas');
        } else {
            return redirect('/dashboard-anggota');
        }
    }

    return back()->with('error', 'Email atau password salah!');
}

public function logout(Request $request)
{
    Auth::logout();
 
    $request->session()->invalidate();
    $request->session()->regenerateToken();
 
    return redirect('/login');
}

} 
