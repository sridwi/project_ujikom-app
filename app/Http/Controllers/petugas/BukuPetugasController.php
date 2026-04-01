<?php

namespace App\Http\Controllers\petugas;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuPetugasController extends Controller
{
    public function index()
    {
        $databuku = Buku::all();
        return view('petugas.buku.index', compact('databuku'));
    }

    public function create()
    {
        return view('petugas.buku.create');
    }
    
    public function store(Request $request)
    {
        $namaFile = null;
        if($request->hasFile('sampul')){
        $namaFile = time().'.'.$request->sampul->extension();  
        // Simpan ke folder public/sampul agar mudah diakses
        $request->sampul->move(public_path('sampul'), $namaFile);
        }

        \App\Models\Buku::create([
        'judul_buku'   => $request->judul_buku,
        'penulis'      => $request->penulis,
        'penerbit'     => $request->penerbit,
        'tahun_terbit' => $request->tahun_terbit,
        'sampul'       => $namaFile,
        'stok'         => $request->stok ?? 0
        ]);

        return redirect()->route('buku.index');
    }

    public function edit(int $id)
    {
        $buku = Buku::findOrFail($id);
        return view('petugas.buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        // update data biasa
        $buku->judul_buku = $request->judul_buku;
        $buku->penulis = $request->penulis;
        $buku->penerbit = $request->penerbit;
        $buku->tahun_terbit = $request->tahun_terbit;
        $buku->stok = $request->stok;

        // CEK apakah upload gambar baru
        if ($request->hasFile('sampul')) {

        // hapus gambar lama (opsional tapi bagus)
        if ($buku->sampul && file_exists(public_path('sampul/' . $buku->sampul))) {
            unlink(public_path('sampul/' . $buku->sampul));
        }

        // simpan gambar baru
        $file = $request->file('sampul');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('sampul'), $namaFile);

        // simpan ke database
        $buku->sampul = $namaFile;
        }

        $buku->save();

        if ($request->from == 'detail') {
        return redirect()->route('buku.show', $buku->id);
}

        return redirect()->route('buku.index', $buku->id)
        ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
    $buku = Buku::findOrFail($id);
    $buku->delete();

    return redirect()->route('buku.index')
        ->with('success', 'Data berhasil dihapus');
    }

    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        return view('petugas.buku.show', compact('buku'));
    }


}
    

