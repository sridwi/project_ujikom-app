@extends('layouts.main')

@section('content')

<header class="content-header">
            <h1>Edit Buku</h1>
        </header>

        <section class="form-container">
            <form action="{{ route('buku.update', $buku->id) }}" method="POST" class="edit-form" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <input type="hidden" name="from" value="{{ request('from') }}">

                <div class="form-group">
                    <label>Judul</label>
                    <input type="text" name="judul_buku" value="{{ $buku->judul_buku }}">
                </div>
                <div class="form-group">
                    <label>Penulis</label>
                    <input type="text" name="penulis" value="{{ $buku->penulis }}">
                </div>
                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" value="{{ $buku->penerbit }}">
                </div>
                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="text" name="tahun_terbit" value="{{ $buku->tahun_terbit }}">
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" value="{{ $buku->stok }}">
                </div>
                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="sampul">
                </div>
                @if($buku->sampul)
                    <img src="{{ asset('sampul/' . $buku->sampul) }}" width="80">
                @endif
                <div class="form-actions">
                    <button type="submit" class="btn-submit">Edit</button>
                </div>
            </form>
        </section>
@endsection