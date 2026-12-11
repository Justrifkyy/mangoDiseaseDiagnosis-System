@extends('layouts.app')

@section('title', 'Data Penyakit')

@section('content')
@php
    $isAdmin = auth()->user()->isAdmin();
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Data Penyakit</h1>
        <p class="page-subtitle">Daftar penyakit tanaman mangga harum manis yang terdaftar dalam basis pengetahuan</p>
    </div>

    @if ($isAdmin)
        <button type="button" class="btn btn-primary" onclick="openModal('modalTambahPenyakit')">
            + Tambah Penyakit
        </button>
    @endif
</div>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 60px;">No</th>
                <th style="width: 130px;">Kode Penyakit</th>
                <th>Nama Penyakit</th>
                <th>Penyebab</th>
                <th style="width: 110px;">Prior P(H)</th>
                @if ($isAdmin)
                    <th style="width: 100px;">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($penyakits as $index => $p)
                <tr>
                    <td>{{ $penyakits->firstItem() + $index }}</td>
                    <td><span class="badge badge-dark">{{ $p->kode_penyakit }}</span></td>
                    <td>
                        <strong>{{ $p->nama_penyakit }}</strong>
                        @if ($p->deskripsi)
                            <div class="text-xs text-muted" style="margin-top:2px;">{{ \Illuminate\Support\Str::limit($p->deskripsi, 90) }}</div>
                        @endif
                    </td>
                    <td><span class="scientific-name">{{ $p->penyebab }}</span></td>
                    <td>{{ number_format($p->nilai_prior, 2, ',', '.') }}</td>
                    @if ($isAdmin)
                        <td>
                            <div class="action-cell">
                                <button
                                    type="button"
                                    class="btn-icon"
                                    title="Ubah Penyakit"
                                    onclick="openEditPenyakit({{ Js::from($p) }}, '{{ route('penyakit.update', $p->id_penyakit) }}')"
                                >
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                        <path d="m15 5 4 4"></path>
                                    </svg>
                                </button>
                                <button
                                    type="button"
                                    class="btn-icon danger"
                                    title="Hapus Penyakit"
                                    onclick="confirmDelete('{{ route('penyakit.destroy', $p->id_penyakit) }}', 'penyakit {{ $p->kode_penyakit }} - {{ $p->nama_penyakit }}')"
                                >
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $isAdmin ? 6 : 5 }}" class="text-muted" style="text-align:center;padding:28px;">
                        Belum ada data penyakit.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $penyakits->links('vendor.pagination.custom') }}

@if ($isAdmin)
    <!-- Modal Tambah Penyakit -->
    <div class="modal-overlay" id="modalTambahPenyakit" role="dialog" aria-modal="true">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Data Penyakit</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalTambahPenyakit')" aria-label="Tutup">&times;</button>
            </div>
            <form action="{{ route('penyakit.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="add_kode_penyakit">Kode Penyakit</label>
                        <input type="text" id="add_kode_penyakit" name="kode_penyakit" class="form-control" placeholder="Contoh: P04" maxlength="10" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="add_nama_penyakit">Nama Penyakit</label>
                        <input type="text" id="add_nama_penyakit" name="nama_penyakit" class="form-control" placeholder="Nama penyakit mangga" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="add_penyebab">Penyebab (Nama Ilmiah)</label>
                        <input type="text" id="add_penyebab" name="penyebab" class="form-control" placeholder="Contoh: Colletotrichum gloeosporioides" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="add_deskripsi">Deskripsi</label>
                        <textarea id="add_deskripsi" name="deskripsi" class="form-control" placeholder="Penjelasan singkat tentang penyakit"></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label" for="add_nilai_prior">Nilai Prior P(H)</label>
                        <input type="number" id="add_nilai_prior" name="nilai_prior" class="form-control" step="0.01" min="0" max="1" value="0.33" required>
                        <div class="form-hint">Nilai probabilitas awal antara 0 hingga 1 (default: 0.33).</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahPenyakit')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ubah Penyakit -->
    <div class="modal-overlay" id="modalEditPenyakit" role="dialog" aria-modal="true">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title">Ubah Data Penyakit</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalEditPenyakit')" aria-label="Tutup">&times;</button>
            </div>
            <form id="formEditPenyakit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="edit_kode_penyakit">Kode Penyakit</label>
                        <input type="text" id="edit_kode_penyakit" name="kode_penyakit" class="form-control" maxlength="10" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit_nama_penyakit">Nama Penyakit</label>
                        <input type="text" id="edit_nama_penyakit" name="nama_penyakit" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit_penyebab">Penyebab (Nama Ilmiah)</label>
                        <input type="text" id="edit_penyebab" name="penyebab" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit_deskripsi">Deskripsi</label>
                        <textarea id="edit_deskripsi" name="deskripsi" class="form-control"></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label" for="edit_nilai_prior">Nilai Prior P(H)</label>
                        <input type="number" id="edit_nilai_prior" name="nilai_prior" class="form-control" step="0.01" min="0" max="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditPenyakit')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openEditPenyakit(data, actionUrl) {
            document.getElementById('formEditPenyakit').action = actionUrl;
            document.getElementById('edit_kode_penyakit').value = data.kode_penyakit || '';
            document.getElementById('edit_nama_penyakit').value = data.nama_penyakit || '';
            document.getElementById('edit_penyebab').value = data.penyebab || '';
            document.getElementById('edit_deskripsi').value = data.deskripsi || '';
            document.getElementById('edit_nilai_prior').value = data.nilai_prior ?? 0.33;
            openModal('modalEditPenyakit');
        }
    </script>
    @endpush
@endif
@endsection
