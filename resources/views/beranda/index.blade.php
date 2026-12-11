@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<!-- Hero Banner -->
<section class="hero-banner">
    <div class="hero-bg-image" style="background-image: url('{{ asset('images/mangga-login.jpg') }}');"></div>
    <div class="hero-overlay"></div>

    <div class="hero-content">
        <div class="auth-brand-badge" style="margin-bottom: 20px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
            </svg>
            <span>Desa A'bbulosibatang, Kab. Maros &bull; Akses Gratis Tanpa Login</span>
        </div>

        <h1 class="hero-title">
            Sistem Pakar Diagnosis Penyakit <span class="hero-title-accent">Mangga Harum Manis</span>
        </h1>
        <p class="hero-desc">
            Kenali penyakit tanaman mangga Anda secara cepat dan mandiri langsung dari kebun. Pilih gejala yang terlihat disertai foto referensi, lalu sistem akan menelusuri aturan pakar menggunakan <strong>Forward Chaining</strong> dan menghitung keyakinan dengan <strong>Naive Bayes</strong>.
        </p>

        <div class="hero-cta-row">
            <a href="{{ route('konsultasi.index') }}" class="btn btn-hero-emerald">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.3-4.3"></path>
                </svg>
                Mulai Analisis Penyakit &rarr;
            </a>
            <a href="{{ route('informasi.penyakit') }}" class="btn btn-hero-ghost">
                Pelajari Jenis Penyakit
            </a>
        </div>
    </div>

    <div class="hero-summary-card">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
            <div>
                <div style="font-size:12.5px;font-weight:700;color:#86EFAC;letter-spacing:0.05em;text-transform:uppercase;">
                    Basis Pengetahuan Pakar
                </div>
                <div style="font-size:12.5px;color:#C4D4CC;margin-top:2px;">
                    Tervalidasi Pak Asaan &bull; BRIN Makassar
                </div>
            </div>
            <span style="width:36px;height:36px;border-radius:10px;background:rgba(74,222,128,0.16);color:#86EFAC;display:inline-flex;align-items:center;justify-content:center;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
            </span>
        </div>

        <div class="hero-mini-grid">
            <div class="hero-mini-stat">
                <div class="hero-mini-val">{{ $stats['total_penyakit'] }}</div>
                <div class="hero-mini-lbl">Penyakit Utama</div>
            </div>
            <div class="hero-mini-stat">
                <div class="hero-mini-val">{{ $stats['total_gejala'] }}</div>
                <div class="hero-mini-lbl">Gejala &amp; Foto</div>
            </div>
            <div class="hero-mini-stat">
                <div class="hero-mini-val">{{ $stats['total_rule'] }}</div>
                <div class="hero-mini-lbl">Rule Inferensi</div>
            </div>
            <div class="hero-mini-stat">
                <div class="hero-mini-val">{{ $stats['total_solusi'] }}</div>
                <div class="hero-mini-lbl">Panduan Solusi</div>
            </div>
        </div>
    </div>
</section>

<!-- Feature Trust Strip -->
<section class="trust-strip" aria-label="Keunggulan Sistem">
    <div class="trust-item">
        <div class="trust-icon">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
        </div>
        <div>
            <div style="font-weight:700;font-size:13.5px;">Tanpa Login</div>
            <div class="text-xs text-muted">Langsung pakai dari HP</div>
        </div>
    </div>

    <div class="trust-item">
        <div class="trust-icon">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="18" cy="5" r="3"></circle>
                <circle cx="6" cy="12" r="3"></circle>
                <circle cx="18" cy="19" r="3"></circle>
                <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
            </svg>
        </div>
        <div>
            <div style="font-weight:700;font-size:13.5px;">Forward Chaining</div>
            <div class="text-xs text-muted">{{ $stats['total_rule'] }} aturan berbasis pakar</div>
        </div>
    </div>

    <div class="trust-item">
        <div class="trust-icon">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="20" x2="18" y2="10"></line>
                <line x1="12" y1="20" x2="12" y2="4"></line>
                <line x1="6" y1="20" x2="6" y2="14"></line>
            </svg>
        </div>
        <div>
            <div style="font-weight:700;font-size:13.5px;">Naive Bayes</div>
            <div class="text-xs text-muted">Skor keyakinan terukur</div>
        </div>
    </div>

    <div class="trust-item">
        <div class="trust-icon">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <rect width="18" height="18" x="3" y="3" rx="2" ry="2"></rect>
                <circle cx="9" cy="9" r="2"></circle>
                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
            </svg>
        </div>
        <div>
            <div style="font-weight:700;font-size:13.5px;">Foto Referensi</div>
            <div class="text-xs text-muted">Visual di setiap gejala</div>
        </div>
    </div>
</section>

