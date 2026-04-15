<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\SettingsController;

// Route untuk publik (belum login)
Route::get('/', [LandingPageController::class, 'index'])->name('landing');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Route yang memerlukan autentikasi
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/', [DashboardController::class, 'index'])->name('home');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Pengaturan
    Route::get('/settings/password', [SettingsController::class, 'showPasswordForm'])->name('settings.password');
    Route::post('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.update-password');

    // Data Master - Siswa
    Route::get('/siswa/search/cari', [SiswaController::class, 'search'])->name('siswa.search');
    Route::get('/siswa/export', [SiswaController::class, 'export'])->name('siswa.export');
    Route::resource('siswa', SiswaController::class);

    // Data Master - Guru
    Route::get('/guru/search/cari', [GuruController::class, 'search'])->name('guru.search');
    Route::get('/guru/export', [GuruController::class, 'export'])->name('guru.export');
    Route::resource('guru', GuruController::class);

    // Data Master - Kelas
    Route::get('/kelas/export', [KelasController::class, 'export'])->name('kelas.export');
    Route::resource('kelas', KelasController::class);

    // Data Master - Mapel
    Route::resource('mapel', MapelController::class);

    // Absensi
    Route::get('/absensi/create', [AbsensiController::class, 'create'])->name('absensi.create');
    Route::get('/absensi/siswa', [AbsensiController::class, 'getSiswaByKelas'])->name('absensi.siswa');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi/notifikasi/halaman', [AbsensiController::class, 'showNotifikasi'])->name('absensi.notifikasi');
    Route::post('/absensi/notifikasi/wa', [AbsensiController::class, 'generateWaMessage'])->name('absensi.notifikasi-wa');
    Route::get('/absensi/export/form', [AbsensiController::class, 'showExportForm'])->name('absensi.export-form');
    Route::post('/absensi/export/pdf', [AbsensiController::class, 'exportPdf'])->name('absensi.export-pdf');
    Route::get('/absensi/{absensi}/edit', [AbsensiController::class, 'edit'])->name('absensi.edit');
    Route::put('/absensi/{absensi}', [AbsensiController::class, 'update'])->name('absensi.update');
    Route::delete('/absensi/{absensi}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
    Route::get('/absensi/filter', [AbsensiController::class, 'filter'])->name('absensi.filter');

    // Laporan
    Route::get('/laporan/rekap-absensi', [LaporanController::class, 'rekapAbsensi'])->name('laporan.rekap');
    Route::get('/laporan/per-siswa', [LaporanController::class, 'rekapPerSiswa'])->name('laporan.per-siswa');
    Route::get('/laporan/per-kelas', [LaporanController::class, 'rekapPerKelas'])->name('laporan.per-kelas');
    Route::get('/laporan/laporan-absensi', [LaporanController::class, 'laporanAbsensi'])->name('laporan.absensi');
    Route::get('/laporan/generate', [LaporanController::class, 'generateLaporan'])->name('laporan.generate');

    // User Management (hanya untuk admin)
    Route::middleware('admin')->group(function () {
        Route::resource('user', UserController::class);
    });
});
