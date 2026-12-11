@extends('layouts.app')

@section('title', 'Data Gejala')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data Gejala</h1>
        <p class="page-subtitle">Daftar gejala klinis penyakit pada buah, daun, bunga, dan ranting mangga harum manis beserta foto referensi</p>
    </div>

    <button type="button" class="btn btn-primary" onclick="openModal('modalTambahGejala')">
        + Tambah Gejala
    </button>
</div>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 55px;">No</th>
                <th style="width: 82px;">Foto</th>
                <th style="width: 115px;">Kode Gejala</th>
                <th>Nama Gejala</th>
                <th style="width: 100px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($gejalas as $index => $g)
                <tr>
                    <td>{{ $gejalas->firstItem() + $index }}</td>
                    <td>
                        @if ($g->gambar_url)
                            <img
                                src="{{ $g->gambar_url }}"
                                alt="{{ $g->kode_gejala }}"
                                class="gejala-thumb-sm"
                                loading="lazy"
                                title="Klik untuk memperbesar"
                                onclick="openImageLightbox('{{ $g->gambar_url }}', {{ Js::from($g->kode_gejala . ' — ' . $g->nama_gejala) }}, event)"
                            >
                        @else
                            <div class="gejala-thumb-sm" style="display:inline-flex;align-items:center;justify-content:center;color:#9CA3AF;font-size:11px;cursor:default;">
                                -
                            </div>
                        @endif
                    </td>
                    <td><span class="badge badge-dark">{{ $g->kode_gejala }}</span></td>
                    <td>{{ $g->nama_gejala }}</td>
                    <td>
                        <div class="action-cell">
                            <button
                                type="button"
                                class="btn-icon"
                                title="Ubah Gejala"
                                onclick="openEditGejala({{ Js::from([
                                    'kode_gejala' => $g->kode_gejala,
                                    'nama_gejala' => $g->nama_gejala,
                                    'deskripsi' => $g->deskripsi,
                                    'gambar_url' => $g->gambar_url,
                                ]) }}, '{{ route('gejala.update', $g->id_gejala) }}')"
                            >
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                    <path d="m15 5 4 4"></path>
                                </svg>
                            </button>
                            <button
                                type="button"
                                class="btn-icon danger"
                                title="Hapus Gejala"
                                onclick="confirmDelete('{{ route('gejala.destroy', $g->id_gejala) }}', 'gejala {{ $g->kode_gejala }}')"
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
                        Belum ada data gejala.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $gejalas->links('vendor.pagination.custom') }}

<!-- Modal Tambah Gejala -->
<div class="modal-overlay" id="modalTambahGejala" role="dialog" aria-modal="true">
    <div class="modal-card">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Data Gejala</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalTambahGejala')" aria-label="Tutup">&times;</button>
        </div>
        <form action="{{ route('gejala.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="add_kode_gejala">Kode Gejala</label>
                    <input type="text" id="add_kode_gejala" name="kode_gejala" class="form-control" placeholder="Contoh: G19" maxlength="10" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="add_nama_gejala">Nama Gejala</label>
                    <textarea id="add_nama_gejala" name="nama_gejala" class="form-control" placeholder="Deskripsi gejala yang terlihat pada tanaman" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" for="add_deskripsi_gejala">Keterangan Tambahan (Opsional)</label>
                    <textarea id="add_deskripsi_gejala" name="deskripsi" class="form-control" placeholder="Catatan tambahan mengenai gejala"></textarea>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" for="add_gambar_gejala">Foto Gejala (Opsional)</label>
                    <input type="file" id="add_gambar_gejala" name="gambar" class="form-control" accept="image/jpeg,image/png,image/webp">
                    <div class="form-hint">Format JPG, PNG, atau WEBP (maks. 4 MB).</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahGejala')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ubah Gejala -->
<div class="modal-overlay" id="modalEditGejala" role="dialog" aria-modal="true">
    <div class="modal-card">
        <div class="modal-header">
            <h3 class="modal-title">Ubah Data Gejala</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalEditGejala')" aria-label="Tutup">&times;</button>
        </div>
        <form id="formEditGejala" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="edit_kode_gejala">Kode Gejala</label>
                    <input type="text" id="edit_kode_gejala" name="kode_gejala" class="form-control" maxlength="10" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_nama_gejala">Nama Gejala</label>
                    <textarea id="edit_nama_gejala" name="nama_gejala" class="form-control" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_deskripsi_gejala">Keterangan Tambahan</label>
                    <textarea id="edit_deskripsi_gejala" name="deskripsi" class="form-control"></textarea>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" for="edit_gambar_gejala">Ganti Foto Gejala (Opsional)</label>
                    <div id="editFotoPreviewWrap" style="display:none;margin-bottom:8px;">
                        <img id="editFotoPreview" src="" alt="Preview" class="gejala-thumb">
                    </div>
                    <input type="file" id="edit_gambar_gejala" name="gambar" class="form-control" accept="image/jpeg,image/png,image/webp">
                    <div class="form-hint">Biarkan kosong jika tidak ingin mengganti foto saat ini.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditGejala')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openEditGejala(data, actionUrl) {
        document.getElementById('formEditGejala').action = actionUrl;
        document.getElementById('edit_kode_gejala').value = data.kode_gejala || '';
        document.getElementById('edit_nama_gejala').value = data.nama_gejala || '';
        document.getElementById('edit_deskripsi_gejala').value = data.deskripsi || '';
        document.getElementById('edit_gambar_gejala').value = '';

        const wrap = document.getElementById('editFotoPreviewWrap');
        const img = document.getElementById('editFotoPreview');
        if (data.gambar_url) {
            img.src = data.gambar_url;
            wrap.style.display = 'block';
        } else {
            wrap.style.display = 'none';
        }

        openModal('modalEditGejala');
    }
</script>
@endpush
@endsection
