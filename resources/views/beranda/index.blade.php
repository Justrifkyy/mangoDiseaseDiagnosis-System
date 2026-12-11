@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="hero-banner">
    <div class="hero-bg-image" style="background-image: url('{{ asset('images/mangga-login.jpg') }}');"></div>
    <div class="hero-overlay"></div>

    <div class="hero-content">
        <div class="auth-brand-badge" style="margin-bottom: 18px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
            </svg>
            <span>Desa A'bbulosibatang, Kabupaten Maros &bull; Gratis Tanpa Login</span>
        </div>

        <h1 class="hero-title">
            Sistem Pakar Diagnosis Penyakit Mangga Harum Manis
        </h1>
        <p class="hero-desc">
            Deteksi dini penyakit pada tanaman mangga harum manis Anda secara mandiri dan cepat. Cukup pilih gejala yang terlihat di kebun, sistem akan menelusuri aturan pakar menggunakan <strong>Forward Chaining</strong> dan menghitung tingkat keyakinan dengan <strong>Naive Bayes</strong>.
        </p>

        <div class="hero-cta-row">
            <a href="{{ route('konsultasi.index') }}" class="btn btn-hero-light">
                Mulai Analisis Penyakit &rarr;
            </a>
            <a href="{{ route('informasi.penyakit') }}" class="btn btn-hero-ghost">
                Lihat Informasi Penyakit
            </a>
        </div>
    </div>

    <div class="hero-summary-card">
        <div style="font-size:13px;font-weight:600;color:#E5E7EB;letter-spacing:0.02em;text-transform:uppercase;">
            Basis Pengetahuan Pakar
        </div>
        <div style="font-size:12.5px;color:#9CA3AF;margin-top:2px;">
            Tervalidasi oleh Pak Asaan (BRIN Makassar)
        </div>

        <div class="hero-mini-grid">
            <div class="hero-mini-stat">
                <div class="hero-mini-val">{{ $stats['total_penyakit'] }}</div>
                <div class="hero-mini-lbl">Jenis Penyakit</div>
            </div>
            <div class="hero-mini-stat">
                <div class="hero-mini-val">{{ $stats['total_gejala'] }}</div>
                <div class="hero-mini-lbl">Gejala Klinis</div>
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

<!-- Cara Kerja Sistem -->
<section style="margin-bottom: 32px;">
    <div style="margin-bottom: 16px;">
        <h2 class="section-title" style="font-size: 20px; margin-bottom: 4px;">Cara Menggunakan Sistem Pakar</h2>
        <p class="text-muted text-sm">Petani dapat langsung menganalisis penyakit tanaman mangga dalam 3 langkah mudah tanpa perlu mendaftar akun.</p>
    </div>

    <div class="grid-3">
        <div class="step-card">
            <div class="step-number-badge">1</div>
            <h3 style="font-size:16px;font-weight:700;margin-bottom:6px;">Amati &amp; Pilih Gejala</h3>
            <p class="text-muted text-sm" style="line-height:1.6;">
                Buka menu <strong>Analisis Penyakit</strong> lalu centang gejala yang terlihat pada buah, daun, bunga, ranting, atau kondisi kebun mangga Anda.
            </p>
        </div>

        <div class="step-card">
            <div class="step-number-badge">2</div>
            <h3 style="font-size:16px;font-weight:700;margin-bottom:6px;">Proses Inferensi Otomatis</h3>
            <p class="text-muted text-sm" style="line-height:1.6;">
                Sistem mencocokkan gejala ke <strong>{{ $stats['total_rule'] }} rule base</strong> (Forward Chaining) lalu menghitung probabilitas posterior dengan metode <strong>Naive Bayes</strong>.
            </p>
        </div>

        <div class="step-card">
            <div class="step-number-badge">3</div>
            <h3 style="font-size:16px;font-weight:700;margin-bottom:6px;">Hasil &amp; Solusi Penanganan</h3>
            <p class="text-muted text-sm" style="line-height:1.6;">
                Dapatkan hasil diagnosis penyakit, persentase tingkat keyakinan, rincian perhitungan, dan langkah pengendalian langsung di lapangan.
            </p>
        </div>
    </div>
</section>

<!-- Ringkasan Penyakit Utama -->
<section style="margin-bottom: 32px;">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
        <div>
            <h2 class="section-title" style="font-size: 20px; margin-bottom: 4px;">Penyakit Utama Mangga Harum Manis</h2>
            <p class="text-muted text-sm">Kenali karakteristik tiga penyakit utama yang sering menyerang perkebunan mangga di Desa A'bbulosibatang.</p>
        </div>
        <a href="{{ route('informasi.penyakit') }}" class="btn btn-outline btn-sm">Lihat Semua Informasi &rarr;</a>
    </div>

    <div class="grid-3">
        @foreach ($penyakits as $p)
            <div class="disease-preview-card">
                <div>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                        <span class="badge badge-dark">{{ $p->kode_penyakit }}</span>
                        <span class="text-xs text-muted">{{ $p->nilaiProbabilitas->count() }} gejala terkait</span>
                    </div>
                    <h3 style="font-size:18px;font-weight:700;margin-bottom:4px;">{{ $p->nama_penyakit }}</h3>
                    <div class="text-xs text-muted scientific-name" style="margin-bottom:10px;">
                        {{ $p->penyebab }}
                    </div>
                    <p class="text-sm text-muted" style="line-height:1.6;">
                        {{ $p->deskripsi ?: 'Penyakit tanaman mangga harum manis yang disebabkan oleh cendawan ' . $p->penyebab . '.' }}
                    </p>
                </div>

                <div style="padding-top:12px;border-top:1px solid #F3F4F6;">
                    <a href="{{ route('informasi.penyakit', ['id' => $p->id_penyakit]) }}" class="btn btn-secondary btn-sm btn-full">
                        Pelajari Gejala &amp; Penanganan
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Bottom Call to Action -->
<section class="info-banner-card" style="justify-content:space-between;align-items:center;flex-wrap:wrap;">
    <div style="display:flex;align-items:flex-start;gap:16px;flex:1;min-width:260px;">
        <div class="info-banner-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.3-4.3"></path>
            </svg>
        </div>
        <div>
            <h2 class="section-title" style="margin-bottom:4px;">Tanaman Mangga Anda Menunjukkan Gejala Tidak Normal?</h2>
            <p class="text-muted text-sm">
                Jawab pertanyaan gejala secara singkat untuk mengetahui indikasi penyakit dan rekomendasi penanganannya sekarang.
            </p>
        </div>
    </div>

    <a href="{{ route('konsultasi.index') }}" class="btn btn-primary" style="padding: 11px 22px;">
        Mulai Analisis Sekarang &rarr;
    </a>
</section>
@endsection
