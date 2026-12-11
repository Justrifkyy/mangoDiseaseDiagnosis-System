@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
@php
    // Ambil 2 foto gejala teratas dari Cloudinary untuk kartu melayang di Hero
    $firstDisease = $penyakits->first();
    $heroChipImg = $firstDisease?->nilaiProbabilitas
        ->sortByDesc('nilai_probabilitas')
        ->first(fn ($np) => $np->gejala && $np->gejala->gambar_url)?->gejala?->gambar_url;
@endphp

<!-- 1. ASYMMETRIC ORGANIC EDITORIAL HERO (Bukan Kotak Grid!) -->
<section class="editorial-hero">
    <div>
        <div class="hero-eyebrow">
            <span class="pulse-dot"></span>
            <span>Desa A'bbulosibatang, Kab. Maros &bull; Gratis Tanpa Login</span>
        </div>

        <h1 class="editorial-h1">
            Sistem Pakar Diagnosis Penyakit
            <em>
                Mangga Harum Manis
                <svg class="editorial-underline" viewBox="0 0 260 12" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M3 9C55 2 145 2 257 8" stroke="#E8981A" stroke-width="4" stroke-linecap="round"/>
                </svg>
            </em>
        </h1>

        <p class="editorial-lead">
            Kenali penyakit tanaman mangga langsung dari kebun hanya lewat ponsel. Cocokkan gejala dengan foto lapangan, sistem akan menelusuri <strong>{{ $stats['total_rule'] }} aturan pakar (Forward Chaining)</strong> dan menghitung tingkat keyakinan menggunakan <strong>Naive Bayes</strong>.
        </p>

        <div class="hero-actions-editorial">
            <a href="{{ route('konsultasi.index') }}" class="btn-pill-cta">
                <span>Mulai Analisis Penyakit</span>
                <span class="btn-pill-arrow">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </span>
            </a>

            <a href="{{ route('informasi.penyakit') }}" class="btn-link-editorial">
                Lihat Ensiklopedia Penyakit
            </a>
        </div>

        <!-- Inline Editorial Stats (Tanpa Kotak!) -->
        <div class="hero-meta-strip">
            <div class="hero-meta-item">
                <strong>{{ $stats['total_penyakit'] }}</strong>
                <span>Penyakit Utama</span>
            </div>
            <div class="hero-meta-item">
                <strong>{{ $stats['total_gejala'] }}</strong>
                <span>Gejala &amp; Foto</span>
            </div>
            <div class="hero-meta-item">
                <strong>{{ $stats['total_rule'] }}</strong>
                <span>Aturan Pakar</span>
            </div>
            <div class="hero-meta-item">
                <strong>BRIN</strong>
                <span>Validasi Pak Asaan</span>
            </div>
        </div>
    </div>

    <!-- Right: Organic Arch Photo Frame + Floating Animated Chips -->
    <div class="hero-collage">
        @if ($heroChipImg)
            <div class="float-chip float-chip-top">
                <img src="{{ $heroChipImg }}" alt="Contoh gejala" class="float-chip-thumb">
                <div>
                    <div style="font-size:11.5px;font-weight:700;color:var(--leaf-700);">Foto Referensi Lapangan</div>
                    <div style="font-size:12.5px;font-weight:700;color:var(--ink-950);">18 Visual Gejala HD</div>
                </div>
            </div>
        @endif

        <div class="hero-arch-frame">
            <img src="{{ asset('images/mangga-login.jpg') }}" alt="Mangga Harum Manis">
            <div class="hero-arch-caption">
                <div style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:#F6B93B;">
                    Basis Pengetahuan Aktif
                </div>
                <div style="font-size:13.5px;font-weight:600;margin-top:2px;">
                    Forward Chaining &amp; Naive Bayes
                </div>
            </div>
        </div>

        <div class="float-chip float-chip-bottom">
            <span style="width:38px;height:38px;border-radius:50%;background:var(--leaf-100);color:var(--leaf-700);display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </span>
            <div>
                <div style="font-size:11px;color:var(--ink-500);font-weight:600;">Hasil Cepat &amp; Solusi</div>
                <div style="font-size:13px;font-weight:800;color:var(--ink-950);">Siap Pakai Tanpa Login</div>
            </div>
        </div>
    </div>
</section>

