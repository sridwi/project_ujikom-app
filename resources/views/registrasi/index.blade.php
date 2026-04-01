<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Perpustakaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="register-page">
    <div class="main-container">
        <div class="hero-section">
            <div class="illustration">
                <img src="{{ asset('imgperpus/buku.png') }}" alt="Ilustrasi Buku">
            </div>
            <div class="hero-text">
                <h1>Selamat Datang di Perpustakaan</h1>
                <p>Silahkan login untuk mengakses sistem informasi perpustakaan dan nikmati kemudahan pencarian, peminjaman serta pengembalian buku</p>
            </div>
        </div>

        <div class="form-section">
            <div class="form-card">
                <div class="form-header">
                    <img src="{{ asset('imgperpus/iconbuku.png') }}" alt="Logo">
                    <h2>Perpustakaan</h2>
                </div>
                
                <button class="btn-top-daftar">Daftar</button>

                @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('registrasiError'))
                <div class="alert alert-danger">
                    {{ session('registrasiError') }}
                </div>
                @endif

                <form action="{{ route('registrasi.store') }}" method="POST">

                    @csrf
                    <div class="input-group">
                        <label>Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="nama">
                        @error('name')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="input-group">
                        <label>Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" placeholder="username">
                        @error('username')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="input-group">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="email">
                        @error('email')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="input-group">
                        <label>Password</label>
                        <div class="password-wrapper">
                            <input type="password" name="password" value="{{ old('password') }}" placeholder="password">
                            @error('password')
                            <small style="color:red;">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn-submit">Daftar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>