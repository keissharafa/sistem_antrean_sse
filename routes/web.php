<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('guest');
});

use App\Http\Controllers\AntrianController;

Route::get('/guest', [AntrianController::class, 'guest'])->name('guest');
Route::post('/guest/daftar', [AntrianController::class, 'daftar'])->name('guest.daftar');
Route::get('/guest/nomor/{id}', [AntrianController::class, 'nomor'])->name('guest.nomor');

Route::get('/admin', [AntrianController::class, 'admin'])->name('admin');
Route::get('/admin/riwayat', [AntrianController::class, 'riwayat'])->name('admin.riwayat');
Route::post('/admin/riwayat/batal/{id}', [AntrianController::class, 'batalkan'])->name('admin.riwayat.batal');
Route::get('/admin/statistik', [AntrianController::class, 'statistik'])->name('admin.statistik');

Route::post('/admin/panggil-berikutnya', [AntrianController::class, 'panggilBerikutnya'])
    ->name('admin.panggilBerikutnya');
Route::post('/admin/terlambat/{id}', [AntrianController::class, 'tandaiTerlambat'])
    ->name('admin.terlambat');
Route::post('/admin/panggil-terlambat/{id}', [AntrianController::class, 'panggilTerlambat'])
    ->name('admin.panggilTerlambat');

    Route::get('/papan', [AntrianController::class, 'papan'])->name('papan');

    Route::get('/sse/antrian', [AntrianController::class, 'stream'])->name('sse.antrian');