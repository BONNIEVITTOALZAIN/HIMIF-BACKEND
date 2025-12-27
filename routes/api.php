<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\ProgramKerjaController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\MediaKegiatanController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ProfilOrganisasiController;
use App\Http\Controllers\PembayaranKasController;
use App\Http\Controllers\BuktiPembayaranController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VerifikasiKasController;
use Illuminate\Support\Facades\Route;

//
// =====================
// AUTH
// =====================
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
});

//
// =====================
// USER (ADMIN)
// =====================
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::post('/users/{id}', [UserController::class, 'update']); // UPDATE
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
});

//
// =====================
// ANGGOTA (ADMIN)
// =====================
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/anggota', [AnggotaController::class, 'index']);
    Route::post('/anggota', [AnggotaController::class, 'store']);
    Route::get('/anggota/{id}', [AnggotaController::class, 'show']);
    Route::post('/anggota/{id}', [AnggotaController::class, 'update']); // UPDATE
    Route::delete('/anggota/{id}', [AnggotaController::class, 'destroy']);
});

//
// =====================
// DIVISI (ADMIN)
// =====================
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/divisi', [DivisiController::class, 'index']);
    Route::post('/divisi', [DivisiController::class, 'store']);
    Route::post('/divisi/{id}', [DivisiController::class, 'update']); // UPDATE
    Route::delete('/divisi/{id}', [DivisiController::class, 'destroy']);
});

//
// =====================
// PROGRAM KERJA (ADMIN, PENGURUS)
// =====================
Route::middleware(['auth:sanctum', 'role:admin,pengurus'])->group(function () {
    Route::get('/program-kerja', [ProgramKerjaController::class, 'index']);
    Route::post('/program-kerja', [ProgramKerjaController::class, 'store']);
    Route::get('/program-kerja/{id}', [ProgramKerjaController::class, 'show']);
    Route::post('/program-kerja/{id}', [ProgramKerjaController::class, 'update']); // UPDATE
    Route::delete('/program-kerja/{id}', [ProgramKerjaController::class, 'destroy']);
});

//
// =====================
// KEGIATAN (ADMIN, PENGURUS)
// =====================
Route::middleware(['auth:sanctum', 'role:admin,pengurus'])->group(function () {
    Route::get('/kegiatan', [KegiatanController::class, 'index']);
    Route::post('/kegiatan', [KegiatanController::class, 'store']);
    Route::get('/kegiatan/{id}', [KegiatanController::class, 'show']);
    Route::post('/kegiatan/{id}', [KegiatanController::class, 'update']); // UPDATE
    Route::delete('/kegiatan/{id}', [KegiatanController::class, 'destroy']);
});

//
// =====================
// MEDIA KEGIATAN (ADMIN, PENGURUS)
// =====================
Route::middleware(['auth:sanctum', 'role:admin,pengurus'])->group(function () {
    Route::get('/media-kegiatan', [MediaKegiatanController::class, 'index']);
    Route::post('/media-kegiatan', [MediaKegiatanController::class, 'store']);
    Route::post('/media-kegiatan/{id}', [MediaKegiatanController::class, 'update']); // UPDATE
    Route::delete('/media-kegiatan/{id}', [MediaKegiatanController::class, 'destroy']);
});

//
// =====================
// BERITA (ADMIN, PENGURUS)
// =====================
Route::middleware(['auth:sanctum', 'role:admin,pengurus'])->group(function () {
    Route::get('/berita', [BeritaController::class, 'index']);
    Route::post('/berita', [BeritaController::class, 'store']);
    Route::get('/berita/{id}', [BeritaController::class, 'show']);
    Route::post('/berita/{id}', [BeritaController::class, 'update']); // UPDATE
    Route::delete('/berita/{id}', [BeritaController::class, 'destroy']);
});

//
// =====================
// PROFIL ORGANISASI (ADMIN, PENGURUS)
// =====================
Route::middleware(['auth:sanctum', 'role:admin,pengurus'])->group(function () {
    Route::get('/profil-organisasi', [ProfilOrganisasiController::class, 'index']);
    Route::post('/profil-organisasi', [ProfilOrganisasiController::class, 'store']);
    Route::post('/profil-organisasi/{id}', [ProfilOrganisasiController::class, 'update']); // UPDATE
    Route::delete('/profil-organisasi/{id}', [ProfilOrganisasiController::class, 'destroy']);
});

//
// =====================
// PEMBAYARAN KAS (ANGGOTA)
// =====================
Route::middleware(['auth:sanctum', 'role:anggota'])->group(function () {
    Route::get('/pembayaran-kas', [PembayaranKasController::class, 'index']);
    Route::post('/pembayaran-kas', [PembayaranKasController::class, 'store']);
    Route::get('/pembayaran-kas/{id}', [PembayaranKasController::class, 'show']);
    Route::post('/pembayaran-kas/{id}', [PembayaranKasController::class, 'update']); // UPDATE
    Route::delete('/pembayaran-kas/{id}', [PembayaranKasController::class, 'destroy']);
});

//
// =====================
// BUKTI PEMBAYARAN (ANGGOTA)
// =====================
Route::middleware(['auth:sanctum', 'role:anggota'])->group(function () {
    Route::get('/bukti-pembayaran', [BuktiPembayaranController::class, 'index']);
    Route::post('/bukti-pembayaran', [BuktiPembayaranController::class, 'store']);
    Route::post('/bukti-pembayaran/{id}', [BuktiPembayaranController::class, 'update']); // UPDATE
    Route::delete('/bukti-pembayaran/{id}', [BuktiPembayaranController::class, 'destroy']);
});

//
// =====================
// VERIFIKASI KAS (BENDAHARA)
// =====================
Route::middleware(['auth:sanctum', 'role:bendahara'])->group(function () {
    Route::get('/verifikasi-kas', [VerifikasiKasController::class, 'index']);
    Route::post('/verifikasi-kas/{id}', [VerifikasiKasController::class, 'store']);
    Route::post('/verifikasi-kas/update/{id}', [VerifikasiKasController::class, 'update']); // UPDATE
    Route::delete('/verifikasi-kas/{id}', [VerifikasiKasController::class, 'destroy']);
});
