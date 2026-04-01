@extends('layouts.main')

@section('content')
<div class="databuku-petugas">
            <header>
                <h1>Data Buku</h1>
                <div class="top-bar">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Cari Buku">
                    </div>
                    <a href="{{ route('buku.create') }}" style="text-decoration: none;">
                    <button class="btn-tambah"><i class="fas fa-plus"></i> Tambah Buku</button>
                    </a>
                </div>
            </header>

            <section class="table-card">
                <table class="book-table">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>Cover</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun Terbit</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                         @foreach($databuku as $buku)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                 @if($buku->sampul)
                                <img src="{{ asset('sampul/' .$buku->sampul ) }}" class="cover-img" alt="Cover">
                                @else
                                <div class="cover-img" style="background:#ddd; display:flex; align-items:center; justify-content:center; font-size:10px;">No Image</div>
                                @endif
                            </td>
                            <td>{{ $buku->judul_buku }}</td>
                            <td>{{ $buku->penulis }}</td>
                            <td>{{ $buku->penerbit }}</td>
                            <td>{{ $buku->tahun_terbit }}</td>
                            <td>{{ $buku->stok }}</td>
                            <td>
                                <div class="aksi">
                                <a href="{{ route('buku.show', $buku->id) }}">
                                    <i class="far fa-eye view"></i>
                                </a>
                                <a href="{{ route('buku.edit', $buku->id ) }}">
                                    <i class="far fa-edit edit"></i>
                                </a>
                                <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin mau hapus?')" 
                                    style="border:none; background:none;">
                                        <i class="far fa-times-circle delete"></i>
                                    </button>
                                </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
</div>
@endsection