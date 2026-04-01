@extends('layouts.main')

@section('content')
<div class="buku-anggota">
    <header class="data-buku-header">
        <h1>Data Buku</h1>
        <div class="search-container">
            <input type="text" placeholder="Cari Buku......">
            <button class="btn-search"><i class="fas fa-search"></i></button>
        </div>
    </header>

    <div class="book-list-grid">

        @if($databuku->isEmpty())
    <p style="margin-top:20px;">Belum ada data buku 😢</p>
        @else

        @foreach($databuku as $buku)
        <div class="list-card">
            <div class="card-info-wrapper">
                <img src="{{ asset('sampul/'. $buku->sampul) }}" alt="Sampul Buku">
                <div class="book-details">
                    <h3>{{ $buku->judul_buku }}</h3>
                    <p class="author">{{ $buku->penulis }}</p>
                    <p class="stock">{{ $buku->stok }}</p>
                </div>
            </div>
            <div class="card-actions">
                <a href="{{ route('buku.show.anggota', $buku->id) }}" class="btn-detail">
                    Detail
                </a>
                <a href="{{ route('anggota.peminjaman.create', $buku->id) }}" class="btn-pinjam-alt">
                    Pinjam
                </a>
            </div>
        </div>
        @endforeach

        @endif
        
        </div>
</div>
@endsection