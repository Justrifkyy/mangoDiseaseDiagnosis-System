@extends('layouts.app')

@section('title', 'Riwayat Diagnosa')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Riwayat Diagnosa</h1>
        <p class="page-subtitle">Daftar seluruh hasil analisis penyakit yang dilakukan oleh petani dan pengunjung</p>
    </div>

    <form action="{{ route('riwayat.index') }}" method="GET" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <input
            type="date"
            name="tanggal"
            class="form-control"
            style="width:auto;"
            value="{{ request('tanggal') }}"
            aria-label="Filter tanggal"
        >
        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        @if (request('tanggal'))
            <a href="{{ route('riwayat.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
    </form>
</div>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 55px;">No</th>
                <th style="width: 145px;">Tanggal</th>
                <th>Petani / Pengunjung</th>
                <th>Penyakit Terdeteksi</th>
                <th style="width: 145px;">Tingkat Keyakinan</th>
                <th style="width: 100px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($riwayats as $index => $item)
                @php
                    $hasil = $item->hasilDiagnosis;
                @endphp
                <tr>
                    <td>{{ $riwayats->firstItem() + $index }}</td>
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
                            <span class="text-xs text-muted">({{ $hasil->penyakit->kode_penyakit }})</span>
                        @else
                            <span class="text-muted">Gejala belum cukup</span>
                        @endif
                    </td>
                    <td>
                        @if ($hasil && $hasil->penyakit)
                            <span class="badge badge-dark">{{ number_format($hasil->persentase, 2, ',', '.') }}%</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <div class="action-cell">
                            <a href="{{ route('riwayat.show', $item->id_konsultasi) }}" class="btn-icon" title="Lihat Detail">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </a>
                            <button
                                type="button"
                                class="btn-icon danger"
                                title="Hapus Riwayat"
                                onclick="confirmDelete('{{ route('riwayat.destroy', $item->id_konsultasi) }}', 'riwayat diagnosa tanggal {{ $item->tanggal->format('d-m-Y') }}')"
                            >
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-muted" style="text-align:center;padding:32px;">
                        Belum ada riwayat diagnosa yang tercatat.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $riwayats->links('vendor.pagination.custom') }}
@endsection
