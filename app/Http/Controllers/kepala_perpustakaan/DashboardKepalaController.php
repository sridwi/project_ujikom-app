<?php

namespace App\Http\Controllers\kepala_perpustakaan;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
// use Illuminate\Http\Request;

class DashboardKepalaController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();

        $dipinjam = Peminjaman::where('status', 'dipinjam')->count();

        $terlambat = Peminjaman::where('status', 'dipinjam')->whereDate('tanggal_kembali', '<', now())->count();

        $anggota = User::where('role', 'anggota')->count();

        $petugas = User::where('role','petugas')->count();

        $peminjamen = Peminjaman::with(['user', 'buku'])->oldest()->take(5)->get();

        return view('kepala.dashboard', compact(
            'totalBuku',
            'dipinjam',
            'terlambat',
            'anggota',
            'petugas',
            'peminjamen'
        ));
        
    }
}
