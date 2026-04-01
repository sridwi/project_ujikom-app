@extends('layouts.main')
@section('content')
<div class="pengembalian-anggota">
<div class="pengembalian-container">
    <header class="header-title">
        <h2>Pengembalian</h2>
    </header>

    <div class="card-table">
        <table class="table-pengembalian">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Judul Buku</th>
                    <th>Tgl.Kembali</th>
                    <th>Denda</th>
                    <th>Terlambat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamen as $p)
                @php
                    $today = \Carbon\Carbon::now();
                    $batas = \Carbon\Carbon::parse($p->tanggal_kembali);

                    $telat = 0;
                    $denda = 0;

                if ($today->gt($batas)) {
                    $telat = $today->diffInDays($batas);
                    $denda = $telat * 2000;
                }
                @endphp
                <tr>
                    <td>PB{{ str_pad($p->id, 2, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $p->buku->judul_buku }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}</td>
                    <td>{{ $denda > 0 ? 'Rp ' . number_format($denda, 0, ',', '.') : '-' }}</td>
                    <td>{{ $telat }} hari</td>
                    <td>
                        @if($denda > 0)
                            <span class="status status-terlambat">Terlambat</span>
                        @else
                            <span class="status status-menunggu">Menunggu</span>
                        @endif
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
@endsection