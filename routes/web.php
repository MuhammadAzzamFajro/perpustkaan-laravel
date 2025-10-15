<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Livewire\HomeComponent;
use Illuminate\Support\Facades\Route;

// =============== AUTH ROUTE ===============
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('login', [AuthController::class, 'proseslogin']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

// =============== HOME (SETELAH LOGIN) ===============
Route::middleware('auth')->group(function () {
    Route::get('/', HomeComponent::class)->name('home');
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');
});

// =============== ADMIN ROUTES ===============
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    Route::prefix('books')->name('books.')->group(function () {
        Route::get('/', [BookController::class, 'index'])->name('index');          // List Buku
        Route::get('/create', [BookController::class, 'create'])->name('create'); // Form Tambah
        Route::post('/', [BookController::class, 'store'])->name('store');        // Simpan Buku
        Route::get('/{id}/edit', [BookController::class, 'edit'])->name('edit');  // Form Edit
        Route::put('/{id}', [BookController::class, 'update'])->name('update');   // Update Buku
        Route::delete('/{id}', [BookController::class, 'destroy'])->name('destroy'); // Hapus Buku
    });
});


// =============== GURU ROUTES ===============
Route::middleware(['auth', 'guru'])->prefix('guru')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('guru.dashboard');
});

// =============== SISWA ROUTES ===============
Route::middleware(['auth', 'siswa'])->prefix('siswa')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('siswa.dashboard');
});
