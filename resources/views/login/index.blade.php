<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="login-page  ">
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
                
                <button class="btn-status">Login</button>

                @if(session()->has('error'))
    <div style="color: red;">
        {{ session('error') }}
    </div>
@endif

                <form action="/login" method="POST" id="loginForm">
                    @csrf
                    <div class="input-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="email">
                    </div>
                    <div class="input-group">
                        <label>Password</label>
                        <div class="password-wrapper">
                            <input type="password" name="password" id="password" placeholder="password">
                        </div>
                    </div>
                    
                    <p class="helper-text">Belum Punya Akun? <a href="{{ route('registrasi') }}">Daftar</a></p>

                    <button type="submit" class="btn-submit">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>