<!-- 2. BOTANICAL MARQUEE RIBBON -->
<div class="marquee-ribbon" aria-hidden="true">
    <div class="marquee-track">
        @for ($loopCopy = 0; $loopCopy < 2; $loopCopy++)
            <span class="marquee-item"><span class="marquee-star">&#10022;</span> ANTRAKNOSA &mdash; Colletotrichum gloeosporioides</span>
            <span class="marquee-item"><span class="marquee-star">&#10022;</span> EMBUN TEPUNG &mdash; Oidium mangiferae</span>
            <span class="marquee-item"><span class="marquee-star">&#10022;</span> EMBUN JELAGA &mdash; Capnodium mangiferae</span>
            <span class="marquee-item"><span class="marquee-star">&#10022;</span> {{ $stats['total_rule'] }} RULE BASE FORWARD CHAINING</span>
            <span class="marquee-item"><span class="marquee-star">&#10022;</span> PROBABILITAS NAIVE BAYES</span>
            <span class="marquee-item"><span class="marquee-star">&#10022;</span> DESA A'BBULOSIBATANG, MAROS</span>
        @endfor
    </div>
</div>

<!-- 3. ZIGZAG EDITORIAL SHOWCASE UNTUK 3 PENYAKIT UTAMA (Anti-Grid!) -->
<section>
    <div class="editorial-section-head">
        <span class="badge badge-mango">Mengenal Ancaman Kebun</span>
        <h2 class="editorial-h2">Tiga Penyakit Utama Mangga Harum Manis</h2>
        <p class="text-muted">
            Setiap penyakit memiliki ciri khas pada buah, daun, bunga, hingga keberadaan hama di sekitar kebun. Klik foto untuk memperbesar detail gejala lapangan.
        </p>
    </div>

    <div class="disease-editorial-stack">
        @foreach ($penyakits as $idx => $p)
            @php
                $rankedProbs = $p->nilaiProbabilitas
                    ->sortByDesc('nilai_probabilitas')
                    ->filter(fn ($np) => $np->gejala);
                $photoProbs = $rankedProbs->filter(fn ($np) => $np->gejala->gambar_url)->values();
                $primaryPhoto = $photoProbs->get(0)?->gejala;
                $secondaryPhoto = $photoProbs->get(1)?->gejala;
                $topSymptoms = $rankedProbs->take(3);
                $isReverse = $idx % 2 === 1;
            @endphp

            <article class="disease-showcase-row {{ $isReverse ? 'reverse amber-tone' : '' }}">
                <!-- Visual Dual-Photo Organic Collage -->
                <div class="disease-visual-stage">
                    <div class="disease-blob-backdrop"></div>

                    <div
                        class="disease-photo-primary"
                        @if ($primaryPhoto && $primaryPhoto->gambar_url)
                            onclick="openImageLightbox('{{ $primaryPhoto->gambar_url }}', {{ Js::from($primaryPhoto->kode_gejala . ' — ' . $primaryPhoto->nama_gejala) }}, event)"
                        @endif
                    >
                        <img
                            src="{{ $primaryPhoto?->gambar_url ?? asset('images/mangga-login.jpg') }}"
                            alt="{{ $p->nama_penyakit }}"
                            loading="lazy"
                        >
                    </div>

                    @if ($secondaryPhoto && $secondaryPhoto->gambar_url)
                        <div
                            class="disease-photo-secondary"
                            title="Klik untuk memperbesar {{ $secondaryPhoto->kode_gejala }}"
                            onclick="openImageLightbox('{{ $secondaryPhoto->gambar_url }}', {{ Js::from($secondaryPhoto->kode_gejala . ' — ' . $secondaryPhoto->nama_gejala) }}, event)"
                        >
                            <img src="{{ $secondaryPhoto->gambar_url }}" alt="{{ $secondaryPhoto->kode_gejala }}" loading="lazy">
                        </div>
                    @endif
                </div>

                <!-- Editorial Story Copy -->
                <div class="disease-story-copy">
                    <div class="disease-story-num">0{{ $idx + 1 }}</div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        <span class="badge badge-dark">{{ $p->kode_penyakit }}</span>
                        <span class="badge badge-emerald">{{ $rankedProbs->count() }} Gejala Terkait</span>
                    </div>

                    <h3 class="disease-story-title">{{ $p->nama_penyakit }}</h3>
                    <div class="text-sm text-muted scientific-name" style="margin-bottom:14px;">
                        Patogen penyebab: {{ $p->penyebab }}
                    </div>

                    <p class="text-muted" style="line-height:1.72;">
                        {{ $p->deskripsi ?: 'Penyakit tanaman mangga harum manis yang disebabkan oleh cendawan ' . $p->penyebab . '.' }}
                    </p>

                    <div class="symptom-chip-row">
                        @foreach ($topSymptoms as $np)
                            <span class="symptom-mini-chip">
                                <strong style="color:var(--leaf-700);">{{ $np->gejala->kode_gejala }}</strong>
                                {{ \Illuminate\Support\Str::limit($np->gejala->nama_gejala, 38) }}
                            </span>
                        @endforeach
                    </div>

                    <div style="display:flex;align-items:center;flex-wrap:wrap;gap:10px;">
                        <a href="{{ route('informasi.penyakit', ['id' => $p->id_penyakit]) }}" class="btn btn-primary">
                            Kupas Tuntas &amp; Solusi &rarr;
                        </a>
                        <a href="{{ route('konsultasi.index') }}" class="btn btn-outline btn-sm">
                            Cek Gejala Ini
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

