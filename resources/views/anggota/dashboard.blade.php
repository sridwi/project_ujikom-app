@extends('layouts.main')

@section('content')
<div class="dashboard-anggota">
            <header>
                <h1>Dashboard</h1>
                <div class="user-profile">
                    <i class="fas fa-user-circle"></i>
                </div>
            </header>

            <section class="stats-container">
                <div class="stat-card">
                    <i class="fas fa-book fa-2x"></i>
                    <div class="stat-info">
                        <span>Total Buku</span>
                        <strong>{{ $totalBuku }}</strong>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-copy fa-2x"></i>
                    <div class="stat-info">
                        <span>Buku Dipinjam</span>
                        <strong>{{ $dipinjam }}</strong>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-clock fa-2x"></i>
                    <div class="stat-info">
                        <span>Buku Terlambat</span>
                        <strong>{{ $terlambat }}</strong>
                    </div>
                </div>
            </section>

            <section class="recommendation">
                <h2>Yuk Pinjam Buku</h2>
                <div class="book-grid">
                    @foreach($buku as $b)
                    <div class="book-card">
                        <span class="badge">{{ $b->stok > 0 ? 'Tersedia' : 'Habis' }}</span>
                        <img src="{{ asset('sampul/'.$b->sampul) }}" alt="Laskar Pelangi">
                        <p>{{ $b->judul_buku }}</p>
                        <button class="btn-pinjam">Pinjam</button>
                    </div>
                    @endforeach
                </div>
            </section>
</div>
@endsection