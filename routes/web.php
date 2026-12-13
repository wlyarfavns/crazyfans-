<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LamaranController;
use App\Http\Controllers\Admin\LogChatController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\PengetahuanController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DesainController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KarirController;
use App\Http\Controllers\PesananPublikController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [HomeController::class, 'katalog'])->name('produk.index');
Route::get('/produk/{slug}', [HomeController::class, 'detailProduk'])->name('produk.show');
Route::get('/cara-order', [HomeController::class, 'caraOrder'])->name('cara-order');
Route::get('/sablon', [HomeController::class, 'sablon'])->name('sablon.index');
Route::get('/karir', [KarirController::class, 'index'])->name('karir.index');
Route::get('/karir/{slug}/lamar', [KarirController::class, 'lamar'])->name('karir.lamar');
Route::post('/karir/{slug}/lamar', [KarirController::class, 'submit'])->middleware('throttle:15,1')->name('karir.lamar.submit');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/hubungi-kami', [HomeController::class, 'hubungi'])->name('hubungi');

Route::get('/desain', [DesainController::class, 'index'])->name('desain.index');
Route::post('/desain/simpan', [DesainController::class, 'simpan'])->middleware('throttle:30,1')->name('desain.simpan');
Route::post('/desain/upload-aset', [DesainController::class, 'uploadAset'])->middleware('throttle:20,1')->name('desain.upload');

Route::get('/pesan', [PesananPublikController::class, 'create'])->name('pesan.create');
Route::post('/pesan', [PesananPublikController::class, 'store'])->middleware('throttle:15,1')->name('pesan.store');
Route::get('/pesan/sukses/{kode}', [PesananPublikController::class, 'sukses'])->name('pesan.sukses');

Route::get('/lacak/{kode?}', [PesananPublikController::class, 'lacak'])->middleware('throttle:30,1')->name('lacak');

Route::post('/api/chat', [ChatController::class, 'send'])->middleware('throttle:25,1')->name('api.chat');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/tambah', [PesananController::class, 'create'])->name('pesanan.create');
        Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
        Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
        Route::put('/pesanan/{pesanan}', [PesananController::class, 'update'])->name('pesanan.update');
        Route::post('/pesanan/{pesanan}/pembayaran', [PesananController::class, 'catatPembayaran'])->name('pesanan.pembayaran');
        Route::post('/pesanan/{pesanan}/tahap', [PesananController::class, 'ubahTahap'])->name('pesanan.tahap');
        Route::post('/pesanan/{pesanan}/batalkan', [PesananController::class, 'batalkan'])->name('pesanan.batalkan');

        Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
        Route::put('/pelanggan/{pelanggan}', [PelangganController::class, 'update'])->name('pelanggan.update');

        Route::get('/pengetahuan', [PengetahuanController::class, 'index'])->name('pengetahuan.index');
        Route::post('/pengetahuan', [PengetahuanController::class, 'store'])->name('pengetahuan.store');
        Route::put('/pengetahuan/{pengetahuan}', [PengetahuanController::class, 'update'])->name('pengetahuan.update');
        Route::delete('/pengetahuan/{pengetahuan}', [PengetahuanController::class, 'destroy'])->name('pengetahuan.destroy');
        Route::post('/pengetahuan/reindex', [PengetahuanController::class, 'reindex'])->name('pengetahuan.reindex');

        Route::get('/log-chat', [LogChatController::class, 'index'])->name('log-chat.index');

        Route::get('/lamaran', [LamaranController::class, 'index'])->name('lamaran.index');
        Route::put('/lamaran/{lamaran}/status', [LamaranController::class, 'updateStatus'])->name('lamaran.status');
        Route::delete('/lamaran/{lamaran}', [LamaranController::class, 'destroy'])->name('lamaran.destroy');

        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('/pengaturan/toko', [PengaturanController::class, 'updateToko'])->name('pengaturan.toko');
        Route::post('/pengaturan/produk', [PengaturanController::class, 'storeProduk'])->name('pengaturan.produk.store');
        Route::put('/pengaturan/produk/{produk}', [PengaturanController::class, 'updateProduk'])->name('pengaturan.produk.update');
        Route::delete('/pengaturan/produk/{produk}', [PengaturanController::class, 'destroyProduk'])->name('pengaturan.produk.destroy');
        Route::post('/pengaturan/clipart', [PengaturanController::class, 'storeClipart'])->name('pengaturan.clipart.store');
        Route::delete('/pengaturan/clipart/{clipart}', [PengaturanController::class, 'destroyClipart'])->name('pengaturan.clipart.destroy');
        Route::put('/pengaturan/tahapan/{tahapan}', [PengaturanController::class, 'updateTahapan'])->name('pengaturan.tahapan.update');
    });
});
