<?php

namespace App\Http\Controllers\petugas;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DataAnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::whereHas('user', function($query) {
        $query->where('role', 'anggota');
        })->with('user')->get();
        return view('petugas.anggota.index', compact('anggota'));
    }

    public function create()
    {
    return view('petugas.anggota.create');
    }

    public function store(Request $request)
    { 
        $request->validate([
        'name'     => 'required|string|max:255', // Pastikan 'nama' sesuai dengan atribut name di HTML
        'username' => 'required|unique:users,username',
        'email'    => 'required|email|unique:users,email',
        'kelas'    => 'required',
        'jurusan'  => 'required',
        'telp'     => 'required',
        ]);

    
        $user = User::create([
        'name' => $request->name,
        'username' => $request->username,
        'email' => $request->email,
        'password' => Hash::make('123456'), // default password
        'role' => 'anggota'
        ]);

        Anggota::create([
        'user_id' => $user->id,
        'kelas' => $request->kelas,
        'jurusan' => $request->jurusan,
        'telp' => $request->telp
        ]);

        return redirect()->route('petugas.anggota.index')->with('success', 'Anggota berhasil ditambahkan');
    }
}
