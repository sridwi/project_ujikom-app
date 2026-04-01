@extends('layouts.main')
@section('content')
<div class="tambah-anggota">
<div class="tambah-anggota-container">
    <header class="page-header">
        @if ($errors->any())
    <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <strong>Wah, ada yang salah:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
        <h2>Tambah Anggota</h2>
    </header>

    <div class="card-tambah">
        <form action="{{ route('petugas.anggota.store') }}" method="POST">
            @csrf 
            <div class="form-grid">
                
                <div class="form-group full-width">
                    <label>Nama</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group full-width">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>

                <div class="form-group full-width">
                    <label>Email</label>
                     <input type="email" name="email" required>
                </div>

                <div class="form-group full-width">
                    <label>Kelas</label>
                    <input type="text" name="kelas" required>
                </div>

                <div class="form-group full-width">
                    <label>Jurusan</label>
                    <input type="text" name="jurusan" required>
                </div>

                <div class="form-group full-width action-row">
                    <div class="telp-input-wrapper">
                        <label>No.Telepon</label>
                        <input type="text" name="telp" required>
                    </div>
                    <button type="submit" class="btn-tambah">Tambah</button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