<!-- Cara Kerja Sistem -->
<section style="margin-bottom: 38px;">
    <div style="margin-bottom: 18px;">
        <span class="badge badge-emerald" style="margin-bottom:8px;">Alur Diagnosis</span>
        <h2 class="section-title" style="font-size: 22px; margin-bottom: 4px;">Cara Menggunakan Sistem Pakar</h2>
        <p class="text-muted text-sm">Petani cukup mengikuti 3 langkah mudah berikut untuk mendapatkan diagnosis dan panduan penanganan.</p>
    </div>

    <div class="grid-3">
        <div class="step-card">
            <div class="step-number-badge">1</div>
            <h3 style="font-size:16.5px;font-weight:700;margin-bottom:8px;">Amati &amp; Pilih Gejala</h3>
            <p class="text-muted text-sm" style="line-height:1.65;">
                Buka halaman <strong>Analisis Penyakit</strong>, cocokkan kondisi buah, daun, bunga, atau ranting tanaman dengan <strong>foto referensi</strong> yang tersedia, lalu tandai gejala yang dialami.
            </p>
        </div>

        <div class="step-card">
            <div class="step-number-badge">2</div>
            <h3 style="font-size:16.5px;font-weight:700;margin-bottom:8px;">Penelusuran &amp; Perhitungan</h3>
            <p class="text-muted text-sm" style="line-height:1.65;">
                Mesin diagnosis menelusuri <strong>{{ $stats['total_rule'] }} rule base</strong> (Forward Chaining) lalu menghitung probabilitas posterior penyakit menggunakan <strong>Naive Bayes</strong>.
            </p>
        </div>

        <div class="step-card">
            <div class="step-number-badge">3</div>
            <h3 style="font-size:16.5px;font-weight:700;margin-bottom:8px;">Hasil &amp; Solusi Lapangan</h3>
            <p class="text-muted text-sm" style="line-height:1.65;">
                Terima hasil penyakit terdeteksi, tingkat keyakinan, rincian perhitungan transparan, serta <strong>langkah penanganan praktis</strong> yang juga bisa dicetak.
            </p>
        </div>
    </div>
</section>

<!-- Ringkasan Penyakit Utama dengan Foto Referensi Cloudinary -->
<section style="margin-bottom: 38px;">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
        <div>
            <span class="badge badge-mango" style="margin-bottom:8px;">Katalog Penyakit</span>
            <h2 class="section-title" style="font-size: 22px; margin-bottom: 4px;">Penyakit Utama Mangga Harum Manis</h2>
            <p class="text-muted text-sm">Tiga penyakit utama tanaman mangga yang menjadi fokus basis pengetahuan di Desa A'bbulosibatang.</p>
        </div>
        <a href="{{ route('informasi.penyakit') }}" class="btn btn-outline btn-sm">Lihat Detail Semua Penyakit &rarr;</a>
    </div>

    <div class="grid-3">
        @foreach ($penyakits as $p)
            @php
                // Pilih foto gejala utama dengan nilai likelihood tertinggi sebagai sampul kartu
                $heroProb = $p->nilaiProbabilitas
                    ->sortByDesc('nilai_probabilitas')
                    ->first(fn ($np) => $np->gejala && $np->gejala->gambar_url);
                $coverUrl = $heroProb?->gejala?->gambar_url ?? asset('images/mangga-login.jpg');
            @endphp
            <article class="disease-preview-card">
                <div class="disease-card-media">
                    <img src="{{ $coverUrl }}" alt="{{ $p->nama_penyakit }}" loading="lazy">
                    <div class="disease-card-media-overlay">
                        <span class="badge badge-emerald" style="background:rgba(15,27,22,0.84);color:#86EFAC;border:1px solid rgba(134,239,172,0.3);">
                            {{ $p->kode_penyakit }}
                        </span>
                        <span class="badge" style="background:rgba(255,255,255,0.92);color:#111916;">
                            {{ $p->nilaiProbabilitas->count() }} Gejala
                        </span>
                    </div>
                </div>

                <div class="disease-card-body">
                    <div>
                        <h3 style="font-size:19px;font-weight:800;margin-bottom:3px;letter-spacing:-0.015em;">
                            {{ $p->nama_penyakit }}
                        </h3>
                        <div class="text-xs text-muted scientific-name" style="margin-bottom:10px;">
                            Penyebab: {{ $p->penyebab }}
                        </div>
                        <p class="text-sm text-muted" style="line-height:1.6;">
                            {{ $p->deskripsi ?: 'Penyakit tanaman mangga harum manis yang disebabkan oleh cendawan ' . $p->penyebab . '.' }}
                        </p>
                    </div>

                    <div style="padding-top:12px;border-top:1px solid #EFF3F1;">
                        <a href="{{ route('informasi.penyakit', ['id' => $p->id_penyakit]) }}" class="btn btn-secondary btn-sm btn-full">
                            Pelajari Gejala &amp; Penanganan &rarr;
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

<!-- Bottom Call to Action -->
<section class="cta-emerald-banner">
    <div style="max-width: 640px;">
        <h2 style="font-size:23px;font-weight:800;letter-spacing:-0.02em;margin-bottom:6px;color:#FFFFFF;">
            Tanaman Mangga Menunjukkan Bercak, Tepung Putih, atau Lapisan Hitam?
        </h2>
        <p style="font-size:14.5px;color:#C7D6CE;line-height:1.65;">
            Lakukan pengecekan gejala sekarang secara gratis tanpa login untuk mengetahui indikasi penyakit dan solusi penanganannya.
        </p>
    </div>

    <a href="{{ route('konsultasi.index') }}" class="btn btn-hero-emerald">
        Mulai Analisis Sekarang &rarr;
    </a>
</section>
@endsection
