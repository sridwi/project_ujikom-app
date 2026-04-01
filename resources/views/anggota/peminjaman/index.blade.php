@extends('layouts.main')
@section('content')
<div class="peminjaman-anggota">
<header>
    <h1>Peminjaman</h1>
</header>

            <section class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Judul Buku</th>
                            <th>Tgl.Pinjam</th>
                            <th>Tgl.Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamen as $p)
                        <tr>
                            <td>PJ{{ str_pad($p->id, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $p->buku->judul_buku }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}</td>
                            <td><span>{{ $p->status }}</span></td>
                            <td>
                                <a href="{{ route('anggota.pengembalian.konfirmasi', $p->id) }}" class="btn-action">
                                    Kembalikan
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align:center;">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
</div>
@endsection