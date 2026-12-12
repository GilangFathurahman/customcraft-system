<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesananCustomController;
use App\Http\Controllers\JadwalProduksiController;

// Halaman Awal & Autentikasi
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Registrasi Pelanggan Baru
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Rute Bersama (Bisa diakses Admin & Pelanggan yang login)
Route::middleware(['auth'])->group(function () {
    Route::get('/pesanan/{id}/invoice', [PesananCustomController::class, 'cetakInvoice'])->name('pesanan.invoice');
});

// Area Pelanggan
Route::middleware(['auth'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/dashboard', [PesananCustomController::class, 'indexPelanggan'])->name('dashboard');
    Route::get('/pesanan/baru', [PesananCustomController::class, 'create'])->name('pesanan.create');
    Route::post('/pesanan', [PesananCustomController::class, 'store'])->name('pesanan.store');
    Route::get('/pesanan/{id}/tracking', [PesananCustomController::class, 'trackingPelanggan'])->name('pesanan.tracking');

    // Rute Keputusan Penawaran Harga oleh Pelanggan
    Route::put('/pesanan/{id}/setujui', [PesananCustomController::class, 'setujuiPenawaran'])->name('pesanan.setujui');
    Route::put('/pesanan/{id}/batalkan', [PesananCustomController::class, 'batalkanPesanan'])->name('pesanan.batalkan');
});

// Area Admin & Produksi
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [PesananCustomController::class, 'indexAdmin'])->name('dashboard');
    Route::get('/pesanan/{id}/review', [PesananCustomController::class, 'review'])->name('pesanan.review');
    Route::put('/pesanan/{id}/konfirmasi', [PesananCustomController::class, 'konfirmasiPesanan'])->name('pesanan.konfirmasi');
    Route::put('/pesanan/{id}/penyesuaian', [PesananCustomController::class, 'penyesuaianPesanan'])->name('pesanan.penyesuaian');
    Route::delete('/pesanan/{id}', [PesananCustomController::class, 'destroy'])->name('pesanan.destroy');
    
    // Kelola Jadwal Produksi & Work Order
    Route::get('/jadwal', [JadwalProduksiController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal/{id_pesanan}/generate', [JadwalProduksiController::class, 'generateJadwal'])->name('jadwal.generate');
    Route::put('/jadwal/{id}/update-status', [JadwalProduksiController::class, 'updateStatus'])->name('jadwal.update');
});

// Rute Akses Gambar Storage di Server Produksi
Route::get('/storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return Response::file($filePath);
})->where('path', '.*');