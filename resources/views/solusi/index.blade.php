@extends('layouts.app')

@section('title', 'Solusi Penanganan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Solusi Penanganan</h1>
        <p class="page-subtitle">Rekomendasi langkah pengendalian dan penanganan untuk setiap penyakit mangga harum manis</p>
    </div>

    <button type="button" class="btn btn-primary" onclick="openModal('modalTambahSolusi')">
        + Tambah Solusi
    </button>
</div>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 60px;">No</th>
                <th style="width: 120px;">Kode Solusi</th>
                <th style="width: 190px;">Penyakit</th>
                <th>Penanganan</th>
                <th style="width: 100px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($solusis as $index => $s)
                <tr>
                    <td>{{ $solusis->firstItem() + $index }}</td>
                    <td><span class="badge badge-dark">{{ $s->kode_solusi }}</span></td>
                    <td>
                        @if ($s->penyakit)
                            <strong>{{ $s->penyakit->nama_penyakit }}</strong>
                            <div class="text-xs text-muted">{{ $s->penyakit->kode_penyakit }}</div>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <ul class="bullet-list" style="gap: 4px; font-size: 13.5px;">
                            @foreach ($s->langkah_list as $langkah)
                                <li>{{ $langkah }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <div class="action-cell">
                            <button
                                type="button"
                                class="btn-icon"
                                title="Ubah Solusi"
                                onclick="openEditSolusi({{ Js::from($s) }}, '{{ route('solusi.update', $s->id_solusi) }}')"
                            >
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                    <path d="m15 5 4 4"></path>
                                </svg>
                            </button>
                            <button
                                type="button"
                                class="btn-icon danger"
                                title="Hapus Solusi"
                                onclick="confirmDelete('{{ route('solusi.destroy', $s->id_solusi) }}', 'solusi {{ $s->kode_solusi }}')"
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
                    <td colspan="5" class="text-muted" style="text-align:center;padding:28px;">
                        Belum ada data solusi penanganan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $solusis->links('vendor.pagination.custom') }}

<!-- Modal Tambah Solusi -->
<div class="modal-overlay" id="modalTambahSolusi" role="dialog" aria-modal="true">
    <div class="modal-card">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Solusi Penanganan</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalTambahSolusi')" aria-label="Tutup">&times;</button>
        </div>
        <form action="{{ route('solusi.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="add_kode_solusi">Kode Solusi</label>
                    <input type="text" id="add_kode_solusi" name="kode_solusi" class="form-control" placeholder="Contoh: S04" maxlength="10" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="add_solusi_penyakit">Penyakit</label>
                    <select id="add_solusi_penyakit" name="id_penyakit" class="form-control" required>
                        <option value="" disabled selected>Pilih Penyakit</option>
                        @foreach ($penyakits as $p)
                            <option value="{{ $p->id_penyakit }}">{{ $p->kode_penyakit }} — {{ $p->nama_penyakit }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" for="add_deskripsi_solusi">Deskripsi Penanganan</label>
                    <textarea id="add_deskripsi_solusi" name="deskripsi_solusi" class="form-control" rows="5" placeholder="Tulis langkah penanganan dipisah titik koma (;) atau baris baru" required></textarea>
                    <div class="form-hint">Pisahkan setiap langkah dengan titik koma (;) atau baris baru agar tampil rapi sebagai daftar poin.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahSolusi')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ubah Solusi -->
<div class="modal-overlay" id="modalEditSolusi" role="dialog" aria-modal="true">
    <div class="modal-card">
        <div class="modal-header">
            <h3 class="modal-title">Ubah Solusi Penanganan</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalEditSolusi')" aria-label="Tutup">&times;</button>
        </div>
        <form id="formEditSolusi" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="edit_kode_solusi">Kode Solusi</label>
                    <input type="text" id="edit_kode_solusi" name="kode_solusi" class="form-control" maxlength="10" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_solusi_penyakit">Penyakit</label>
                    <select id="edit_solusi_penyakit" name="id_penyakit" class="form-control" required>
                        @foreach ($penyakits as $p)
                            <option value="{{ $p->id_penyakit }}">{{ $p->kode_penyakit }} — {{ $p->nama_penyakit }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" for="edit_deskripsi_solusi">Deskripsi Penanganan</label>
                    <textarea id="edit_deskripsi_solusi" name="deskripsi_solusi" class="form-control" rows="5" required></textarea>
                    <div class="form-hint">Pisahkan setiap langkah dengan titik koma (;) atau baris baru.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditSolusi')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openEditSolusi(data, actionUrl) {
        document.getElementById('formEditSolusi').action = actionUrl;
        document.getElementById('edit_kode_solusi').value = data.kode_solusi || '';
        document.getElementById('edit_solusi_penyakit').value = data.id_penyakit || '';
        document.getElementById('edit_deskripsi_solusi').value = data.deskripsi_solusi || '';
        openModal('modalEditSolusi');
    }
</script>
@endpush
@endsection
