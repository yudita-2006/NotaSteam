<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;
use App\Http\Controllers\Kasir\TransaksiController;
use App\Http\Controllers\Owner\AkunController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\JenisLayananController;
use App\Http\Controllers\Owner\LaporanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — NotaSteam
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isOwner()
            ? redirect()->route('owner.dashboard')
            : redirect()->route('kasir.dashboard');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {
        Route::get('/', [KasirDashboardController::class, 'index'])->name('dashboard');

        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/baru', [TransaksiController::class, 'create'])->name('transaksi.create');
        Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
        Route::get('/transaksi/{transaksi}/pembayaran', [TransaksiController::class, 'pembayaran'])->name('transaksi.pembayaran');
        Route::post('/transaksi/{transaksi}/pembayaran/tunai', [TransaksiController::class, 'bayarTunai'])->name('transaksi.bayar-tunai');
        Route::post('/transaksi/{transaksi}/pembayaran/digital', [TransaksiController::class, 'pilihDigital'])->name('transaksi.pilih-digital');
        Route::post('/transaksi/{transaksi}/verifikasi', [TransaksiController::class, 'verifikasi'])->name('transaksi.verifikasi');
        Route::get('/transaksi/{transaksi}/lunas', [TransaksiController::class, 'lunas'])->name('transaksi.lunas');
        Route::get('/transaksi/{transaksi}/nota', [TransaksiController::class, 'nota'])->name('transaksi.nota');
    });

Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::get('/', [OwnerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::delete('/laporan/transaksi/{transaksi}', [LaporanController::class, 'destroy'])
            ->name('laporan.destroy');

        Route::get('/jenis-layanan', [JenisLayananController::class, 'index'])->name('jenis-layanan.index');
        Route::get('/jenis-layanan/create', [JenisLayananController::class, 'create'])->name('jenis-layanan.create');
        Route::post('/jenis-layanan', [JenisLayananController::class, 'store'])->name('jenis-layanan.store');
        Route::get('/jenis-layanan/{jenisMotor}/edit', [JenisLayananController::class, 'edit'])->name('jenis-layanan.edit');
        Route::put('/jenis-layanan/{jenisMotor}', [JenisLayananController::class, 'update'])->name('jenis-layanan.update');
        Route::patch('/jenis-layanan/{jenisMotor}/status', [JenisLayananController::class, 'toggleStatus'])->name('jenis-layanan.status');

        Route::get('/akun', [AkunController::class, 'edit'])->name('akun.edit');
        Route::put('/akun', [AkunController::class, 'update'])->name('akun.update');
    });
