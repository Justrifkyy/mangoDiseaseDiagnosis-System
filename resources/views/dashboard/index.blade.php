@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard Admin</h1>
            <p class="page-subtitle">
                Selamat datang, <strong>{{ $user->name }}</strong> &bull; Kelola basis pengetahuan &amp; pantau hasil analisis petani
            </p>
        </div>

        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="{{ route('home') }}" class="btn btn-outline">Lihat Beranda Publik</a>
            <a href="{{ route('rule-base.index') }}" class="btn btn-primary">Kelola Rule Base</a>
        </div>
    </div>

    <!-- Stat Cards Admin -->
    <div class="stat-grid">
        <a href="{{ route('penyakit.index') }}" class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                </svg>
            </div>
            <div class="stat-value">{{ $stats['total_penyakit'] }}</div>
            <div class="stat-label">Penyakit</div>
        </a>

        <a href="{{ route('gejala.index') }}" class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect>
                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                    <path d="M12 11h4"></path>
                    <path d="M12 16h4"></path>
                    <path d="M8 11h.01"></path>
                    <path d="M8 16h.01"></path>
                </svg>
            </div>
            <div class="stat-value">{{ $stats['total_gejala'] }}</div>
            <div class="stat-label">Gejala</div>
        </a>

        <a href="{{ route('rule-base.index') }}" class="stat-card">
            <div class="stat-icon amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                </svg>
            </div>
            <div class="stat-value">{{ $stats['total_rule'] }}</div>
            <div class="stat-label">Rule Base</div>
        </a>

        <a href="{{ route('solusi.index') }}" class="stat-card">
            <div class="stat-icon amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"></path>
                    <path d="M9 18h6"></path>
                    <path d="M10 22h4"></path>
                </svg>
            </div>
            <div class="stat-value">{{ $stats['total_solusi'] }}</div>
            <div class="stat-label">Solusi</div>
        </a>
    </div>

    <!-- Info Banner Card -->
    <div class="info-banner-card" style="margin-bottom: 24px;">
        <div class="info-banner-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
            </svg>
        </div>
        <div>
            <h2 class="section-title" style="margin-bottom: 6px;">Sistem Pakar Penyakit Mangga Harum Manis</h2>
            <p class="text-muted" style="line-height: 1.65;">
                Sistem ini digunakan untuk membantu petani mendiagnosis penyakit tanaman mangga harum manis secara terbuka tanpa login menggunakan metode inferensi Forward Chaining dan perhitungan probabilitas Naive Bayes. Total analisis tercatat: <strong>{{ $stats['total_konsultasi'] }}</strong>.
            </p>
        </div>
    </div>

    <!-- Recent Consultations -->
    <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
            <h2 class="section-title" style="margin-bottom:0;">Riwayat Diagnosa Terbaru</h2>
            <a href="{{ route('riwayat.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Petani / Pengunjung</th>
                        <th>Penyakit Terdeteksi</th>
                        <th>Tingkat Keyakinan</th>
                        <th style="width: 80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatTerbaru as $item)
                        @php
                            $hasil = $item->hasilDiagnosis;
                        @endphp
                        <tr>
                            <td>{{ $item->tanggal->format('d-m-Y H:i') }}</td>
                            <td>
                                <strong>{{ $item->nama_peserta }}</strong>
                                @if ($item->alamat_pengunjung)
                                    <div class="text-xs text-muted">{{ $item->alamat_pengunjung }}</div>
                                @endif
                            </td>
                            <td>
                                @if ($hasil && $hasil->penyakit)
                                    <strong>{{ $hasil->penyakit->nama_penyakit }}</strong>
                                    <span class="text-muted text-xs">({{ $hasil->penyakit->kode_penyakit }})</span>
                                @else
                                    <span class="text-muted">Tidak terdeteksi</span>
                                @endif
                            </td>
                            <td>
                                @if ($hasil && $hasil->penyakit)
                                    <span class="badge badge-dark">{{ number_format($hasil->persentase, 2, ',', '.') }}%</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('riwayat.show', $item->id_konsultasi) }}" class="btn-icon" title="Lihat Detail">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted" style="text-align:center;padding:24px;">
                                Belum ada riwayat analisis dari petani atau pengunjung.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
