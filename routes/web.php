<?php 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\anggota\DashboardAnggotaController;
use App\Http\Controllers\anggota\BukuAnggotaController;
use App\Http\Controllers\anggota\PeminjamanAnggotaController;
use App\Http\Controllers\anggota\PengembalianAnggotaController;
use App\Http\Controllers\petugas\DashboardPetugasController;
use App\Http\Controllers\petugas\BukuPetugasController;
use App\Http\Controllers\petugas\PeminjamanPetugasController;
use App\Http\Controllers\petugas\DataAnggotaController;
use App\Http\Controllers\petugas\PengembalianPetugasController;
use App\Http\Controllers\kepala_perpustakaan\DashboardKepalaController;
use App\Http\Controllers\kepala_perpustakaan\BukuKepalaController;

Route::get('/', [LoginController::class, 'login']);
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']); // proses login 
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/registrasi', [RegisterController::class, 'registrasi'])->name('registrasi');
Route::post('/registrasi/anggota', [RegisterController::class, 'authenticate'])->name('registrasi.store'); // proses registrasi


Route::middleware(['auth', 'role:anggota'])->group(function () {
    Route::get('/dashboard-anggota', [DashboardAnggotaController::class, 'index'])->name('dashboard-anggota');

    Route::get('/databuku-anggota', [BukuAnggotaController::class, 'index'])->name('databuku-anggota');

    Route::get('/databuku-anggota/{id}', [BukuAnggotaController::class, 'show'])->name('buku.show.anggota');

    Route::get('/anggota/peminjaman', [PeminjamanAnggotaController::class, 'index'])->name('anggota.peminjaman.index');

    Route::get('/anggota/peminjaman/create/{id}', [PeminjamanAnggotaController::class, 'create'])->name('anggota.peminjaman.create');

    Route::post('/anggota/peminjaman', [PeminjamanAnggotaController::class, 'store'])->name('anggota.peminjaman.store');

    Route::get('/anggota/pengembalian', [PengembalianAnggotaController::class, 'index'])->name('anggota.pengembalian.index');

    Route::get('/pengembalian/{id}/konfirmasi', [PengembalianAnggotaController::class, 'konfirmasi'])->name('anggota.pengembalian.konfirmasi');
    Route::post('/pengembalian/{id}/kembalikan', [PengembalianAnggotaController::class, 'kembalikan'])->name('anggota.pengembalian.kembalikan');
});


Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/dashboard-petugas', [DashboardPetugasController::class, 'index'])->name('dashboard-petugas');

    Route::resource('petugas/buku', BukuPetugasController::class);

    Route::prefix('petugas')->group(function () {
        // tampil data anggota
            Route::get('/anggota', [DataAnggotaController::class, 'index'])->name('petugas.anggota.index');
    
            Route::get('/anggota/create', [DataAnggotaController::class, 'create'])->name('petugas.anggota.create');
    
            Route::post('/anggota', [DataAnggotaController::class, 'store'])->name('petugas.anggota.store');

            Route::get('petugas/peminjaman', [PeminjamanPetugasController::class, 'index'])->name('petugas.peminjaman.index');
            Route::get('/petugas/peminjaman/konfirmasi/{id}', [PeminjamanPetugasController::class, 'konfirmasi'])->name('petugas.peminjaman.konfirmasi');
            Route::get('petugas/pengembalian', [PengembalianPetugasController::class, 'index'])->name('petugas.pengembalian.index');
            Route::post('/pengembalian/{id}/konfirmasi', [PengembalianPetugasController::class, 'store'])->name('petugas.pengembalian.store');
    });
});



Route::middleware(['auth', 'role:kepala_perpustakaan'])->group(function () {
    Route::get('/dashboard-kepala', [DashboardKepalaController::class, 'index'])->name('dashboard-kepala');

    Route::get('/databuku-kepala', [BukuKepalaController::class, 'index'])->name('databuku-kepala');
});
