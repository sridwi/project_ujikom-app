<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function registrasi()
    {
        return view('registrasi.index');
    }

    public function authenticate(Request $request) 
    {
        $request->validate([
        'name' => 'required',
        'username' => 'required|unique:users,username',
        'email' => 'required|email|unique:users,email',
        'password' => 'required',
    ]);

      User::create([
        'name' => $request->name,
        'username' => $request->username,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'anggota'  
        ]);

        return redirect('/login')->with('success', 'Berhasil daftar,Silahkan login');
    }


    
        

}
    
    


