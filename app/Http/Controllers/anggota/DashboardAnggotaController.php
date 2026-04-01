<?php

namespace App\Http\Controllers\anggota;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
// use Illuminate\Http\Request;

class DashboardAnggotaController extends Controller
{
 public function index()
 {

    $totalBuku = Buku::count();


    $dipinjam = Peminjaman::where('user_id', auth()->id())
        ->where('status', 'dipinjam')
        ->count();

    // buku terlambat
    $terlambat = Peminjaman::where('user_id', auth()->id())
        ->where('status', 'dipinjam')
        ->whereDate('tanggal_kembali', '<', now())
        ->count();

    // rekomendasi buku (ambil beberapa)
    $buku = Buku::latest()->take(4)->get();



    return view('anggota.dashboard', compact(
      'totalBuku',
        'dipinjam',
        'terlambat',
        'buku'
    ));
 }
}
