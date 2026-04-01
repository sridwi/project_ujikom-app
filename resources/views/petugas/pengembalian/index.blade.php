@extends('layouts.main')
@section('content')
<div class="pengembalian-petugas">
    <h2 class="page-title">Pengembalian</h2>

    <div class="card-main">
        <div class="search-section">
            <input type="text" placeholder="Cari Anggota..." class="input-search">
            <button class="btn-search">Cari</button>
        </div>

        <div class="table-container">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nama</th>
                        <th>Judul Buku</th>
                        <th>Tgl.Kembali</th>
                        <th>Terlambat</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamen as $p)
                    @php
                    $kembali = \Carbon\Carbon::now();
                    $batas = \Carbon\Carbon::parse($p->tanggal_kembali);

                    $telat = $kembali->gt($batas) ? $kembali->diffInDays($batas) : 0;
                    $denda = $telat * 2000;
                    @endphp
                    <tr>
                        <td>PB{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ $p->buku->judul_buku }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->translatedFormat('d F Y') }}</td>
                        <td>{{ $telat }} hari</td>
                        <td>{{ $denda > 0 ? 'Rp ' . number_format($denda, 0, ',', '.') : '-' }}</td>
                        <td>
                            <a href="" class="btn-confirm">
                            Konfirmasi
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center;">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection