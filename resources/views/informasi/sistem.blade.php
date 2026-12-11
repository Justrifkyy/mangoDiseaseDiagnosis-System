@extends('layouts.public')

@section('title', 'Tentang Sistem')

@section('content')
<div class="public-card-shell">
    <div class="page-header">
        <div>
            <span class="badge badge-emerald" style="margin-bottom:8px;">Profil Aplikasi</span>
            <h1 class="page-title">Tentang Sistem</h1>
            <p class="page-subtitle">Sistem Pakar Penyakit Mangga Harum Manis — Desa A'bbulosibatang, Kabupaten Maros</p>
        </div>

        <a href="{{ route('konsultasi.index') }}" class="btn btn-primary">
            Mulai Analisis &rarr;
        </a>
    </div>

    <div class="info-banner-card" style="margin-bottom: 24px;">
        <div class="info-banner-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
            </svg>
        </div>
        <div>
            <h2 class="section-title" style="margin-bottom:6px;">Tujuan Pengembangan</h2>
            <p style="line-height: 1.72; color: #374942;">
                Sistem pakar ini dirancang untuk membantu petani mangga harum manis di Desa A'bbulosibatang dalam mendiagnosis penyakit tanaman secara mandiri dan cepat tanpa perlu login. Sistem menggabungkan metode inferensi <strong>Forward Chaining</strong> untuk menelusuri aturan pakar serta metode <strong>Naive Bayes</strong> untuk menghitung nilai probabilitas penyakit.
            </p>
        </div>
    </div>

    <div class="grid-3" style="margin-bottom: 24px;">
        <div class="card">
            <span class="badge badge-emerald" style="margin-bottom:10px;">Inferensi</span>
            <h3 style="font-size:16px;font-weight:700;margin-bottom:6px;">Forward Chaining</h3>
            <p class="text-sm text-muted" style="line-height:1.65;">
                Menelusuri <strong>{{ \App\Models\Rule::count() }} aturan (rule base)</strong> dari gejala yang dipilih petani untuk menyaring kandidat penyakit yang relevan.
            </p>
        </div>

        <div class="card">
            <span class="badge badge-mango" style="margin-bottom:10px;">Probabilitas</span>
            <h3 style="font-size:16px;font-weight:700;margin-bottom:6px;">Teorema Naive Bayes</h3>
            <p class="text-sm text-muted" style="line-height:1.65;">
                Menghitung probabilitas posterior <strong>P(H|X)</strong> dari nilai prior dan likelihood pakar dengan <em>smoothing</em> &epsilon; = 0,01 untuk tingkat keyakinan akurat.
            </p>
        </div>

        <div class="card">
            <span class="badge badge-gray" style="margin-bottom:10px;">Tanpa Training</span>
            <h3 style="font-size:16px;font-weight:700;margin-bottom:6px;">Berbasis Pengetahuan Pakar</h3>
            <p class="text-sm text-muted" style="line-height:1.65;">
                Seluruh gejala, nilai probabilitas, aturan, dan solusi divalidasi langsung oleh pakar dan dapat diperbarui secara dinamis melalui Panel Admin.
            </p>
        </div>
    </div>

    <div class="card" style="margin-bottom: 24px;">
        <h2 class="section-title">Fitur Utama Sistem</h2>
        <ul class="bullet-list">
            <li>Diagnosis penyakit tanaman mangga harum manis secara langsung tanpa perlu login</li>
            <li>Dilengkapi foto referensi gejala di setiap pertanyaan yang dapat diperbesar (<em>lightbox zoom</em>)</li>
            <li>Metode inferensi Forward Chaining ({{ \App\Models\Rule::count() }} rule base) dan perhitungan probabilitas Naive Bayes</li>
            <li>Rekomendasi solusi penanganan langkah demi langkah serta fitur cetak hasil</li>
            <li>Panel Admin terpisah untuk mengelola data penyakit, gejala + foto Cloudinary, rule base, probabilitas, dan riwayat diagnosa</li>
        </ul>
    </div>

    <div class="card" style="margin-bottom: 24px; background: #F8FBF9;">
        <h2 class="section-title">Informasi Basis Pengetahuan &amp; Penelitian</h2>
        <div class="detail-list" style="margin-bottom: 0;">
            <div class="detail-row">
                <div class="detail-label">Sumber Pakar</div>
                <div><strong>Pak Asaan</strong>, Koordinator Kawasan Kerja Bersama BRIN Makassar</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Lokasi Studi</div>
                <div>Desa A'bbulosibatang, Kabupaten Maros, Sulawesi Selatan</div>
            </div>
            <div class="detail-row" style="border-bottom: none; padding-bottom: 0;">
                <div class="detail-label">Metode Inferensi</div>
                <div>Forward Chaining ({{ \App\Models\Rule::count() }} Rule Base) &amp; Teorema Naive Bayes (dengan smoothing &epsilon; = 0,01)</div>
            </div>
        </div>
    </div>

    <div style="text-align:center; padding-top: 18px; border-top: 1px solid #EFF3F1; color: #5B6B64; font-size: 13px;">
        <div style="font-weight: 700; color: #111916;">Sistem Pakar Penyakit Mangga Harum Manis</div>
        <div>Program Studi Teknik Informatika &bull; Universitas Muslim Indonesia | 2027</div>
    </div>
</div>
@endsection
