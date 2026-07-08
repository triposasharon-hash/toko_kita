<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\Api\ProdukApiController;
use App\Http\Controllers\PeminjamanController;

/*
|--------------------------------------------------------------------------
| Halaman Awal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/buku');
});

/*
|--------------------------------------------------------------------------
| Login & Logout
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Mahasiswa
|--------------------------------------------------------------------------
*/

Route::get('/mhsiswa', [MahasiswaController::class, 'index']);
Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'show']);
Route::get('/data-mahasiswa', [MahasiswaController::class, 'data']);

/*
|--------------------------------------------------------------------------
| Tentang
|--------------------------------------------------------------------------
*/

Route::get('/tentang', [TentangController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Buku - Bisa Dilihat Semua Orang
|--------------------------------------------------------------------------
*/

Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');

/*
|--------------------------------------------------------------------------
| Buku - Khusus Pustakawan
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pustakawan'])->group(function () {

    Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
    Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
    Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/{id}', [BukuController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');

    Route::get('/buku/pdf', [BukuController::class, 'exportPdf'])
        ->name('buku.pdf');
});

/*
|--------------------------------------------------------------------------
| Produk - Bisa Dilihat Semua Orang
|--------------------------------------------------------------------------
*/

Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');

/*
|--------------------------------------------------------------------------
| Customer Produk (TANPA EDIT & HAPUS)
|--------------------------------------------------------------------------
*/

Route::get('/customer-produk', [ProdukController::class, 'customer'])
    ->name('customer.produk');

/*
|--------------------------------------------------------------------------
| Produk - Khusus Admin Produk
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin_produk'])->group(function () {

    Route::get('/produk/create', [ProdukController::class, 'create'])
        ->name('produk.create');

    Route::post('/produk', [ProdukController::class, 'store'])
        ->name('produk.store');

    Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])
        ->name('produk.edit');

    Route::put('/produk/{id}', [ProdukController::class, 'update'])
        ->name('produk.update');

    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])
        ->name('produk.destroy');

    Route::get('/produk/cetak-pdf', [ProdukController::class, 'cetakPdf']);
});

/*
|--------------------------------------------------------------------------
| Peminjaman Buku - Anggota
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/peminjaman', [PeminjamanController::class, 'index'])
        ->name('peminjaman.index');

    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])
        ->name('peminjaman.create');

    Route::post('/peminjaman', [PeminjamanController::class, 'store'])
        ->name('peminjaman.store');

});

/*
|--------------------------------------------------------------------------
| Peminjaman Buku - Khusus Pustakawan
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pustakawan'])->group(function () {

    Route::get('/admin/peminjaman', [PeminjamanController::class, 'adminIndex'])
        ->name('admin.peminjaman');

    Route::put('/admin/peminjaman/{id}', [PeminjamanController::class, 'updateStatus'])
        ->name('admin.peminjaman.update');

});