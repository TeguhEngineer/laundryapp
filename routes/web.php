<?php

use App\Http\Controllers\DataKasirController;
use App\Http\Controllers\DataPelangganController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananDanPaketController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes(['register' => false]);

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/dataKasir', [DataKasirController::class, 'index']);
Route::resource('/pelanggan', DataPelangganController::class);

Route::get('/layanan&paket', [LayananDanPaketController::class, 'index']);

Route::post('/create-layanan', [LayananDanPaketController::class, 'storeLayanan']);
Route::delete('/delete-layanan/{id}', [LayananDanPaketController::class, 'deleteLayanan']);

Route::post('/create-paket', [LayananDanPaketController::class, 'storePaket']);
Route::delete('/delete-paket/{id}', [LayananDanPaketController::class, 'deletePaket']);

Route::get('/transaksi', [TransaksiController::class, 'index']);
Route::post('/create-transaksi', [TransaksiController::class, 'transaksi'])->name('transaksi.store');
// Route::get('/layanan&paket', [LayananDanPaketController::class, 'layanan'])->name('data.layanan');

