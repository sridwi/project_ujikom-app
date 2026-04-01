<?php

namespace App\Http\Controllers\petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
// use Illuminate\Http\Request;

class PeminjamanPetugasController extends Controller
{
    public function index()
    {
        $peminjamen = Peminjaman::with(['user', 'buku'])->get();

        return view('petugas.peminjaman.index', compact('peminjamen'));
    }

    public function konfirmasi($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $buku = $peminjaman->buku;

        if ($buku->stok > 0) {
        $buku->stok -= 1;
        $buku->save();

        $peminjaman->status = 'dipinjam';
        $peminjaman->save();
        } else {
        return back()->with('error', 'Stok habis!');
    }

    return redirect()->back()->with('success', 'Peminjaman dikonfirmasi');
    }


}
