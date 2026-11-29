<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GejalaController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\PenyakitController;
use App\Http\Controllers\ProbabilitasController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\RuleController;
use App\Http\Controllers\SolusiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Guest Routes (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Authenticated Routes (Admin & Petani)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Penyakit (Read: Semua; CUD: Admin)
    Route::get('/penyakit', [PenyakitController::class, 'index'])->name('penyakit.index');
    Route::middleware('role:admin')->group(function () {
        Route::post('/penyakit', [PenyakitController::class, 'store'])->name('penyakit.store');
        Route::put('/penyakit/{penyakit}', [PenyakitController::class, 'update'])->name('penyakit.update');
        Route::delete('/penyakit/{penyakit}', [PenyakitController::class, 'destroy'])->name('penyakit.destroy');
    });

    // Data Gejala (Read: Semua; CUD: Admin)
    Route::get('/gejala', [GejalaController::class, 'index'])->name('gejala.index');
    Route::middleware('role:admin')->group(function () {
        Route::post('/gejala', [GejalaController::class, 'store'])->name('gejala.store');
        Route::put('/gejala/{gejala}', [GejalaController::class, 'update'])->name('gejala.update');
        Route::delete('/gejala/{gejala}', [GejalaController::class, 'destroy'])->name('gejala.destroy');
    });

    // Rule Base & Nilai Probabilitas (Read: Semua; CUD: Admin)
    Route::get('/rule-base', [RuleController::class, 'index'])->name('rule-base.index');
    Route::middleware('role:admin')->group(function () {
        Route::post('/rule-base', [RuleController::class, 'store'])->name('rule-base.store');
        Route::put('/rule-base/{rule}', [RuleController::class, 'update'])->name('rule-base.update');
        Route::delete('/rule-base/{rule}', [RuleController::class, 'destroy'])->name('rule-base.destroy');

        Route::put('/probabilitas/{gejala}', [ProbabilitasController::class, 'update'])->name('probabilitas.update');
    });

    // Solusi Penanganan (Admin CRUD)
    Route::middleware('role:admin')->group(function () {
        Route::get('/solusi', [SolusiController::class, 'index'])->name('solusi.index');
        Route::post('/solusi', [SolusiController::class, 'store'])->name('solusi.store');
        Route::put('/solusi/{solusi}', [SolusiController::class, 'update'])->name('solusi.update');
        Route::delete('/solusi/{solusi}', [SolusiController::class, 'destroy'])->name('solusi.destroy');
    });

    // Konsultasi Diagnosis (Petani & Admin)
    Route::get('/konsultasi', [KonsultasiController::class, 'index'])->name('konsultasi.index');
    Route::post('/konsultasi/proses', [KonsultasiController::class, 'proses'])->name('konsultasi.proses');
    Route::get('/konsultasi/hasil/{konsultasi}', [KonsultasiController::class, 'hasil'])->name('konsultasi.hasil');
    Route::post('/konsultasi/hasil/{konsultasi}/simpan', [KonsultasiController::class, 'simpanRiwayat'])->name('konsultasi.simpan');

    // Riwayat Diagnosis
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{konsultasi}', [RiwayatController::class, 'show'])->name('riwayat.show');
    Route::delete('/riwayat/{konsultasi}', [RiwayatController::class, 'destroy'])->name('riwayat.destroy');

    // Informasi Penyakit & Sistem
    Route::get('/informasi-penyakit', [InformasiController::class, 'penyakit'])->name('informasi.penyakit');
    Route::get('/informasi-sistem', [InformasiController::class, 'sistem'])->name('informasi.sistem');
});
