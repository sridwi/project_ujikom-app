@extends('layouts.main')
@section('content')
<header>
                <h1>Detail Buku</h1>
            </header>

            <div class="card">
                <div class="card-header">
                    <a href="{{ route('databuku-anggota') }}" class="back-btn"><i class="fas fa-arrow-left"></i></a>
                </div>

                <div class="card-body">
                    <div class="book-image">
                        <img src="{{ asset('sampul/' .$buku->sampul) }}" width="100px">
                    </div>

                    <div class="book-details">
                        <div class="info-row">
                            <span class="label">Judul</span>
                            <span class="colon">:</span>
                            <span class="value">{{ $buku->judul_buku }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Penulis</span>
                            <span class="colon">:</span>
                            <span class="value">{{ $buku->penulis }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Penerbit</span>
                            <span class="colon">:</span>
                            <span class="value">{{ $buku->penerbit }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Tahun Terbit</span>
                            <span class="colon">:</span>
                            <span class="value">{{ $buku->tahun_terbit }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Stok</span>
                            <span class="colon">:</span>
                            <span class="value">{{ $buku->stok }}</span>
                        </div>
                    </div>
                </div>
            </div>
@endsection