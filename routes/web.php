<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN & REGISTER)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| DASHBOARD BERDASARKAN ROLE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:admin'])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'index'])
        ->name('dashboard.admin');
});

Route::middleware(['auth','role:petugas'])->group(function () {
    Route::get('/dashboard/petugas', [DashboardController::class, 'index'])
        ->name('dashboard.petugas');
});

Route::middleware(['auth','role:peminjam'])->group(function () {
    Route::get('/dashboard/peminjam', [DashboardController::class, 'index'])
        ->name('dashboard.peminjam');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | BUKU
    |--------------------------------------------------------------------------
    */

    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');

    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
        Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
        Route::get('/buku/{buku}/edit', [BukuController::class, 'edit'])->name('buku.edit');
        Route::put('/buku/{buku}', [BukuController::class, 'update'])->name('buku.update');
        Route::delete('/buku/{buku}', [BukuController::class, 'destroy'])->name('buku.destroy');

        Route::resource('kategori', KategoriController::class);
    });

    Route::get('/buku/{buku}', [BukuController::class, 'show'])->name('buku.show');

    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
    Route::get('/peminjaman/{peminjaman}/print', [PeminjamanController::class, 'print'])->name('peminjaman.print');

    // Admin & Petugas
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/admin/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/admin/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::post('/peminjaman/{peminjaman}/return', [PeminjamanController::class, 'returnBook'])->name('peminjaman.return');
        Route::post('/peminjaman/{peminjaman}/approve-borrow', [PeminjamanController::class, 'approveBorrow'])->name('peminjaman.approveBorrow');
        Route::post('/peminjaman/{peminjaman}/reject-borrow', [PeminjamanController::class, 'rejectBorrow'])->name('peminjaman.rejectBorrow');
        Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    });

    // Peminjam
    Route::middleware('role:peminjam')->group(function () {
        Route::get('/pinjam/create', [PeminjamanController::class, 'createUser'])->name('peminjaman.create.user');
        Route::post('/pinjam', [PeminjamanController::class, 'storeUser'])->name('peminjaman.store.user');
        Route::post('/peminjaman/{peminjaman}/request-return', [PeminjamanController::class, 'requestReturnUser'])->name('peminjaman.requestReturnUser');
    });

    /*
    |--------------------------------------------------------------------------
    | KOLEKSI & ULASAN
    |--------------------------------------------------------------------------
    */

    Route::get('/koleksi', [KoleksiController::class, 'index'])->name('koleksi.index');
    Route::post('/koleksi', [KoleksiController::class, 'store'])->name('koleksi.store');
    Route::delete('/koleksi/{koleksi}', [KoleksiController::class, 'destroy'])->name('koleksi.destroy');

    Route::post('/buku/{buku}/ulasan', [KoleksiController::class, 'storeUlasan'])->name('ulasan.store');
    Route::delete('/ulasan/{ulasan}', [KoleksiController::class, 'destroyUlasan'])->name('ulasan.destroy');

    /*
    |--------------------------------------------------------------------------
    | LAPORAN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,petugas')->prefix('laporan')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/peminjaman', [LaporanController::class, 'peminjaman'])->name('laporan.peminjaman');
        Route::get('/buku', [LaporanController::class, 'buku'])->name('laporan.buku');
        Route::get('/user', [LaporanController::class, 'user'])->name('laporan.user');
        Route::get('/export/peminjaman', [LaporanController::class, 'exportPeminjaman'])->name('laporan.export.peminjaman');
        Route::get('/export/buku', [LaporanController::class, 'exportBuku'])->name('laporan.export.buku');
        Route::get('/export/user', [LaporanController::class, 'exportUser'])->name('laporan.export.user');
    });

    /*
    |--------------------------------------------------------------------------
    | USER MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

});