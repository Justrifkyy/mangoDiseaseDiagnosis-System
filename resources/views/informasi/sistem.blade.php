@extends('layouts.public')

@section('title', 'Tentang Sistem')

@section('content')
<div class="public-card-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Tentang Sistem</h1>
            <p class="page-subtitle">Sistem Pakar Penyakit Mangga Harum Manis — Desa A'bbulosibatang, Kabupaten Maros</p>
        </div>

        <a href="{{ route('konsultasi.index') }}" class="btn btn-primary">
            Mulai Analisis &rarr;
        </a>
    </div>

    <p style="line-height: 1.75; color: #374151; margin-bottom: 22px; max-width: 820px;">
        Sistem pakar ini dirancang untuk membantu petani mangga harum manis dalam mendiagnosis penyakit tanaman berdasarkan gejala yang ada secara mandiri tanpa perlu login. Sistem menggunakan metode inferensi <strong>Forward Chaining</strong> dan metode <strong>Naive Bayes</strong> untuk menghitung nilai probabilitas penyakit.
    </p>

    <div class="card" style="margin-bottom: 20px;">
        <h2 class="section-title">Fitur Utama:</h2>
        <ul class="bullet-list">
            <li>Diagnosis penyakit tanaman mangga harum manis secara langsung tanpa login</li>
            <li>Metode inferensi Forward Chaining berbasis aturan pakar</li>
            <li>Perhitungan probabilitas Naive Bayes dengan nilai keyakinan terukur</li>
            <li>Rekomendasi solusi penanganan penyakit secara praktis</li>
            <li>Panel Admin terpisah untuk mengelola penyakit, gejala, rule base, nilai probabilitas, dan solusi</li>
        </ul>
    </div>

    <div class="card" style="margin-bottom: 24px; background: #FAFAFA;">
        <h2 class="section-title">Informasi Basis Pengetahuan</h2>
        <div class="detail-list" style="margin-bottom: 0;">
            <div class="detail-row">
                <div class="detail-label">Sumber Pakar</div>
                <div>Pak Asaan, Koordinator Kawasan Kerja Bersama BRIN Makassar</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Lokasi Studi</div>
                <div>Desa A'bbulosibatang, Kabupaten Maros</div>
            </div>
            <div class="detail-row" style="border-bottom: none; padding-bottom: 0;">
                <div class="detail-label">Metode Inferensi</div>
                <div>Forward Chaining ({{ \App\Models\Rule::count() }} Rule Base) &amp; Teorema Naive Bayes (dengan smoothing &epsilon; = 0,01)</div>
            </div>
        </div>
    </div>

    <div style="text-align:center; padding-top: 18px; border-top: 1px solid #E5E7EB; color: #6B7280; font-size: 13px;">
        <div style="font-weight: 600; color: #111827;">Sistem Pakar Penyakit Mangga Harum Manis</div>
        <div>Universitas Muslim Indonesia | 2027</div>
    </div>
</div>
@endsection
