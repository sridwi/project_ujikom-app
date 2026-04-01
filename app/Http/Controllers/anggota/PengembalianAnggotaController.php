<?php

namespace App\Http\Controllers\anggota;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Carbon\Carbon;
// use Illuminate\Http\Request;

class PengembalianAnggotaController extends Controller
{
    public function index()
    {
        $peminjamen = Peminjaman::with('buku')
        ->where('status', 'dikembalikan')
        ->get();

        return view('anggota.pengembalian.index', compact('peminjamen'));
    }

    public function konfirmasi($id)
    {

    $peminjaman = Peminjaman::with('buku')->findOrFail($id);

    $kembali = Carbon::now();
    $batas = Carbon::parse($peminjaman->tanggal_kembali);

    $telat = $kembali->gt($batas) ? $kembali->diffInDays($batas) : 0;
    $denda = $telat * 2000;

    return view('anggota.pengembalian.konfirmasi', compact('peminjaman','telat','denda','kembali'));
    }

    public function kembalikan($id)
{
    $peminjaman = Peminjaman::findOrFail($id);

    if ($peminjaman->status == 'dikembalikan') {
        return back()->with('error', 'Buku sudah dikembalikan');
    }

    $kembali = Carbon::now();
    $batas = Carbon::parse($peminjaman->tanggal_kembali);

    $telat = 0;
    $denda = 0;

    if ($kembali->gt($batas)) {
        $telat = $kembali->diffInDays($batas);
        $denda = $telat * 2000;
    }

    $peminjaman->update([
        'status' => 'dikembalikan',
        'denda' => $denda
    ]);

    $peminjaman->buku->increment('stok');

    return redirect()->route('pengembalian.index')
        ->with('success', 'Buku berhasil dikembalikan');
    }

}
