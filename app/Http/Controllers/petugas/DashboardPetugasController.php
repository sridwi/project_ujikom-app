<?php

namespace App\Http\Controllers\petugas;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
// use Illuminate\Http\Request;

class DashboardPetugasController extends Controller
{
    public function index()
    {
        
        $totalBuku = Buku::count();

        $dipinjam = Peminjaman::where('status', 'dipinjam')->count();

        $terlambat = Peminjaman::where('status', 'dipinjam')->whereDate('tanggal_kembali', '<', now())->count();

        $anggota = User::where('role', 'anggota')->count();

        $peminjamen = Peminjaman::with(['user', 'buku'])->oldest()->take(5)->get();

    

        return view('petugas.dashboard', compact('totalBuku','dipinjam','terlambat', 'anggota','peminjamen'));

    }
}
