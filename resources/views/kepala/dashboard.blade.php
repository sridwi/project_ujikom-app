@extends('layouts.main')

@section('content')
<div class="dashboard-kepala">
<header class="content-header">
                <h1>Dashboard</h1>
                <div class="user-profile">
                    <i class="far fa-user-circle"></i>
                </div>
            </header>
            <section class="stats-container">
                <div class="stat-card">
                    <i class="fas fa-book icon-large"></i>
                    <div class="stat-details">
                        <span class="stat-label">Total Buku</span>
                        <strong class="stat-number">{{ $totalBuku }}</strong>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-history icon-large"></i>
                    <div class="stat-details">
                        <span class="stat-label">Buku Terlambat</span>
                        <strong class="stat-number">{{ $terlambat }}</strong>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-receipt icon-large"></i>
                    <div class="stat-details">
                        <span class="stat-label">Buku Dipinjam</span>
                        <strong class="stat-number">{{ $dipinjam }}</strong>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-users icon-large"></i>
                    <div class="stat-details">
                        <span class="stat-label">Total Anggota</span>
                        <strong class="stat-number">{{ $anggota }}</strong>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-user-shield icon-large"></i>
                    <div class="stat-details">
                        <span class="stat-label">Total Petugas</span>
                        <strong class="stat-number">{{ $petugas }}</strong>
                    </div>
                </div>
            </section>

            <section class="peminjaman-section">
                <h3>Peminjaman</h3>
                <div class="table-card">
                    <table class="table">
                        <thead>
                            <tr>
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
            </section>
        </div>
@endsection