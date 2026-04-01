@extends('layouts.main')
@section('content')
<div class="peminj-petugas">
<div class="peminjaman-petugas">
    <header class="header-title">
        <h2>Peminjaman</h2>
    </header>

    <div class="card-peminjaman">
        <div class="search-section">
            <div class="search-input-group">
                <input type="text" placeholder="Cari Anggota....">
            </div>
            <button class="btn-cari">Cari</button>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nama Anggota</th>
                        <th>Judul Buku</th>
                        <th>Tgl.Pinjam</th>
                        <th>Tgl.Kembali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamen as $p)
                    <tr>
                        <td>{{ $p->id }}</td>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ $p->buku->judul_buku }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('petugas.peminjaman.konfirmasi', $p->id) }}" class="btn-konfirmasi">Konfirmasi</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;">Belum ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
@endsection 