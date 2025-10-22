<?php

use App\Http\Controllers\AuthController;
use App\Livewire\HomeComponent;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PeminjamanController;


//  Hanya bisa diakses kalau sudah login
Route::middleware('auth')->group(function () {
    // Default setelah login akan ke dashboard role
    Route::get('/', [AuthController::class, 'dashboard'])->name('home');

    Route::get('logout', [AuthController::class, 'logout'])->name('logout');
});


//  Route login & register
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'proseslogin'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Guru
Route::middleware(['auth', 'guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {
        Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

        // 📚 Daftar Buku Guru
        Route::get('/buku', [PeminjamanController::class, 'bukuIndex'])->name('buku.index');
        Route::get('/buku/select', [PeminjamanController::class, 'selectBuku'])->name('buku.select');
        Route::get('/peminjaman/selectBuku', [PeminjamanController::class, 'selectBuku'])->name('peminjaman.selectBuku');
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::post('/peminjaman/kembali/{id}', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');

        // 📚 Daftar Buku Dikembalikan
        Route::get('/peminjaman/dikembalikan', [PeminjamanController::class, 'dikembalikan'])->name('peminjaman.dikembalikan');
    });

// Siswa
Route::middleware(['auth', 'siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

        // 📚 Peminjaman Siswa
        Route::get('/buku', [PeminjamanController::class, 'bukuIndex'])->name('buku.index');
        Route::get('/buku/select', [PeminjamanController::class, 'selectBuku'])->name('buku.select');
        Route::get('/peminjaman/selectBuku', [PeminjamanController::class, 'selectBuku'])->name('peminjaman.selectBuku');
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::post('/peminjaman/kembali/{id}', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');

        // 📚 Daftar Buku Dikembalikan
        Route::get('/peminjaman/dikembalikan', [PeminjamanController::class, 'dikembalikan'])->name('peminjaman.dikembalikan');
    });

// Perpustakawan
Route::middleware(['auth', 'perpustakawan'])
    ->prefix('perpustakawan')
    ->name('perpustakawan.')
    ->group(function () {
        Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

        // CRUD penuh untuk perpustakawan
        Route::resource('buku', BukuController::class);
        Route::resource('siswa', SiswaController::class);
        Route::resource('peminjaman', PeminjamanController::class);
        Route::post('/peminjaman/{id}/approve', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::post('/peminjaman/{id}/reject', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
        Route::get('/peminjaman/{id}/perpanjang', [PeminjamanController::class, 'perpanjang'])->name('peminjaman.perpanjang');
        Route::post('/peminjaman/{id}/perpanjang', [PeminjamanController::class, 'perpanjangStore'])->name('peminjaman.perpanjang.store');
    });
