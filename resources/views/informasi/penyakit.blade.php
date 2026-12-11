@extends('layouts.public')

@section('title', 'Informasi Penyakit')

@section('content')
<div class="public-card-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Informasi Penyakit Mangga</h1>
            <p class="page-subtitle">Mengenal jenis penyakit utama pada tanaman mangga harum manis beserta gejala, foto referensi, dan cara penanganannya</p>
        </div>

        <a href="{{ route('konsultasi.index') }}" class="btn btn-primary">
            Mulai Analisis Penyakit &rarr;
        </a>
    </div>

    @if ($penyakits->isEmpty())
        <div class="alert alert-info">Belum ada data informasi penyakit.</div>
    @else
        <!-- Pill Tabs -->
        <div class="pill-tabs">
            @foreach ($penyakits as $p)
                <a
                    href="{{ route('informasi.penyakit', ['id' => $p->id_penyakit]) }}"
                    class="pill-tab {{ (int) $activeId === (int) $p->id_penyakit ? 'active' : '' }}"
                >
                    {{ $p->nama_penyakit }}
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
            @endphp
            <div class="card">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:18px;padding-bottom:14px;border-bottom:1px solid #E5E7EB;">
                    <div class="stat-icon" style="margin-bottom:0;background:#1F2328;color:#FFFFFF;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 style="font-size:20px;font-weight:700;">
                            {{ $selected->nama_penyakit }} ({{ $selected->kode_penyakit }})
                        </h2>
                        <div class="text-sm text-muted scientific-name">{{ $selected->penyebab }}</div>
                    </div>
                </div>

                <div class="detail-list">
                    <div class="detail-row">
                        <div class="detail-label">Nama Ilmiah</div>
                        <div class="scientific-name">{{ $selected->penyebab }}</div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Penyebab</div>
                        <div>Cendawan / jamur <span class="scientific-name">{{ $selected->penyebab }}</span></div>
                    </div>

                    @if ($selected->deskripsi)
                        <div class="detail-row">
                            <div class="detail-label">Deskripsi</div>
                            <div>{{ $selected->deskripsi }}</div>
                        </div>
                    @endif

                    <div class="detail-row">
                        <div class="detail-label">Gejala Utama</div>
                        <div>
                            @if ($sortedGejalas->isNotEmpty())
                                <ul class="bullet-list" style="gap:5px;">
                                    @foreach ($sortedGejalas as $np)
                                        @if ($np->gejala)
                                            <li>
                                                <strong>{{ $np->gejala->kode_gejala }}</strong> — {{ $np->gejala->nama_gejala }}
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>

                                @if ($gejalaWithPhotos->isNotEmpty())
                                    <div style="margin-top:16px;">
                                        <div class="text-xs text-muted" style="font-weight:600;margin-bottom:6px;">
                                            Contoh Foto Gejala (klik gambar untuk memperbesar):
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
                                                    </div>
                                                    <div class="symptom-gallery-body">
                                                        <span class="badge badge-dark" style="margin-bottom:4px;">{{ $np->gejala->kode_gejala }}</span>
                                                        <div class="text-xs text-muted">{{ $np->gejala->nama_gejala }}</div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @else
                                <span class="text-muted">Belum ada data gejala terkait.</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="section-title">Cara Penanganan:</h3>
                    @if ($selected->solusi && count($selected->solusi->langkah_list) > 0)
                        <ul class="bullet-list">
                            @foreach ($selected->solusi->langkah_list as $langkah)
                                <li>{{ $langkah }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">Belum ada data solusi penanganan.</p>
                    @endif
                </div>
            </div>
        @endif
    @endif
</div>
@endsection
