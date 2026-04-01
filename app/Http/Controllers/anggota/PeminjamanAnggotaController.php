<?php

namespace App\Http\Controllers\anggota;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanAnggotaController extends Controller
{
    public function index()
    {
        $peminjamen = Peminjaman::where('user_id', auth()->id())->get();

        $peminjamen = Peminjaman::with('buku')
        ->where('user_id', auth()->id())
        ->get();

        return view('anggota.peminjaman.index', compact('peminjamen'));
    }

    public function create($id)
    {
        $buku = Buku::findOrFail($id);

        $tanggal_pinjam = now();
        $tanggal_kembali = now()->addDays(5);

        return view('anggota.peminjaman.konfirmasi', compact('buku','tanggal_pinjam','tanggal_kembali'));
    }

    public function store(Request $request)
    {
        $buku = Buku::findOrFail($request->buku_id);

        // kurangi stok
        if ($buku->stok > 0) {
            $buku->stok -= 1;
            $buku->save();
        } else {
        return back()->with('error', 'Stok buku habis!');
        }
        
        Peminjaman::create([
        'user_id' => auth()->id(),
        'buku_id' => $request->buku_id,
        'tanggal_pinjam' => $request->tanggal_pinjam,
        'tanggal_kembali' => $request->tanggal_kembali,
        'status' => 'pending'
        ]);

        return redirect()->route('anggota.peminjaman.index')
        ->with('success', 'Buku berhasil dipinjam');
    }
}
