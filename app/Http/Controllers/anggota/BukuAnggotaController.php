<?php

namespace App\Http\Controllers\anggota;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuAnggotaController extends Controller
{
    public function index(Request $request) 
    {

        $query = Buku::query();
        

        // 🔍 SEARCH
        if ($request->search) {
            $query->where('judul_buku', 'like', '%' . $request->search . '%');
        }

        $databuku = $query->get();

        return view('anggota.databuku', compact('databuku'));
    }

    public function show($id)
    {
         $buku = Buku::findOrFail($id);
        return view('anggota.showbuku', compact('buku'));
    }

}
