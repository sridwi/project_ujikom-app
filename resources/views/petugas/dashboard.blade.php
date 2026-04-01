@extends('layouts.main')
@section('content')
<div class="dashboard-petugas">
            <header>
                <h1>Dashboard</h1>
                <div class="profile-icon">
                    <i class="fa-regular fa-circle-user"></i>
                </div>
            </header>

            <div class="stats-container">
                <div class="stat-card">
                    <i class="fa-solid fa-book"></i>
                    <div class="stat-info">
                        <p>Total Buku</p>
                        <span>{{ $totalBuku }}</span>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fa-solid fa-copy"></i>
                    <div class="stat-info">
                        <p>Buku Dipinjam</p>
                        <span>{{ $dipinjam }}</span>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <div class="stat-info">
                        <p>Buku Terlambat</p>
                        <span>{{ $terlambat }}</span>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fa-solid fa-users"></i>
                    <div class="stat-info">
                        <p>Total Anggota</p>
                        <span>{{ $anggota }}</span>
                    </div>
                </div>
            </div>

            <div class="table-section">
                <h2>Riwayat Peminjaman</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Nama</th>
                                <th>Judul Buku</th>
                                <th>Tgl.Pinjam</th>
                                <th>Tgl.Kembali</th>
                                <th>Status</th>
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
                                    @if($p->status == 'pending')
                                        <span class="badge badge-warning">Pending</span>
                                        @elseif($p->status == 'dipinjam')
                                        <span class="badge badge-success">Dipinjam</span>
                                        @elseif($p->status == 'dikembalikan')
                                        <span class="badge badge-secondary">Dikembalikan</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="text-align:center;">Belum ada peminjaman</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
</div>
@endsection