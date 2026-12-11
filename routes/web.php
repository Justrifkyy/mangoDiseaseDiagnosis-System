<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GejalaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\PenyakitController;
use App\Http\Controllers\ProbabilitasController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\RuleController;
use App\Http\Controllers\SolusiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik (Petani & Pengunjung — Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Analisis Penyakit (Form Pertanyaan Gejala & Hasil Diagnosis)
Route::get('/analisis', [KonsultasiController::class, 'index'])->name('konsultasi.index');
Route::post('/analisis/proses', [KonsultasiController::class, 'proses'])->name('konsultasi.proses');
Route::get('/analisis/hasil/{konsultasi}', [KonsultasiController::class, 'hasil'])->name('konsultasi.hasil');

// Alias /konsultasi -> /analisis agar kompatibel
Route::redirect('/konsultasi', '/analisis');

// Informasi Penyakit & Tentang Sistem
Route::get('/informasi-penyakit', [InformasiController::class, 'penyakit'])->name('informasi.penyakit');
Route::get('/informasi-sistem', [InformasiController::class, 'sistem'])->name('informasi.sistem');

/*
|--------------------------------------------------------------------------
| Autentikasi Khusus Admin
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

/*
|--------------------------------------------------------------------------
| Panel Admin (Wajib Login sebagai Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kelola Data Penyakit
    Route::get('/penyakit', [PenyakitController::class, 'index'])->name('penyakit.index');
    Route::post('/penyakit', [PenyakitController::class, 'store'])->name('penyakit.store');
    Route::put('/penyakit/{penyakit}', [PenyakitController::class, 'update'])->name('penyakit.update');
    Route::delete('/penyakit/{penyakit}', [PenyakitController::class, 'destroy'])->name('penyakit.destroy');

    // Kelola Data Gejala
    Route::get('/gejala', [GejalaController::class, 'index'])->name('gejala.index');
    Route::post('/gejala', [GejalaController::class, 'store'])->name('gejala.store');
    Route::put('/gejala/{gejala}', [GejalaController::class, 'update'])->name('gejala.update');
    Route::delete('/gejala/{gejala}', [GejalaController::class, 'destroy'])->name('gejala.destroy');

    // Kelola Rule Base & Nilai Probabilitas
    Route::get('/rule-base', [RuleController::class, 'index'])->name('rule-base.index');
    Route::post('/rule-base', [RuleController::class, 'store'])->name('rule-base.store');
    Route::put('/rule-base/{rule}', [RuleController::class, 'update'])->name('rule-base.update');
    Route::delete('/rule-base/{rule}', [RuleController::class, 'destroy'])->name('rule-base.destroy');
    Route::put('/probabilitas/{gejala}', [ProbabilitasController::class, 'update'])->name('probabilitas.update');

    // Kelola Solusi Penanganan
    Route::get('/solusi', [SolusiController::class, 'index'])->name('solusi.index');
    Route::post('/solusi', [SolusiController::class, 'store'])->name('solusi.store');
    Route::put('/solusi/{solusi}', [SolusiController::class, 'update'])->name('solusi.update');
    Route::delete('/solusi/{solusi}', [SolusiController::class, 'destroy'])->name('solusi.destroy');

    // Riwayat Diagnosa Semua Pengunjung/Petani
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{konsultasi}', [RiwayatController::class, 'show'])->name('riwayat.show');
    Route::delete('/riwayat/{konsultasi}', [RiwayatController::class, 'destroy'])->name('riwayat.destroy');
});
