<?php

use App\Http\Controllers\BuyerController;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

// Seller Pages (Ruang Penjual)
Route::get('/', [SellerController::class, 'dashboard'])->name('dashboard');
Route::get('/dashboard', [SellerController::class, 'dashboard']);

Route::get('/produk', [SellerController::class, 'produk'])->name('produk');
Route::post('/produk/simpan', [SellerController::class, 'saveProduk'])->name('produk.simpan');

Route::get('/analitik', [SellerController::class, 'analitik'])->name('analitik');

Route::get('/pesanan', [SellerController::class, 'pesanan'])->name('pesanan');
Route::post('/pesanan/{id}/verifikasi', [SellerController::class, 'verifikasiPesanan'])->name('pesanan.verifikasi');
Route::get('/pesanan/{id}/download-bukti', [SellerController::class, 'downloadBukti'])->name('pesanan.download.bukti');
Route::post('/pesanan/pos', [SellerController::class, 'storePosOrder'])->name('pesanan.pos');
Route::get('/pesanan/ekspor', [SellerController::class, 'exportPesanan'])->name('pesanan.ekspor');

// Buyer Pages (Etalase / Katalog Pembeli)
Route::get('/katalog', [BuyerController::class, 'katalog'])->name('katalog');
Route::post('/katalog/keranjang', [BuyerController::class, 'saveCart'])->name('katalog.keranjang');

Route::get('/pesanan-pembeli', [BuyerController::class, 'ringkasan'])->name('pesanan.pembeli');
Route::post('/pesanan-pembeli/checkout', [BuyerController::class, 'checkout'])->name('pesanan.checkout');

Route::get('/pembayaran-pembeli', [BuyerController::class, 'pembayaran'])->name('pembayaran.pembeli');
Route::post('/pembayaran-pembeli/{id}/upload-bukti', [BuyerController::class, 'uploadBukti'])->name('pembayaran.upload');

Route::get('/lacak-tiket', [BuyerController::class, 'lacakTiket'])->name('lacak.tiket');
Route::post('/pesanan-pembeli/{id}/selesai', [BuyerController::class, 'selesaiPesanan'])->name('pesanan.pembeli.selesai');
Route::post('/pesanan-pembeli/{id}/batal', [BuyerController::class, 'batalPesanan'])->name('pesanan.pembeli.batal');
