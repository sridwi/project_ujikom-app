<aside class="sidebar">
    <div class="logo">
        <i class="fas fa-book-open"></i>
        <span>Perpustakaan</span>
    </div>
    


    <nav class="menu">
        <ul>

        <!-- DASHBOARD DINAMIS -->
         @auth
        @php
        $role = auth()->user()->role;
        
        $dashboardRoute = match($role) {
            'anggota' => route('dashboard-anggota'),
            'petugas' => route('dashboard-petugas'),
            'kepala_perpustakaan' => route('dashboard-kepala'),
            default => '#'
        };
        @endphp
        <li> 
            <a href="{{ $dashboardRoute }}" class="{{ request()->is('dashboard*') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
             </a>
        </li>
        <!-- ================= ANGGOTA ================= -->
        @if($role == 'anggota')
        <li>
            <a href="{{ route('databuku-anggota') }}" class="{{ request()->is('databuku-anggota*') ? 'active' : '' }}">
                <i class="fas fa-book"></i> Data Buku
            </a>
        </li>
        <li>
            <a href="{{ route('anggota.peminjaman.index') }}" class="{{ request()->routeIs('anggota.peminjaman*') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart"></i> Peminjaman
            </a>
        </li>
        <li>
            <a href="{{ route('anggota.pengembalian.index') }}" class="{{ request()->routeIs('anggota.pengembalian*') ? 'active' : '' }}">
                <i class="fas fa-receipt"></i> Pengembalian
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-money-bill-wave"></i> Denda
            </a>
        </li>
        @endif

        <!-- ================= PETUGAS ================= -->
        @if($role == 'petugas')
        <li>
            <a href="{{ route('buku.index') }}" class="{{ request()->is('petugas/buku*') ? 'active' : '' }}">
                <i class="fas fa-book"></i> Data Buku
            </a>
        </li>
        <li>
            <a href="{{ route('petugas.anggota.index') }}" class="{{ request()->routeIs('petugas.anggota.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Data Anggota
            </a>
        </li>
        <li>
            <a href="{{ route('petugas.peminjaman.index') }}" class="{{ request()->routeIs('petugas.peminjaman.*') ? 'active' : '' }}">
                <i class="fas fa-hand-holding"></i> Peminjaman
            </a>
        </li>
        <li>
            <a href="{{ route('petugas.pengembalian.index') }}" class="{{ request()->routeIs('petugas.pengembalian.*') ? 'active' : '' }}">
                <i class="fas fa-undo"></i> Pengembalian
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-money-bill-wave"></i> Denda
            </a>
        </li>
        @endif

        <!-- ================= KEPALA ================= -->
        @if($role == 'kepala_perpustakaan')
        <li>
            <a href="{{ route('databuku-kepala') }}" class="{{ request()->is('databuku-kepala*') ? 'active' : '' }}">
                <i class="fas fa-book"></i> Data Buku
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-users"></i> Data Anggota
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-user-shield"></i> Data Petugas
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-hand-holding"></i> Laporan Peminjaman
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-receipt"></i> Laporan Pengembalian
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-money-bill-wave"></i> Denda
            </a>
        </li>
        @endif

        <!-- LOGOUT -->
        <li class="logout-item">
        <form action="{{ route('logout') }}" method="POST" id="logout-form">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
        </li>
    </ul>
    @endauth
    </nav>
</aside>
