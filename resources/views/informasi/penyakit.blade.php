@extends('layouts.public')

@section('title', 'Informasi Penyakit')

@section('content')
<div class="public-card-shell">
    <div class="page-header">
        <div>
            <span class="badge badge-emerald" style="margin-bottom:8px;">Ensiklopedia Penyakit</span>
            <h1 class="page-title">Informasi Penyakit Mangga</h1>
            <p class="page-subtitle">Pelajari penyebab, gejala klinis beserta foto lapangan, dan panduan pengendalian setiap penyakit mangga harum manis</p>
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
                    aria-selected="{{ (int) $activeId === (int) $p->id_penyakit ? 'true' : 'false' }}"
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

            <div class="card" style="padding: 26px;">
                <!-- Header Penyakit -->
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:22px;padding-bottom:18px;border-bottom:1px solid #EFF3F1;">
                    <div style="display:flex;align-items:center;gap:14px;">
                        @if ($coverPhoto)
                            <div
                                class="thumb-zoom-wrap"
                                style="width:68px;height:68px;border-radius:14px;"
                                onclick="openImageLightbox('{{ $coverPhoto }}', {{ Js::from($selected->nama_penyakit . ' (' . $selected->penyebab . ')') }}, event)"
                            >
                                <img src="{{ $coverPhoto }}" alt="{{ $selected->nama_penyakit }}" class="gejala-thumb" loading="lazy">
                            </div>
                        @else
                            <div class="info-banner-icon" style="width:56px;height:56px;">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                <span class="badge badge-emerald">{{ $selected->kode_penyakit }}</span>
                                <span class="text-xs text-muted">{{ $sortedGejalas->count() }} gejala terkait</span>
                            </div>
                            <h2 style="font-size:23px;font-weight:800;letter-spacing:-0.02em;margin-top:4px;">
                                {{ $selected->nama_penyakit }}
                            </h2>
                            <div class="text-sm text-muted scientific-name">{{ $selected->penyebab }}</div>
                        </div>
                    </div>

                    <a href="{{ route('konsultasi.index') }}" class="btn btn-outline btn-sm">
                        Cek Gejala di Tanaman Saya &rarr;
                    </a>
                </div>

                <!-- Detail Informasi -->
                <div class="detail-list">
                    <div class="detail-row">
                        <div class="detail-label">Nama Ilmiah</div>
                        <div class="scientific-name" style="font-weight:600;">{{ $selected->penyebab }}</div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Patogen Penyebab</div>
                        <div>Cendawan / jamur <span class="scientific-name">{{ $selected->penyebab }}</span></div>
                    </div>

                    @if ($selected->deskripsi)
                        <div class="detail-row">
                            <div class="detail-label">Ringkasan</div>
                            <div style="line-height:1.68;">{{ $selected->deskripsi }}</div>
                        </div>
                    @endif

                    <div class="detail-row" style="border-bottom:none;padding-bottom:0;">
                        <div class="detail-label">Gejala Utama</div>
                        <div>
                            @if ($sortedGejalas->isNotEmpty())
                                <ul class="bullet-list" style="gap:6px;">
                                    @foreach ($sortedGejalas as $np)
                                        @if ($np->gejala)
                                            <li>
                                                <strong style="color:var(--brand-700);">{{ $np->gejala->kode_gejala }}</strong>
                                                — {{ $np->gejala->nama_gejala }}
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-muted">Belum ada data gejala terkait.</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Galeri Foto Gejala Cloudinary -->
                @if ($gejalaWithPhotos->isNotEmpty())
                    <div style="margin: 24px 0; padding-top: 20px; border-top: 1px solid #EFF3F1;">
                        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:6px;">
                            <h3 class="section-title" style="margin-bottom:0;">Galeri Foto Gejala — {{ $selected->nama_penyakit }}</h3>
                            <span class="text-xs text-muted">Klik foto mana saja untuk memperbesar</span>
                        </div>
                        <div class="symptom-gallery-grid">
                            @foreach ($gejalaWithPhotos as $np)
                                <div class="symptom-gallery-card">
                                    <div
                                        class="symptom-gallery-img-wrap"
                                        onclick="openImageLightbox('{{ $np->gejala->gambar_url }}', {{ Js::from($np->gejala->kode_gejala . ' — ' . $np->gejala->nama_gejala) }}, event)"
                                    >
                                        <img
                                            src="{{ $np->gejala->gambar_url }}"
                                            alt="{{ $np->gejala->kode_gejala }}"
                                            class="symptom-gallery-img"
                                            loading="lazy"
                                        >
                                        <span class="thumb-zoom-badge" title="Perbesar">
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

                <!-- Cara Penanganan (Langkah Bernomor) -->
                <div style="padding-top: 20px; border-top: 1px solid #EFF3F1;">
                    <h3 class="section-title" style="margin-bottom:14px;">Cara Penanganan &amp; Pengendalian</h3>
                    @if ($selected->solusi && count($selected->solusi->langkah_list) > 0)
                        <ol class="solution-steps">
                            @foreach ($selected->solusi->langkah_list as $i => $langkah)
                                <li class="solution-step-item">
                                    <span class="solution-step-num">{{ $i + 1 }}</span>
                                    <div style="line-height:1.6;">{{ $langkah }}</div>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="text-muted">Belum ada data solusi penanganan.</p>
                    @endif
                </div>
            </div>
        @endif
    @endif
</div>
@endsection
