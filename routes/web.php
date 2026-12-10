<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EskulSeniController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelanggaranController;
use App\Http\Controllers\RayonController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Guest auth routes (Phase 1 & 2 Stories)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Public parent summary & PDF download via secure token (for WhatsApp & Email link)
Route::get('/laporan-publik/{token}', [LaporanController::class, 'publicReport'])->name('laporan.publik');
Route::get('/laporan-publik/{token}/pdf', [LaporanController::class, 'publicDownloadPdf'])->name('laporan.publik.pdf');

// Authenticated routes (Admin & Pembimbing Rayon)
Route::middleware(['auth', 'role:admin,pembimbing'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Phase 3 Story: Dashboard Utama Desktop
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Phase 2 Objective / Phase 4 Story: Master Data Rayon & Data Siswa Rayon
    Route::get('/rayon', [RayonController::class, 'index'])->name('rayon.index');
    Route::post('/rayon', [RayonController::class, 'store'])->name('rayon.store');
    Route::put('/rayon/{rayon}', [RayonController::class, 'update'])->name('rayon.update');
    Route::delete('/rayon/{rayon}', [RayonController::class, 'destroy'])->name('rayon.destroy');

    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('/siswa/{siswa}', [SiswaController::class, 'show'])->name('siswa.show');
    Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

    // Phase 5 Story: Input Pelanggaran
    Route::get('/pelanggaran', [PelanggaranController::class, 'index'])->name('pelanggaran.index');
    Route::post('/pelanggaran', [PelanggaranController::class, 'store'])->name('pelanggaran.store');
    Route::get('/pelanggaran/{laporan}/bukti', [PelanggaranController::class, 'bukti'])->name('pelanggaran.bukti');
    Route::delete('/pelanggaran/{laporan}', [PelanggaranController::class, 'destroy'])->name('pelanggaran.destroy');
    Route::post('/jenis-pelanggaran', [PelanggaranController::class, 'storeJenis'])->name('jenis-pelanggaran.store');

    // Phase 6 Story: Input Eskul & Seni Budaya
    Route::get('/kegiatan', [EskulSeniController::class, 'index'])->name('kegiatan.index');
    Route::post('/kegiatan/eskul/presensi', [EskulSeniController::class, 'storeEskulBatch'])->name('kegiatan.eskul.presensi');
    Route::post('/kegiatan/seni/presensi', [EskulSeniController::class, 'storeSeniBatch'])->name('kegiatan.seni.presensi');
    Route::post('/kegiatan/eskul/master', [EskulSeniController::class, 'storeEskulMaster'])->name('kegiatan.eskul.master');
    Route::post('/kegiatan/seni/master', [EskulSeniController::class, 'storeSeniMaster'])->name('kegiatan.seni.master');
    Route::delete('/kegiatan/eskul/presensi/{presensi}', [EskulSeniController::class, 'destroyEskulPresensi'])->name('kegiatan.eskul.destroy');
Route::get('/kegiatan/eskul/presensi/{presensi}/pdf', [EskulSeniController::class, 'downloadEskulAbsencePdf'])->name('kegiatan.eskul.pdf');
    Route::delete('/kegiatan/seni/presensi/{presensi}', [EskulSeniController::class, 'destroySeniPresensi'])->name('kegiatan.seni.destroy');

    // Phase 7 Story: Rekap Laporan Orang Tua (PDF & WhatsApp/Email)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('/laporan/generate/{siswa}', [LaporanController::class, 'generatePdf'])->name('laporan.generate');
    Route::post('/laporan/generate-batch', [LaporanController::class, 'generateBatch'])->name('laporan.generate.batch');
    Route::get('/laporan/{laporan}/pdf', [LaporanController::class, 'downloadPdf'])->name('laporan.download');
    Route::post('/laporan/{laporan}/kirim', [LaporanController::class, 'send'])->name('laporan.send');

    // Phase 8 Story: Pengaturan — Desktop
    Route::get('/pengaturan', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/pengaturan/profil', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/pengaturan/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::put('/pengaturan/sistem', [SettingsController::class, 'updateSystem'])->name('settings.system');

    // Phase 1 Objective: Manajemen User (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    });
});
