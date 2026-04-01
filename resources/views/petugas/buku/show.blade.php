@extends('layouts.main')
@section('content')
<header>
    <h1>Detail Buku</h1>
</header>

            <div class="detail-card">
                <div class="card-header">
                    <a href="{{ route('buku.index') }}" class="back-btn"><i class="fas fa-arrow-left"></i></a>
                    <div class="action-buttons">
                        <button onclick="window.location.href='{{ route('buku.edit', $buku->id) }}?from=detail'" class="btn btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                        <button type="submit" class="btn btn-delete" onclick="return confirm('Yakin mau hapus?')">
                            <i class="fas fa-times-circle"></i> Delete
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="book-cover">
                        <img src="{{ asset('sampul/' .$buku->sampul ) }}" width="100" alt="Cover Buku">
                    </div>
                    <div class="book-info">
                        <p><strong>Judul : </strong> {{ $buku->judul_buku }}</p>
                        <p><strong>Penulis : </strong> {{ $buku->penulis }}</p>
                        <p><strong>Penerbit : </strong> {{ $buku->penerbit }}</p>
                        <p><strong>Tahun Terbit : </strong> {{ $buku->tahun_terbit }}</p>
                        <p><strong>Stok : </strong> {{ $buku->stok }}</p>
                    </div>
                </div>
            </div>
@endsection
