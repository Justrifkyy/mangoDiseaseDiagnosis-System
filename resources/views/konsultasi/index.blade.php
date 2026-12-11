@extends('layouts.public')

@section('title', 'Analisis Penyakit')

@section('content')
<div class="public-card-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Analisis Penyakit Mangga</h1>
            <p class="page-subtitle">Jawab pertanyaan gejala di bawah ini sesuai kondisi yang terlihat pada tanaman mangga harum manis Anda</p>
        </div>
    </div>

    <!-- 3-Step Stepper -->
    <div class="stepper">
        <div class="step-item active">
            <span class="step-circle">1</span>
            <span class="step-label">Isi Pertanyaan Gejala</span>
        </div>
        <div class="step-line"></div>
        <div class="step-item">
            <span class="step-circle">2</span>
            <span class="step-label">Proses Analisis</span>
        </div>
        <div class="step-line"></div>
        <div class="step-item">
            <span class="step-circle">3</span>
            <span class="step-label">Hasil &amp; Solusi</span>
        </div>
    </div>

    <form id="formKonsultasi" action="{{ route('konsultasi.proses') }}" method="POST">
        @csrf

        <!-- Data Pengunjung / Petani (Opsional) -->
        <div class="guest-info-grid">
            <div>
                <label class="form-label" for="nama_pengunjung">Nama Petani / Pengunjung <span class="text-muted" style="font-weight:400;">(Opsional)</span></label>
                <input
                    type="text"
                    id="nama_pengunjung"
                    name="nama_pengunjung"
                    class="form-control"
                    placeholder="Contoh: Pak Rahman"
                    value="{{ old('nama_pengunjung') }}"
                    maxlength="100"
                >
            </div>
            <div>
                <label class="form-label" for="alamat_pengunjung">Lokasi Kebun / Dusun <span class="text-muted" style="font-weight:400;">(Opsional)</span></label>
                <input
                    type="text"
                    id="alamat_pengunjung"
                    name="alamat_pengunjung"
                    class="form-control"
                    placeholder="Contoh: Desa A'bbulosibatang, Maros"
                    value="{{ old('alamat_pengunjung') }}"
                    maxlength="255"
                >
            </div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
            <div>
                <h2 class="section-title" style="margin-bottom:2px;">Pertanyaan Gejala yang Dialami Tanaman:</h2>
                <p class="text-xs text-muted">Klik pada setiap gejala yang muncul di tanaman mangga Anda untuk menandai <strong>Ya, Dialami</strong>.</p>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                <span class="badge badge-dark" id="selectedCounter">0 gejala dipilih</span>
                <button type="button" class="btn btn-outline btn-sm" id="btnResetGejala" style="display:none;">
                    Reset Pilihan
                </button>
            </div>
        </div>

        <!-- Client-side Search -->
        <div class="form-group">
            <div class="input-icon-wrap">
                <span class="input-icon-left">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                </span>
                <input
                    type="text"
                    id="searchGejala"
                    class="form-control has-left-icon"
                    placeholder="Cari gejala berdasarkan kode atau kata kunci (mis. buah, daun, tepung, hitam, hama)..."
                >
            </div>
        </div>

        <!-- Client-side validation alert -->
        <div id="clientValidationAlert" class="alert alert-danger" style="display:none;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div>Pilih minimal satu gejala terlebih dahulu sebelum memproses analisis penyakit.</div>
        </div>

        <!-- Question Cards List -->
        <div class="symptom-list" id="symptomList" style="max-height: none;">
            @foreach ($gejalas as $idx => $g)
                @php
                    $isChecked = in_array($g->id_gejala, old('gejala', []));
                @endphp
                <label class="question-card {{ $isChecked ? 'checked' : '' }}" data-search="{{ strtolower($g->kode_gejala . ' ' . $g->nama_gejala) }}">
                    <div class="question-left">
                        <input
                            type="checkbox"
                            name="gejala[]"
                            value="{{ $g->id_gejala }}"
                            class="gejala-checkbox"
                            {{ $isChecked ? 'checked' : '' }}
                        >
                        @if ($g->gambar_url)
                            <img
                                src="{{ $g->gambar_url }}"
                                alt="{{ $g->kode_gejala }} - {{ $g->nama_gejala }}"
                                class="gejala-thumb"
                                loading="lazy"
                                title="Klik untuk memperbesar foto"
                                onclick="openImageLightbox('{{ $g->gambar_url }}', {{ Js::from($g->kode_gejala . ' — ' . $g->nama_gejala) }}, event)"
                            >
                        @endif
                        <div>
                            <div class="text-xs text-muted" style="margin-bottom:2px;">
                                Pertanyaan {{ $idx + 1 }} &bull; <strong>{{ $g->kode_gejala }}</strong>
                                @if ($g->gambar_url)
                                    &bull; <span>Klik foto untuk perbesar</span>
                                @endif
                            </div>
                            <div style="font-weight:500;color:#111827;">
                                Apakah terdapat gejala: {{ $g->nama_gejala }}?
                            </div>
                        </div>
                    </div>
                    <span class="question-status-pill">
                        {{ $isChecked ? 'Ya, Dialami' : 'Tidak' }}
                    </span>
                </label>
            @endforeach
        </div>

        <div id="emptySearchState" class="text-muted" style="display:none;text-align:center;padding:24px;">
            Tidak ada pertanyaan gejala yang cocok dengan kata kunci pencarian.
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-top:24px;padding-top:18px;border-top:1px solid #E5E7EB;">
            <p class="text-xs text-muted">
                Tips: Pilih minimal 2 gejala yang sesuai kondisi di kebun agar penelusuran rule Forward Chaining berjalan optimal.
            </p>
            <button type="submit" class="btn btn-primary" style="padding: 11px 24px;">
                Proses Analisis Penyakit &rarr;
            </button>
        </div>
    </form>
