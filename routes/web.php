<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserManajemenController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\ProgramStudiController;
use App\Http\Controllers\CalonMahasiswaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PembayaranAdminController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\RegisterCalonMahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public Registration for Calon Mahasiswa
Route::get('/register-mahasiswa', [App\Http\Controllers\RegisterCalonMahasiswaController::class, 'create'])->name('register.mahasiswa');
Route::post('/register-mahasiswa', [App\Http\Controllers\RegisterCalonMahasiswaController::class, 'store'])->name('register.mahasiswa.store');
Route::get('/register-mahasiswa/success/{id}', [App\Http\Controllers\RegisterCalonMahasiswaController::class, 'success'])->name('register.mahasiswa.success');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Admin only routes
    Route::middleware('admin')->group(function () {
        // Route::get('user/export-xls', [UserManajemenController::class, 'exportExcel'])->name('user.export-xls');
        Route::resource('/user-manajemen', UserManajemenController::class);
        Route::resource('/fakultas', FakultasController::class);
        Route::resource('/prodi', ProgramStudiController::class);
        Route::resource('/pendaftaran', CalonMahasiswaController::class);
        Route::patch('/pendaftaran/{id}/status', [CalonMahasiswaController::class, 'updateStatus'])->name('pendaftaran.updateStatus');
        Route::resource('/pembayaran-admin', PembayaranAdminController::class);
        
        // Laporan routes
        Route::get('/laporan/pendaftaran', [LaporanController::class, 'pendaftaran'])->name('laporan.pendaftaran');
        Route::get('/laporan/pembayaran', [LaporanController::class, 'pembayaran'])->name('laporan.pembayaran');
        Route::get('/laporan/pendaftaran/print', [LaporanController::class, 'printPendaftaran'])->name('laporan.pendaftaran.print');
        Route::get('/laporan/pembayaran/print', [LaporanController::class, 'printPembayaran'])->name('laporan.pembayaran.print');
    });

    // User & Admin routes
    Route::middleware('user')->group(function () {
        Route::get('/mahasiswa/register', [RegisterCalonMahasiswaController::class, 'create'])->name('mahasiswa.register');
        Route::post('/mahasiswa/register', [RegisterCalonMahasiswaController::class, 'store'])->name('mahasiswa.register.store');
    });

    // Pembayaran routes for user (accessible by all authenticated users)
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');

    // Profile routes (all authenticated users)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.index');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
