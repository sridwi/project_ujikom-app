<?php

namespace App\Http\Controllers\kepala_perpustakaan;

use App\Http\Controllers\Controller;
use App\Models\Buku;
// use Illuminate\Http\Request;

class BukuKepalaController extends Controller
{
    public function index()
    {
        $databuku = Buku::all();
        return view('kepala.databuku', compact('databuku'));
    }
}
