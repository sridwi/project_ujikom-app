@extends('layouts.main')
@section('content')
<div class="konfir-pengembalian">
<div class="konfirmasi-pengembalian-container">
    <header class="header-title">
        <h2>Konfirmasi Pengembalian</h2>
    </header>

    <div class="main-card-white">
        <div class="flex-row-container">
            <div class="section-column book-preview">
                <div class="image-box">
                    <img src="{{ asset('sampul/'. $peminjaman->buku->sampul) }}" alt="Laskar Pelangi">
                    <h3>{{ $peminjaman->buku->judul_buku }}</h3>
                </div>
                <div class="book-meta">
                    <p>Penulis : {{ $peminjaman->buku->penulis }}</p>
                    <p>Tahun Terbit : {{ $peminjaman->buku->tahun_terbit }}</p>
                </div>
            </div>

            <div class="section-column status-info">
                <div class="info-box-gray">
                    <p>Batas Pengembalian : {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->translatedFormat('d F Y') }}</p>
                    <p>Denda Keterlambatan : Rp 2.000 / hari</p>
                    <p>Id Pengembalian : PB{{ str_pad($peminjaman->id, 3, '0', STR_PAD_LEFT) }}</p>
                    <p class="late-text">
                        @if($telat > 0)
                        Telah Lewat {{ $telat }} hari
                        @else
                        Tidak terlambat
                        @endif
                    </p>
                </div>
            </div>

            <div class="section-column form-return">
                <p class="form-instruction">Isi Form di bawah</p>
                <div class="input-group">
                    <label>Nama</label>
                    <input type="text" value="{{ $peminjaman->user->name }}" readonly>
                </div>
                <div class="input-group">
                    <label>No.Telp</label>
                    <input type="text" value="{{ $peminjaman->user->no_telp ?? '' }}">
                </div>
                <div class="input-group">
                    <label>Tgl.Pengembalian</label>
                    <div class="date-input-wrapper">
                        <input type="text" value="{{ $kembali->translatedFormat('d F Y') }}">
                        <i class="calendar-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="button-actions">
            <button class="btn-gray-back">← Kembali</button>
            <button class="btn-green-submit">Kembalikan Buku</button>
        </div>
    </div>
</div>
</div>
@endsection