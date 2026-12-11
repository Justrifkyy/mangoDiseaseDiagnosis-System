@extends('layouts.public')

@section('title', 'Tentang Sistem')

@section('content')
<div class="public-card-shell">
    <div class="page-header">
        <div>
            <span class="badge badge-emerald" style="margin-bottom:8px;">Profil &amp; Metodologi</span>
            <h1 class="page-title">Tentang Sistem Pakar</h1>
            <p class="page-subtitle">Sistem Pakar Penyakit Mangga Harum Manis — Desa A'bbulosibatang, Kabupaten Maros</p>
        </div>

        <a href="{{ route('konsultasi.index') }}" class="btn btn-primary">
            Mulai Analisis &rarr;
        </a>
    </div>

    <p style="font-size:15.5px; line-height:1.8; color:var(--ink-700); max-width:820px; margin-bottom:26px;">
        Sistem pakar ini dirancang untuk membantu petani mangga harum manis di Desa A'bbulosibatang mendiagnosis penyakit tanaman secara mandiri dan cepat tanpa perlu login. Pengetahuan penyakit, gejala, aturan, nilai probabilitas, serta rekomendasi penanganan divalidasi langsung oleh pakar dan diolah melalui dua tahapan kecerdasan komputasi.
    </p>

    <!-- Visual Formula Stage (Bukan 3-column grid!) -->
    <div class="formula-editorial-stage">
        <span class="badge" style="background:rgba(246,185,59,0.22);color:#F6B93B;margin-bottom:10px;">
            Mesin Inferensi Hibrida
        </span>
        <h2 class="font-display" style="font-size:26px;color:#FFFFFF;margin-bottom:8px;">
            Forward Chaining ({{ \App\Models\Rule::count() }} Aturan) + Naive Bayes
        </h2>
        <p style="color:#C7D6CE;line-height:1.7;max-width:740px;">
            Pertama, <strong>Forward Chaining</strong> menelusuri himpunan gejala yang dipilih petani terhadap {{ \App\Models\Rule::count() }} aturan IF–THEN untuk menentukan kandidat penyakit. Selanjutnya, <strong>Teorema Naive Bayes</strong> menghitung probabilitas posterior untuk mengukur tingkat keyakinan diagnosis:
        </p>

        <div class="formula-pill-box">
            P(H | X) = [ P(H) &times; &Pi; P(X<sub>i</sub> | H) ] / &Sigma; [ P(H) &times; &Pi; P(X<sub>i</sub> | H) ]
        </div>

        <p style="font-size:13px;color:#A7BDB2;line-height:1.6;">
            *Nilai <em>smoothing</em> &epsilon; = 0,01 digunakan apabila suatu gejala memiliki probabilitas 0 pada penyakit pembanding agar hasil perkalian tetap terdefinisi dan tingkat keyakinan antar penyakit dapat dibandingkan secara proporsional.
        </p>
    </div>

    <!-- Editorial Timeline Detail -->
    <div class="detail-list" style="margin-bottom:26px;">
        <div class="detail-row">
            <div class="detail-label">Sumber Pakar</div>
            <div><strong>Pak Asaan</strong> — Koordinator Kawasan Kerja Bersama BRIN Makassar</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Lokasi Studi</div>
            <div>Desa A'bbulosibatang, Kabupaten Maros, Sulawesi Selatan</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Basis Pengetahuan</div>
            <div>{{ \App\Models\Penyakit::count() }} Penyakit Utama, {{ \App\Models\Gejala::count() }} Gejala Visual (Cloudinary), {{ \App\Models\Rule::count() }} Rule Base, dan {{ \App\Models\Solusi::count() }} Panduan Solusi</div>
        </div>
        <div class="detail-row" style="border-bottom:none;padding-bottom:0;">
            <div class="detail-label">Keunggulan Utama</div>
            <div>
                <ul class="bullet-list" style="gap:6px;">
                    <li>Akses bebas tanpa login untuk seluruh petani mangga</li>
                    <li>Dilengkapi foto gejala lapangan interaktif yang dapat diperbesar</li>
                    <li>Mode tanya jawab satu per satu maupun daftar cepat berbasis bagian tanaman</li>
                    <li>Hasil diagnosis transparan lengkap dengan rincian perhitungan dan fitur cetak</li>
                </ul>
            </div>
        </div>
    </div>

    <div style="text-align:center; padding-top: 20px; border-top: 1px dashed var(--card-border); color: var(--ink-500); font-size: 13px;">
        <div class="font-display" style="font-size:16px;font-weight:700;color:var(--ink-950);">Sistem Pakar Penyakit Mangga Harum Manis</div>
        <div>Program Studi Teknik Informatika &bull; Universitas Muslim Indonesia | 2027</div>
    </div>
</div>
@endsection
