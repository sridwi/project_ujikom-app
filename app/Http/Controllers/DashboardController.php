<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;

        if ($role == 'petugas'){
            return view('petugas.dashboard');
        }elseif($role == 'kepala_perpustakaan'){
            return view('kepala.dashboard');
        }

        return view('anggota.dashboard');
    }
}
