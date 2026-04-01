@extends('layouts.main')
@section('content')
<header class="content-header">
                <h1>Detail Buku</h1>
            </header>

            <div class="detail-card">
                <div class="card-nav">
                    <a href="#" class="btn-back"><i class="fas fa-arrow-left"></i></a>
                </div>

                <div class="card-body">
                    <div class="book-cover">
                        <img src="{{ asset('sampul/' .$buku->sampul ) }}" alt="Teluk Alaska Cover">
                    </div>

                    <div class="book-info">
                        <div class="info-group">
                            <span class="label">Judul</span>
                            <span class="separator">:</span>
                            <span class="value">{{ $buku->judul_buku }}</span>
                        </div>
                        <div class="info-group">
                            <span class="label">Penulis</span>
                            <span class="separator">:</span>
                            <span class="value">{{ $buku->penulis }}</span>
                        </div>
                        <div class="info-group">
                            <span class="label">Penerbit</span>
                            <span class="separator">:</span>
                            <span class="value">{{ $buku->penerbit }}</span>
                        </div>
                        <div class="info-group">
                            <span class="label">Tahun Terbit</span>
                            <span class="separator">:</span>
                            <span class="value">{{ $buku->tahun_terbit }}</span>
                        </div>
                        <div class="info-group">
                            <span class="label">Stok</span>
                            <span class="separator">:</span>
                            <span class="value">{{ $buku->stok }}</span>
                        </div>
                    </div>
                </div>
            </div>
@endsection