@extends(isset($isAdminDetail) && $isAdminDetail ? 'layouts.app' : 'layouts.public')

@section('title', isset($isAdminDetail) && $isAdminDetail ? 'Detail Riwayat Diagnosa' : 'Hasil Analisis Penyakit')

@section('content')
@php
    $adminDetail = $isAdminDetail ?? false;
    $penyakit = $hasil?->penyakit;
    $solusi = $penyakit?->solusi;
    $skorDetail = $hasil?->skor_detail ?? [];
    $isFallback = (bool) ($skorDetail['is_fallback'] ?? false);
    $lowConfidence = (bool) ($skorDetail['low_confidence'] ?? false);
    $matchedRules = $skorDetail['matched_rules'] ?? [];
    $candidates = $skorDetail['candidates'] ?? [];
    $persentase = (float) ($hasil?->persentase ?? 0);
    $firstSymptomPhoto = $konsultasi->gejalas->first(fn ($g) => $g->gambar_url)?->gambar_url;

    // Kalkulasi dashoffset SVG Circular Ring (r = 50 -> circumference ≈ 314.16)
    $circumference = 314.16;
    $dashOffset = $circumference * (1 - min(100, max(0, $persentase)) / 100);
@endphp

<div class="{{ $adminDetail ? '' : 'public-card-shell' }}">
    <div class="page-header">
        <div>
            <span class="badge badge-emerald" style="margin-bottom:8px;">Laporan Diagnosis</span>
            <h1 class="page-title">{{ $adminDetail ? 'Detail Riwayat Diagnosa' : 'Hasil Analisis Penyakit' }}</h1>
            <p class="page-subtitle">
                Tanggal: <strong>{{ $konsultasi->tanggal->format('d-m-Y H:i') }}</strong>
                &bull; Petani/Pengunjung: <strong>{{ $konsultasi->nama_peserta }}</strong>
                @if ($konsultasi->alamat_pengunjung)
                    ({{ $konsultasi->alamat_pengunjung }})
                @endif
            </p>
        </div>

        <div class="no-print" style="display:flex;gap:8px;flex-wrap:wrap;">
            @if ($adminDetail)
                <a href="{{ route('riwayat.index') }}" class="btn btn-secondary">&larr; Kembali ke Riwayat</a>
            @else
                <a href="{{ route('konsultasi.index') }}" class="btn btn-secondary">Analisis Ulang</a>
            @endif
            <button type="button" class="btn btn-outline" onclick="window.print()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect width="12" height="8" x="6" y="14"></rect>
                </svg>
                Cetak Hasil
            </button>
        </div>
    </div>

    @if (!$adminDetail)
        <div class="stepper no-print">
            <div class="step-item completed">
                <span class="step-circle">&check;</span>
                <span class="step-label">Isi Pertanyaan Gejala</span>
            </div>
            <div class="step-line completed"></div>
            <div class="step-item completed">
                <span class="step-circle">&check;</span>
                <span class="step-label">Proses Analisis</span>
            </div>
            <div class="step-line completed"></div>
            <div class="step-item active">
                <span class="step-circle">3</span>
                <span class="step-label">Hasil &amp; Solusi</span>
            </div>
        </div>
    @endif

    @if (!$hasil || !$penyakit)
        <div class="alert alert-warning">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px;">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
            <div>
                <strong>Gejala belum mencukupi.</strong>
                Gejala yang dipilih belum cukup untuk menentukan penyakit. Silakan kembali dan tambahkan gejala lain yang terlihat pada tanaman.
            </div>
        </div>
        <a href="{{ route('konsultasi.index') }}" class="btn btn-primary no-print">&larr; Kembali ke Analisis Penyakit</a>
    @else
        @if ($isFallback)
            <div class="alert alert-info">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px;">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 16v-4"></path>
                    <path d="M12 8h.01"></path>
                </svg>
                <div>
                    <strong>Catatan Inferensi:</strong> Kombinasi gejala belum memenuhi satu pun aturan (rule base) secara penuh. Sistem menggunakan perhitungan <em>fallback</em> Naive Bayes berdasarkan nilai probabilitas gejala yang dipilih.
                </div>
            </div>
        @endif

        @if ($lowConfidence)
            <div class="alert alert-warning">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px;">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
                <div>
                    <strong>Hasil kurang meyakinkan (&lt; 50%).</strong> Disarankan untuk menambahkan gejala lain yang diamati atau berkonsultasi langsung dengan penyuluh pertanian / pakar.
                </div>
            </div>
        @endif

        <!-- Editorial Result Hero + Circular SVG Confidence Ring -->
        <div class="result-hero-editorial">
            <div class="cta-organic-glow" aria-hidden="true"></div>

            <div class="result-hero-main" style="position:relative;z-index:2;">
                <div class="result-photo-arch">
                    @if ($firstSymptomPhoto)
                        <img src="{{ $firstSymptomPhoto }}" alt="{{ $penyakit->nama_penyakit }}">
                    @else
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#F6B93B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                        </svg>
                    @endif
                </div>

                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        <span class="badge" style="background:rgba(246,185,59,0.22);color:#F6B93B;">Penyakit Terdeteksi</span>
                        <span class="badge" style="background:rgba(255,255,255,0.14);color:#FFFFFF;">{{ $penyakit->kode_penyakit }}</span>
                    </div>
                    <div class="result-disease-name">
                        {{ $penyakit->nama_penyakit }}
                    </div>
                    <div class="text-sm scientific-name" style="color:#C7D6CE;">
                        Penyebab: {{ $penyakit->penyebab }}
                    </div>
                </div>
            </div>

            <!-- SVG Circular Confidence Ring -->
            <div class="confidence-ring-wrap" style="position:relative;z-index:2;" title="Tingkat Keyakinan Naive Bayes">
                <svg class="confidence-ring-svg" viewBox="0 0 120 120">
                    <circle class="confidence-ring-bg" cx="60" cy="60" r="50"></circle>
                    <circle
                        class="confidence-ring-fg {{ $lowConfidence ? 'low' : '' }}"
                        cx="60"
                        cy="60"
                        r="50"
                        stroke-dasharray="{{ $circumference }}"
                        stroke-dashoffset="{{ number_format($dashOffset, 2, '.', '') }}"
                    ></circle>
                </svg>
                <div class="confidence-ring-center">
                    <div class="confidence-ring-val">{{ number_format($persentase, 1, ',', '.') }}%</div>
                    <div class="confidence-ring-lbl">Keyakinan</div>
                </div>
            </div>
        </div>

        <!-- Quick Action Buttons -->
        <div class="no-print" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:26px;">
            <a href="{{ route('informasi.penyakit', ['id' => $penyakit->id_penyakit]) }}" class="btn btn-outline">
                Lihat Detail Penyakit
            </a>
            <button type="button" class="btn btn-outline" onclick="scrollToSolusi()">
                Solusi Penanganan
            </button>
            <a href="{{ route('konsultasi.index') }}" class="btn btn-primary">
                Analisis Penyakit Lainnya &rarr;
            </a>
        </div>

        <!-- Solusi Penanganan (Langkah Bernomor) -->
        <div class="card" id="solusiPenangananSection" style="margin-bottom: 22px;">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:14px;">
                <span class="badge badge-emerald">Rekomendasi Pakar</span>
                <h3 class="section-title" style="margin-bottom:0;">Solusi Penanganan — {{ $penyakit->nama_penyakit }}</h3>
            </div>
            @if ($solusi && count($solusi->langkah_list) > 0)
                <ol class="solution-steps">
                    @foreach ($solusi->langkah_list as $i => $langkah)
                        <li class="solution-step-item">
                            <span class="solution-step-num">{{ $i + 1 }}</span>
                            <div style="line-height:1.65;">{{ $langkah }}</div>
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="text-muted">Belum ada data solusi penanganan untuk penyakit ini.</p>
            @endif
        </div>

        <!-- Gejala yang Dipilih -->
        <div class="card" style="margin-bottom: 22px;">
            <h3 class="section-title" style="margin-bottom:14px;">Gejala yang Dipilih ({{ $konsultasi->gejalas->count() }})</h3>
            <div style="display:flex;flex-direction:column;gap:10px;">
                @foreach ($konsultasi->gejalas as $g)
                    <div style="display:flex;align-items:center;gap:12px;padding:10px 14px;border:1px solid var(--card-border);border-radius:16px;background:var(--cream-bg);">
                        @if ($g->gambar_url)
                            <img
                                src="{{ $g->gambar_url }}"
                                alt="{{ $g->kode_gejala }}"
                                class="gejala-thumb-sm"
                                loading="lazy"
                                onclick="openImageLightbox('{{ $g->gambar_url }}', {{ Js::from($g->kode_gejala . ' — ' . $g->nama_gejala) }}, event)"
                            >
                        @endif
                        <div>
                            <span class="badge badge-dark" style="font-size:11px;margin-bottom:3px;">{{ $g->kode_gejala }}</span>
                            <div class="text-sm" style="font-weight:600;">{{ $g->nama_gejala }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Perbandingan Probabilitas Semua Penyakit & Transparansi Perhitungan -->
        @if (!empty($candidates))
            <div class="card" style="margin-bottom:22px;">
                <h3 class="section-title" style="margin-bottom:14px;">Perbandingan Probabilitas Penyakit</h3>
                <div class="prob-bar-list">
                    @foreach ($candidates as $cand)
                        <div class="prob-bar-item">
                            <div class="prob-bar-header">
                                <div>
                                    <strong>{{ $cand['kode_penyakit'] }} — {{ $cand['nama_penyakit'] }}</strong>
                                    @if ($cand['is_fc_candidate'])
                                        <span class="badge badge-emerald" style="margin-left:6px;font-size:11px;">Kandidat FC</span>
                                    @endif
                                </div>
                                <strong>{{ number_format($cand['percentage'], 2, ',', '.') }}%</strong>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ min(100, max(0, $cand['percentage'])) }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <details class="card">
                <summary style="cursor:pointer;font-weight:700;font-size:15px;list-style:none;display:flex;align-items:center;justify-content:space-between;">
                    <span>Rincian Perhitungan Forward Chaining &amp; Naive Bayes</span>
                    <span class="text-xs text-muted no-print">Klik untuk membuka detail &darr;</span>
                </summary>

                <div style="margin-top:16px;">
                    <div style="margin-bottom:14px;">
                        <span class="text-sm" style="font-weight:700;">Rule Base yang Cocok (Forward Chaining):</span>
                        @if (!empty($matchedRules))
                            <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;">
                                @foreach ($matchedRules as $rKode)
                                    <span class="badge badge-emerald">{{ $rKode }}</span>
                                @endforeach
                            </div>
                        @else
                            <span class="text-sm text-muted">Tidak ada rule yang cocok 100% (menggunakan fallback Naive Bayes).</span>
                        @endif
                    </div>

                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Penyakit</th>
                                    <th>Kandidat FC</th>
                                    <th>Prior P(H)</th>
                                    <th>Skor Mentah</th>
                                    <th>Probabilitas Posterior P(H|X)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($candidates as $cand)
                                    <tr>
                                        <td>
                                            <strong>{{ $cand['kode_penyakit'] }}</strong> — {{ $cand['nama_penyakit'] }}
                                        </td>
                                        <td>
                                            @if ($cand['is_fc_candidate'])
                                                <span class="badge badge-success">Ya</span>
                                            @else
                                                <span class="badge badge-gray">Pembanding</span>
                                            @endif
                                        </td>
                                        <td>{{ number_format($cand['prior'], 2, ',', '.') }}</td>
                                        <td style="font-family:monospace;font-size:12.5px;">
                                            {{ sprintf('%.8f', $cand['raw_score']) }}
                                        </td>
                                        <td>
                                            <strong>{{ number_format($cand['percentage'], 2, ',', '.') }}%</strong>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </details>
        @endif
    @endif
</div>

@push('scripts')
<script>
    function scrollToSolusi() {
        const el = document.getElementById('solusiPenangananSection');
        if (!el) return;
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        el.style.borderColor = '#1B6B44';
        setTimeout(() => { el.style.borderColor = ''; }, 1400);
    }
</script>
@endpush
@endsection
