@extends('layouts.public')

@section('title', 'Informasi Penyakit')

@section('content')
<div class="public-card-shell">
    <div class="page-header">
        <div>
            <span class="badge badge-emerald" style="margin-bottom:8px;">Ensiklopedia Penyakit</span>
            <h1 class="page-title">Informasi Penyakit Mangga</h1>
            <p class="page-subtitle">Eksplorasi karakteristik penyakit, galeri filmstrip foto gejala asli lapangan, dan panduan pengendaliannya</p>
        </div>

        <a href="{{ route('konsultasi.index') }}" class="btn btn-primary">
            Mulai Analisis Penyakit &rarr;
        </a>
    </div>

    @if ($penyakits->isEmpty())
        <div class="alert alert-info">Belum ada data informasi penyakit.</div>
    @else
        <!-- Pill Tabs -->
        <div class="pill-tabs" role="tablist">
            @foreach ($penyakits as $p)
                <a
                    href="{{ route('informasi.penyakit', ['id' => $p->id_penyakit]) }}"
                    class="pill-tab {{ (int) $activeId === (int) $p->id_penyakit ? 'active' : '' }}"
                    role="tab"
                >
                    <span>{{ $p->kode_penyakit }}</span>
                    <span>&bull;</span>
                    <span>{{ $p->nama_penyakit }}</span>
                </a>
            @endforeach
        </div>

        @php
            $selected = $penyakits->firstWhere('id_penyakit', (int) $activeId) ?? $penyakits->first();
        @endphp

        @if ($selected)
            @php
                $sortedGejalas = $selected->nilaiProbabilitas->sortBy(fn ($np) => $np->gejala->kode_gejala ?? '');
                $gejalaWithPhotos = $sortedGejalas->filter(fn ($np) => $np->gejala && $np->gejala->gambar_url);
                $coverPhoto = $selected->nilaiProbabilitas
                    ->sortByDesc('nilai_probabilitas')
                    ->first(fn ($np) => $np->gejala && $np->gejala->gambar_url)?->gejala?->gambar_url;
            @endphp

            <!-- Organic Feature Header Banner -->
            <div class="result-hero-editorial" style="margin-bottom:28px;">
                <div class="cta-organic-glow" aria-hidden="true"></div>
                <div class="result-hero-main" style="position:relative;z-index:2;">
                    @if ($coverPhoto)
                        <div
                            class="result-photo-arch"
                            style="cursor:zoom-in;"
                            onclick="openImageLightbox('{{ $coverPhoto }}', {{ Js::from($selected->nama_penyakit . ' (' . $selected->penyebab . ')') }}, event)"
                        >
                            <img src="{{ $coverPhoto }}" alt="{{ $selected->nama_penyakit }}" loading="lazy">
                        </div>
                    @endif
                    <div>
                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            <span class="badge" style="background:rgba(246,185,59,0.22);color:#F6B93B;">{{ $selected->kode_penyakit }}</span>
                            <span class="badge" style="background:rgba(255,255,255,0.14);color:#D1DDD6;">{{ $sortedGejalas->count() }} Gejala Terkait</span>
                        </div>
                        <h2 class="result-disease-name">{{ $selected->nama_penyakit }}</h2>
                        <div class="scientific-name" style="color:#86EFAC;font-size:15px;">
                            Cendawan / Jamur {{ $selected->penyebab }}
                        </div>
                    </div>
                </div>

                <a href="{{ route('konsultasi.index') }}" class="btn-mango-gold" style="padding:11px 20px;font-size:13.5px;">
                    Cek Gejala Ini &rarr;
                </a>
            </div>

            <!-- Horizontal Scroll-Snap Photo Filmstrip (Bukan Grid Foto Kaku!) -->
            @if ($gejalaWithPhotos->isNotEmpty())
                <div style="margin-bottom: 30px;">
                    <div class="filmstrip-header">
                        <div>
                            <h3 class="section-title" style="margin-bottom:2px;">Galeri Filmstrip Foto Gejala</h3>
                            <p class="text-xs text-muted">Geser menyamping atau gunakan tombol panah &bull; Klik foto untuk memperbesar</p>
                        </div>
                        <div style="display:flex;gap:6px;">
                            <button type="button" class="btn btn-secondary btn-sm" onclick="scrollFilmstrip(-300)" aria-label="Geser kiri">&larr;</button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="scrollFilmstrip(300)" aria-label="Geser kanan">&rarr;</button>
                        </div>
                    </div>

                    <div class="filmstrip-track" id="symptomFilmstrip">
                        @foreach ($gejalaWithPhotos as $np)
                            <div class="filmstrip-item">
                                <div
                                    class="filmstrip-photo"
                                    onclick="openImageLightbox('{{ $np->gejala->gambar_url }}', {{ Js::from($np->gejala->kode_gejala . ' — ' . $np->gejala->nama_gejala) }}, event)"
                                >
                                    <img
                                        src="{{ $np->gejala->gambar_url }}"
                                        alt="{{ $np->gejala->kode_gejala }}"
                                        loading="lazy"
                                    >
                                    <span class="thumb-zoom-badge">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                            <line x1="11" y1="8" x2="11" y2="14"></line>
                                            <line x1="8" y1="11" x2="14" y2="11"></line>
                                        </svg>
                                    </span>
                                </div>
                                <div class="symptom-gallery-body">
                                    <span class="badge badge-emerald" style="margin-bottom:5px;">{{ $np->gejala->kode_gejala }}</span>
                                    <div class="text-xs text-muted">{{ $np->gejala->nama_gejala }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Ringkasan & Gejala Utama -->
            <div style="margin-bottom: 28px; padding-top: 22px; border-top: 1px dashed var(--card-border);">
                <div class="detail-list" style="margin-bottom:0;">
                    @if ($selected->deskripsi)
                        <div class="detail-row">
                            <div class="detail-label">Ringkasan Penyakit</div>
                            <div style="line-height:1.72;">{{ $selected->deskripsi }}</div>
                        </div>
                    @endif
                    <div class="detail-row" style="border-bottom:none;padding-bottom:0;">
                        <div class="detail-label">Daftar Gejala Klinis</div>
                        <div>
                            <ul class="bullet-list" style="gap:6px;">
                                @foreach ($sortedGejalas as $np)
                                    @if ($np->gejala)
                                        <li>
                                            <strong style="color:var(--leaf-700);">{{ $np->gejala->kode_gejala }}</strong>
                                            — {{ $np->gejala->nama_gejala }}
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cara Penanganan (Langkah Bernomor) -->
            <div style="padding-top: 22px; border-top: 1px dashed var(--card-border);">
                <h3 class="section-title" style="margin-bottom:14px;">Langkah Penanganan &amp; Pengendalian</h3>
                @if ($selected->solusi && count($selected->solusi->langkah_list) > 0)
                    <ol class="solution-steps">
                        @foreach ($selected->solusi->langkah_list as $i => $langkah)
                            <li class="solution-step-item">
                                <span class="solution-step-num">{{ $i + 1 }}</span>
                                <div style="line-height:1.65;">{{ $langkah }}</div>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <p class="text-muted">Belum ada data solusi penanganan.</p>
                @endif
            </div>
        @endif
    @endif
</div>

@push('scripts')
<script>
    function scrollFilmstrip(delta) {
        const track = document.getElementById('symptomFilmstrip');
        if (track) track.scrollBy({ left: delta, behavior: 'smooth' });
    }
</script>
@endpush
@endsection