<!-- 4. ORGANIC JOURNEY PATH (Alur Diagnosis dalam 3 Langkah) -->
<section class="journey-stage">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div>
            <span class="badge badge-emerald">Alur Cepat</span>
            <h2 class="editorial-h2" style="font-size:32px;margin-bottom:4px;">Diagnosis Mandiri dalam 3 Langkah</h2>
            <p class="text-muted text-sm">Dirancang agar mudah digunakan oleh petani langsung dari kebun tanpa registrasi.</p>
        </div>
        <a href="{{ route('konsultasi.index') }}" class="btn btn-outline btn-sm">Coba Sekarang &rarr;</a>
    </div>

    <div class="journey-flow">
        <div class="journey-connector" aria-hidden="true"></div>

        <div class="journey-node">
            <div class="journey-orb">01</div>
            <h3 class="font-display" style="font-size:20px;margin-bottom:8px;">Amati &amp; Cocokkan Foto</h3>
            <p class="text-sm text-muted" style="line-height:1.68;">
                Buka halaman <strong>Analisis Penyakit</strong>, filter berdasarkan bagian tanaman (buah, daun, bunga, hama), lalu tandai gejala yang cocok dengan foto lapangan.
            </p>
        </div>

        <div class="journey-node">
            <div class="journey-orb">02</div>
            <h3 class="font-display" style="font-size:20px;margin-bottom:8px;">Inferensi Cerdas</h3>
            <p class="text-sm text-muted" style="line-height:1.68;">
                Mesin pakar mencocokkan gejala ke <strong>{{ $stats['total_rule'] }} rule Forward Chaining</strong> lalu menghitung nilai keyakinan posterior menggunakan <strong>Naive Bayes</strong>.
            </p>
        </div>

        <div class="journey-node">
            <div class="journey-orb">03</div>
            <h3 class="font-display" style="font-size:20px;margin-bottom:8px;">Terapkan Solusi Kebun</h3>
            <p class="text-sm text-muted" style="line-height:1.68;">
                Lihat persentase keyakinan, rincian perhitungan transparan, dan langkah pengendalian praktis yang dapat langsung diterapkan atau dicetak.
            </p>
        </div>
    </div>
</section>

<!-- 5. CLOSING ORGANIC CTA STAGE -->
<section class="cta-organic-stage">
    <div class="cta-organic-glow" aria-hidden="true"></div>
    <div style="position:relative;z-index:2;max-width:610px;">
        <span class="badge" style="background:rgba(246,185,59,0.2);color:#F6B93B;margin-bottom:14px;">
            Deteksi Dini Selamatkan Panen
        </span>
        <h2 class="font-display" style="font-size:34px;line-height:1.18;color:#FFFFFF;margin-bottom:10px;">
            Curiga Tanaman Mangga Terserang Penyakit?
        </h2>
        <p style="font-size:15px;color:#C7D6CE;line-height:1.7;">
            Jangan tunggu gejala meluas ke seluruh kebun. Lakukan analisis gejala secara mandiri sekarang — cepat, gratis, dan tanpa login.
        </p>
    </div>

    <a href="{{ route('konsultasi.index') }}" class="btn-mango-gold">
        Mulai Analisis Penyakit Sekarang &rarr;
    </a>
</section>
@endsection
