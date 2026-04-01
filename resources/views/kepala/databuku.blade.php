@extends('layouts.main')

@section('content')
<div class="databuku-kepala">
            <header>
                <h1>Data Buku</h1>
                <div class="top-bar">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Cari Buku">
                    </div>
                </div>
            </header>

            <section class="table-card">
                <table class="book-table">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>Cover</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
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
                            <td class="text-center">
                                <div class="aksi">
                                <a href="">
                                    <i class="far fa-eye view"></i>
                                </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
</div>
@endsection