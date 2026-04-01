<?php

namespace App\Http\Controllers;
use App\Models\Buku;
use App\Models\Peminjaman;
// use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function store($id)
    {
        $buku = Buku::findOrFail($id);

        // cek stok
        if ($buku->stok <= 0) {
            return redirect()->back()->with('error', 'Stok buku habis');
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'buku_id' => $id,
            'tanggal_pinjam' => now(),
            'status' => 'dipinjam'
        ]);

        // kurangi stok
        $buku->decrement('stok');

        return redirect()->back()->with('success', 'Buku berhasil dipinjam');
    }
}
