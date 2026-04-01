@extends('layouts.main')
@section('content')
            <h1>Tambah Buku</h1>
            
            <div class="form-card">
                <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="judul">Judul</label>
                        <input type="text" name="judul_buku" required>
                    </div>

                    <div class="form-group">
                        <label for="penulis">Penulis</label>
                        <input type="text" name="penulis" required>
                    </div>

                    <div class="form-group">
                        <label for="penerbit">Penerbit</label>
                        <input type="text" name="penerbit" required>
                    </div>

                    <div class="form-group">
                        <label for="tahun">Tahun Terbit</label>
                        <input type="text" name="tahun_terbit">
                    </div>

                    <div class="form-group">
                        <label for="stok">Jumlah Stok</label>
                        <input type="number" name="stok" id="stok" class="form-control" min="0" value="0" required>
                    </div>

                    <div class="form-group">
                        <label for="foto">Foto</label>
                        <input type="file" name="sampul">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-tambah">Tambah</button>
                    </div>
                </form>
            </div>
@endsection