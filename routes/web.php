<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutentikasiController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\AkunKasirController;


// HALAMAN UTAMA
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('masuk');
    }

    return redirect()->route('home');
});

// BERANDA / PENGALIH SESUAI PERAN
Route::get('/home', function () {
    $pengguna = auth()->user();

    if ($pengguna->peran === 'admin') {
        return redirect()->route('admin.barang.index');
    }

    return redirect()->route('kasir.beranda');
})->middleware('auth')->name('home');

// LOGIN DAN DAFTAR
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AutentikasiController::class, 'tampilkanMasuk'])->name('masuk');
    Route::post('/masuk', [AutentikasiController::class, 'masuk'])->name('masuk.proses');

    Route::get('/daftar', [AutentikasiController::class, 'tampilkanDaftar'])->name('daftar');
    Route::post('/daftar', [AutentikasiController::class, 'daftar'])->name('daftar.proses');
});

// KELUAR
Route::post('/keluar', [AutentikasiController::class, 'keluar'])
    ->middleware('auth')
    ->name('keluar');

// HALAMAN KASIR
Route::middleware(['auth', 'peran:kasir,admin'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {
        Route::get('/', [KasirController::class, 'beranda'])->name('beranda');
        Route::post('/bayar', [KasirController::class, 'bayar'])->name('bayar');
        Route::get('/struk/{transaksi}', [KasirController::class, 'struk'])->name('struk');
    });

// HALAMAN ADMIN
Route::middleware(['auth', 'peran:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // BARANG
        Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
        Route::post('/barang', [BarangController::class, 'simpan'])->name('barang.simpan');
        Route::put('/barang/{barang}', [BarangController::class, 'ubah'])->name('barang.ubah');
        Route::delete('/barang/{barang}', [BarangController::class, 'hapus'])->name('barang.hapus');
        Route::patch('/barang/{barang}/isi-ulang', [BarangController::class, 'isiUlang'])->name('barang.isi_ulang');

        // LAPORAN
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

        // AKUN KASIR
        Route::get('/akun_kasir', [AkunKasirController::class, 'index'])->name('akun.index');
        Route::post('/akun_kasir', [AkunKasirController::class, 'simpan'])->name('akun.simpan');
        Route::patch('/akun_kasir/{pengguna}/status', [AkunKasirController::class, 'ubahStatus'])->name('akun.status');
        Route::post('/akun_kasir/{pengguna}/reset-sandi', [AkunKasirController::class, 'resetSandi'])->name('akun.reset');
        Route::delete('/akun_kasir/{pengguna}', [AkunKasirController::class, 'hapus'])->name('akun.hapus');
    });