</div>

<!-- Step 2 Loading Overlay -->
<div class="loading-overlay" id="prosesLoadingOverlay">
    <div class="loading-box">
        <div class="spinner"></div>
        <h3 class="modal-title" style="margin-bottom:8px;">Menganalisis Gejala</h3>
        <p class="text-muted text-sm">
            Sistem sedang menelusuri aturan Forward Chaining dan menghitung probabilitas Naive Bayes...
        </p>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchGejala');
        const items = Array.from(document.querySelectorAll('#symptomList .question-card'));
        const checkboxes = Array.from(document.querySelectorAll('.gejala-checkbox'));
        const counterEl = document.getElementById('selectedCounter');
        const resetBtn = document.getElementById('btnResetGejala');
        const emptyState = document.getElementById('emptySearchState');
        const clientAlert = document.getElementById('clientValidationAlert');
        const form = document.getElementById('formKonsultasi');
        const loadingOverlay = document.getElementById('prosesLoadingOverlay');

        function updateCounter() {
            let count = 0;
            checkboxes.forEach(function (cb) {
                const parent = cb.closest('.question-card');
                const pill = parent.querySelector('.question-status-pill');
                if (cb.checked) {
                    count++;
                    parent.classList.add('checked');
                    if (pill) pill.textContent = 'Ya, Dialami';
                } else {
                    parent.classList.remove('checked');
                    if (pill) pill.textContent = 'Tidak';
                }
            });
            counterEl.textContent = count + ' gejala dipilih';
            resetBtn.style.display = count > 0 ? 'inline-flex' : 'none';
            if (count > 0) {
                clientAlert.style.display = 'none';
            }
        }

        checkboxes.forEach(function (cb) {
            cb.addEventListener('change', updateCounter);
        });

        resetBtn.addEventListener('click', function () {
            checkboxes.forEach(function (cb) {
                cb.checked = false;
            });
            updateCounter();
        });

        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            let visibleCount = 0;
            items.forEach(function (item) {
                const hay = item.getAttribute('data-search') || '';
                const match = !q || hay.includes(q);
                item.style.display = match ? 'flex' : 'none';
                if (match) visibleCount++;
            });
            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
        });

        form.addEventListener('submit', function (e) {
            const checkedCount = checkboxes.filter(cb => cb.checked).length;
            if (checkedCount < 1) {
                e.preventDefault();
                clientAlert.style.display = 'flex';
                clientAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            loadingOverlay.classList.add('open');
        });

        updateCounter();
    });
</script>
@endpush
@endsection
