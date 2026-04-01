@extends('layouts.main')
@section('content')
<div class="konfirmasi-p">
    <header>
        <h1>Detail Peminjaman</h1>
    </header>


    <div class="card-konfirmasi">
        <!-- @if(session('success'))
        <div style="background:#d4edda; color:#155724; padding:10px; margin-bottom:15px; border-radius:5px;">
        {{ session('success') }}
        </div>
        @endif -->
        <form action="{{ route('anggota.peminjaman.store') }}" method="POST">
            @csrf 
            <input type="hidden" name="buku_id" value="{{ $buku->id }}">

            <div class="confirmation-grid">
                
                <div class="box book-cover-box">
                    <img src="{{ asset('sampul/'. $buku->sampul) }}" class="cover-img">
                    <div class="book-info-text">
                        <h3>{{ $buku->judul_buku }}</h3>
                        <p>Penulis : {{ $buku->penulis }}</p>
                        <p>Tahun Terbit : {{ $buku->tahun_terbit }}</p>
                    </div>
                </div>

                <div class="box borrowing-details-box">
                    <div class="detail-row">
                        <span>Maks Lama Pinjam :</span>
                        <strong>5 hari</strong>
                    </div>
                    <div class="detail-row">
                        <span>Batas Pengembalian :</span>
                        <strong>{{ $tanggal_kembali->format('d M Y') }}</strong>
                    </div>
                    <div class="detail-row">
                        <span>Denda Keterlambatan :</span>
                        <strong>Rp 2.000 / hari</strong>
                    </div>
                    <!-- <div class="detail-row">
                        <span>Id Peminjaman :</span>
                        <strong>Otomatis Setelah Dipinjam</strong>
                    </div> --> 
                </div>

                <div class="box form-input-box">
                    <h4>Isi Form di bawah</h4>
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" value="{{ auth()->user()->name }}" readonly>
                    </div>
                    <div class="form-group">
                        <label>No.Telp</label>
                        <input type="text" name="telp" placeholder="Masukan No.Telp" required>
                    </div>
                    <div class="form-group">
                        <label>Tgl.Pinjam</label>
                        <input type="date" name="tanggal_pinjam" id="tgl_pinjam" value="{{ $tanggal_pinjam->format('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label>Tgl.Kembali</label>
                        <input type="date" name="tanggal_kembali" id="tgl_kembali" value="{{ $tanggal_kembali->format('Y-m-d') }}">
                    </div>
                </div>
            </div>
            <div class="action-buttons">
                <a href="{{ route('databuku-anggota') }}" class="btn btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-submit">Pinjam Buku</button>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        title: "Berhasil!",
        text: "{{ session('success') }}",
        icon: "success",
        timer: 3000
    });
</script>
@endif
@endsection 

