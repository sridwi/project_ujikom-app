<?php

namespace App\Http\Controllers\petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianPetugasController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with('buku', 'user')
        ->where('status', 'dipinjam');

        if ($request->has('search') && $request->search != '') {
        $query->whereHas('user', function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%');
        });
        }

        $peminjamen = $query->get();

        return view('petugas.pengembalian.index', compact('peminjamen'));
    }

    public function store(Request $request, $id)
{
    $peminjaman = Peminjaman::findOrFail($id);

    // 1. Hitung denda lagi di server (untuk keamanan)
    $kembali = \Carbon\Carbon::now();
    $batas = \Carbon\Carbon::parse($peminjaman->tanggal_kembali);
    $telat = $kembali->gt($batas) ? $kembali->diffInDays($batas) : 0;
    $denda = $telat * 2000;

    // 2. Update data peminjaman
    $peminjaman->update([
        'status' => 'dikembalikan', // Status berubah agar muncul di daftar pengembalian
        'tanggal_pengembalian_real' => $kembali, // Simpan tanggal aslinya dia balikkan
        'denda' => $denda
    ]);

    // 3. Tambahkan logic stok buku (Opsional: jika ingin stok bertambah lagi)
    $peminjaman->buku->increment('stok');

    return redirect()->route('pengembalian.index')->with('success', 'Buku berhasil dikembalikan!');
}
}
