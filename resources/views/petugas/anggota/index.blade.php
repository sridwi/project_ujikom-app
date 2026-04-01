@extends('layouts.main')
@section('content')
<div class="data-anggota-petugas">
<div class="data-anggota-container">
    <div class="header-data">
        <h2>Data Anggota</h2>
        <div class="header-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari Anggota">
            </div>
            <a href="{{ route('petugas.anggota.create') }}" class="btn-tambah">+ Tambah Anggota</a>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>id</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>No.Telp</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anggota as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->user->name ?? 'User Tidak Ditemukan' }}</td>
                    <td>{{ $item->kelas }}</td>
                    <td>{{ $item->jurusan }}</td>
                    <td>{{ $item->telp }}</td>
                    <td class="action-icons">
                        <i class="far fa-eye view-icon"></i>
                        <i class="far fa-times-circle delete-icon"></i>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Data Anggota Kosong</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>
@endsection