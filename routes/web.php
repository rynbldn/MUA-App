<?php

use App\Http\Controllers\BackupController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\KategoriPengeluaranController;
use App\Http\Controllers\KlienController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PengeluaranController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store']);
});

// Invoice untuk Klien: dibuka lewat link rahasia, tanpa login.
Route::get('/i/{token}', [InvoiceController::class, 'show'])->name('invoice.show');
Route::get('/i/{token}/pdf', [InvoiceController::class, 'pdf'])->name('invoice.pdf');

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', BerandaController::class)->name('beranda');

    Route::resource('klien', KlienController::class)->parameters(['klien' => 'klien']);
    Route::resource('layanan', LayananController::class)->except('show')->parameters(['layanan' => 'layanan']);

    Route::resource('booking', BookingController::class);
    Route::get('/booking/{booking}/pindah-jadwal', [BookingController::class, 'pindahJadwalForm'])->name('booking.pindah-jadwal');
    Route::post('/booking/{booking}/pindah-jadwal', [BookingController::class, 'pindahJadwal']);
    Route::get('/booking/{booking}/batal', [BookingController::class, 'batalForm'])->name('booking.batal');
    Route::post('/booking/{booking}/batal', [BookingController::class, 'batal']);

    Route::get('/booking/{booking}/pembayaran/baru', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/booking/{booking}/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::delete('/pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');
    Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])->name('pembayaran.bukti');

    Route::resource('pengeluaran', PengeluaranController::class)->except('show')->parameters(['pengeluaran' => 'pengeluaran']);
    Route::resource('kategori-pengeluaran', KategoriPengeluaranController::class)->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['kategori-pengeluaran' => 'kategori']);

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');

    Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

    Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
    Route::post('/backup', [BackupController::class, 'store'])->name('backup.store');
    Route::get('/backup/unduh/{nama}', [BackupController::class, 'unduh'])->name('backup.unduh');
});
