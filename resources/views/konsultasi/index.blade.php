@extends('layouts.public')

@section('title', 'Analisis Penyakit')

@section('content')
@php
    $initialBagian = request('bagian', 'all');
    $gejalaPayload = $gejalas->values()->map(function ($g, $idx) {
        $lowerName = strtolower($g->nama_gejala);
        $cats = [];
        if (str_contains($lowerName, 'buah') || str_contains($lowerName, 'spora')) $cats[] = 'buah';
        if (str_contains($lowerName, 'daun') || str_contains($lowerName, 'ranting') || str_contains($lowerName, 'jaringan')) $cats[] = 'daun';
        if (str_contains($lowerName, 'bunga') || str_contains($lowerName, 'malai')) $cats[] = 'bunga';
        if (str_contains($lowerName, 'hama') || str_contains($lowerName, 'kelembapan') || str_contains($lowerName, 'hujan') || str_contains($lowerName, 'kebun') || str_contains($lowerName, 'metabolisme') || str_contains($lowerName, 'embun madu')) $cats[] = 'lingkungan';
        if (empty($cats)) $cats[] = 'lingkungan';

        return [
            'index' => $idx,
            'id'    => $g->id_gejala,
            'kode'  => $g->kode_gejala,
            'nama'  => $g->nama_gejala,
            'url'   => $g->gambar_url,
            'cats'  => $cats,
        ];
    });
@endphp

<div class="public-card-shell">
    <div class="page-header">
        <div>
            <span class="badge badge-emerald" style="margin-bottom:8px;">Diagnosis Mandiri &bull; Tanpa Login</span>
            <h1 class="page-title">Analisis Penyakit Mangga</h1>
            <p class="page-subtitle">Jawab pertanyaan gejala satu per satu sambil mencocokkan foto asli lapangan, atau beralih ke daftar cepat.</p>
        </div>

        <!-- Mode Switcher: Guided Interactive Quiz vs Quick Checklist -->
        <div class="mode-switch-bar" role="tablist" aria-label="Pilih mode tampilan">
            <button type="button" class="mode-switch-btn active" id="btnModeQuiz">Tanya Jawab Interaktif</button>
            <button type="button" class="mode-switch-btn" id="btnModeList">Daftar Cepat</button>
        </div>
    </div>

    <!-- 3-Step Stepper -->
    <div class="stepper">
        <div class="step-item active">
            <span class="step-circle">1</span>
            <span class="step-label">Jawab Pertanyaan Gejala</span>
        </div>
        <div class="step-line"></div>
        <div class="step-item">
            <span class="step-circle">2</span>
            <span class="step-label">Proses Inferensi</span>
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

        <!-- Client-side validation alert -->
        <div id="clientValidationAlert" class="alert alert-danger" style="display:none;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px;">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div>Pilih minimal satu gejala (<strong>Ya, Terlihat</strong>) terlebih dahulu sebelum memproses analisis penyakit.</div>
        </div>

        <!-- ================================================================
             MODE 1: GUIDED TYPEFORM-STYLE INTERACTIVE QUIZ DECK (Default!)
             ================================================================ -->
        <div id="quizDeckContainer" class="quiz-deck-shell">
            <div class="quiz-progress-strip">
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                    <span class="badge badge-dark" id="quizStepBadge">Pertanyaan 1 / {{ $gejalas->count() }}</span>
                    <span class="badge badge-emerald" id="quizSelectedBadge">0 gejala dipilih</span>
                </div>
                <span class="text-xs text-muted">Klik foto untuk memperbesar</span>
            </div>

            <!-- Interactive Progress Bar -->
            <div class="progress-track" style="height:8px;margin-bottom:14px;">
                <div class="progress-fill" id="quizProgressFill" style="width: 6%;"></div>
            </div>

            <!-- Jumpable Symptom Bubbles (G01..G18) -->
            <div class="quiz-dots-scroll" id="quizDotsBar">
                @foreach ($gejalas as $idx => $g)
                    <button
                        type="button"
                        class="quiz-dot-btn {{ $idx === 0 ? 'current' : '' }}"
                        data-jump-idx="{{ $idx }}"
                        title="{{ $g->kode_gejala }} — {{ $g->nama_gejala }}"
                    >
                        {{ $g->kode_gejala }}
                    </button>
                @endforeach
            </div>

            <!-- Active Question Slide -->
            <div class="quiz-slide-stage">
                <div class="quiz-photo-frame" id="quizPhotoFrame" title="Klik untuk memperbesar foto">
                    <img id="quizPhotoImg" src="" alt="Foto Gejala">
                    <span class="thumb-zoom-badge" style="width:30px;height:30px;right:10px;bottom:10px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            <line x1="11" y1="8" x2="11" y2="14"></line>
                            <line x1="8" y1="11" x2="14" y2="11"></line>
                        </svg>
                    </span>
                </div>

                <div class="quiz-question-col">
                    <span class="badge badge-mango" id="quizKodeLabel">G01</span>
                    <h2 class="quiz-question-title" id="quizQuestionText">
                        Apakah terdapat gejala ini pada tanaman mangga Anda?
                    </h2>

                    <div class="quiz-answer-row">
                        <button type="button" class="btn-quiz-yes" id="btnQuizYes">
                            <span>&#10003;</span> Ya, Terlihat di Tanaman
                        </button>
                        <button type="button" class="btn-quiz-no" id="btnQuizNo">
                            <span>&times;</span> Tidak Ada
                        </button>
                    </div>

                    <div class="quiz-nav-footer">
                        <div style="display:flex;gap:8px;">
                            <button type="button" class="btn btn-secondary btn-sm" id="btnQuizPrev">&larr; Sebelumnya</button>
                            <button type="button" class="btn btn-outline btn-sm" id="btnQuizNext">Lewati &rarr;</button>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm" id="btnQuizFinish">
                            Selesai &amp; Lihat Hasil &rarr;
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================================================================
             MODE 2: QUICK CHECKLIST MODE (Semua 18 Gejala & Real Inputs!)
             ================================================================ -->
        <div id="quickListContainer" style="display:none;">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
                <div>
                    <h2 class="section-title" style="margin-bottom:2px;">Daftar Lengkap Gejala Tanaman</h2>
                    <p class="text-xs text-muted">Klik kartu gejala untuk menandai <strong>Ya, Dialami</strong>, atau klik <strong>foto</strong> untuk zoom.</p>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="badge badge-emerald" id="selectedCounter">0 gejala dipilih</span>
                    <button type="button" class="btn btn-outline btn-sm" id="btnResetGejala" style="display:none;">
                        Reset
                    </button>
                </div>
            </div>

            <!-- Filter Kategori Bagian Tanaman -->
            <div class="pill-tabs" id="categoryFilterTabs" style="margin-bottom:14px;">
                <button type="button" class="pill-tab active" data-cat="all">Semua ({{ $gejalas->count() }})</button>
                <button type="button" class="pill-tab" data-cat="buah">Buah</button>
                <button type="button" class="pill-tab" data-cat="daun">Daun &amp; Ranting</button>
                <button type="button" class="pill-tab" data-cat="bunga">Bunga &amp; Malai</button>
                <button type="button" class="pill-tab" data-cat="lingkungan">Hama &amp; Kebun</button>
            </div>

            <!-- Search Input -->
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

            <!-- Question Cards List (Real Checkboxes) -->
            <div class="symptom-list" id="symptomList">
                @foreach ($gejalas as $idx => $g)
                    @php
                        $itemMeta = $gejalaPayload[$idx];
                        $isChecked = in_array($g->id_gejala, old('gejala', []));
                    @endphp
                    <label
                        class="question-card {{ $isChecked ? 'checked' : '' }}"
                        data-search="{{ strtolower($g->kode_gejala . ' ' . $g->nama_gejala) }}"
                        data-cats="{{ implode(',', $itemMeta['cats']) }}"
                    >
                        <div class="question-left">
                            <input
                                type="checkbox"
                                name="gejala[]"
                                value="{{ $g->id_gejala }}"
                                class="gejala-checkbox"
                                data-idx="{{ $idx }}"
                                {{ $isChecked ? 'checked' : '' }}
                            >
                            @if ($g->gambar_url)
                                <div
                                    class="thumb-zoom-wrap"
                                    title="Klik untuk memperbesar foto"
                                    onclick="openImageLightbox('{{ $g->gambar_url }}', {{ Js::from($g->kode_gejala . ' — ' . $g->nama_gejala) }}, event)"
                                >
                                    <img
                                        src="{{ $g->gambar_url }}"
                                        alt="{{ $g->kode_gejala }} - {{ $g->nama_gejala }}"
                                        class="gejala-thumb"
                                        loading="lazy"
                                    >
                                    <span class="thumb-zoom-badge">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                            <line x1="11" y1="8" x2="11" y2="14"></line>
                                            <line x1="8" y1="11" x2="14" y2="11"></line>
                                        </svg>
                                    </span>
                                </div>
                            @endif
                            <div style="min-width:0;">
                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-bottom:3px;">
                                    <span class="badge badge-dark" style="font-size:11px;padding:2px 8px;">{{ $g->kode_gejala }}</span>
                                    <span class="text-xs text-muted">Pertanyaan {{ $idx + 1 }}</span>
                                </div>
                                <div style="font-weight:600;color:#14211B;line-height:1.45;">
                                    Apakah terdapat gejala: {{ $g->nama_gejala }}?
                                </div>
                            </div>
                        </div>
                        <span class="question-status-pill">
                            {{ $isChecked ? '✓ Ya, Dialami' : 'Tidak' }}
                        </span>
                    </label>
                @endforeach
            </div>

            <div id="emptySearchState" class="text-muted" style="display:none;text-align:center;padding:28px;">
                Tidak ada pertanyaan gejala yang cocok dengan filter atau kata kunci pencarian.
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-top:24px;padding-top:18px;border-top:1px solid #F1EDE4;">
                <p class="text-xs text-muted">
                    Tips: Pilih minimal 2 gejala yang sesuai kondisi di kebun agar penelusuran {{ \App\Models\Rule::count() }} rule Forward Chaining berjalan optimal.
                </p>
                <button type="submit" class="btn btn-primary btn-lg">
                    Proses Analisis Penyakit &rarr;
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Floating Sticky Submit Bar -->
<div class="floating-submit-bar no-print" id="floatingSubmitBar" aria-live="polite">
    <div style="display:flex;align-items:center;gap:10px;">
        <span style="width:34px;height:34px;border-radius:50%;background:rgba(246,185,59,0.22);color:#F6B93B;display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:13.5px;" id="floatingCountCircle">0</span>
        <div>
            <div style="font-size:13.5px;font-weight:700;color:#FFFFFF;" id="floatingCountText">0 gejala dipilih</div>
            <div style="font-size:11.5px;color:#A7BDB2;">Siap diproses dengan Naive Bayes</div>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:8px;">
        <button type="button" class="btn btn-sm" style="background:rgba(255,255,255,0.12);color:#FFFFFF;" id="floatingResetBtn">
            Reset
        </button>
        <button type="button" class="btn-mango-gold" style="padding:9px 18px;font-size:13.5px;" id="floatingSubmitBtn">
            Proses &rarr;
        </button>
    </div>
</div>

<!-- Step 2 Loading Overlay -->
<div class="loading-overlay" id="prosesLoadingOverlay">
    <div class="loading-box">
        <div class="spinner"></div>
        <h3 class="modal-title" style="margin-bottom:8px;">Menganalisis Gejala...</h3>
        <p class="text-muted text-sm">
            Sistem sedang menelusuri aturan Forward Chaining dan menghitung probabilitas Naive Bayes.
        </p>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const gejalaData = @json($gejalaPayload);
        const initialBagian = @json($initialBagian);

        const btnModeQuiz = document.getElementById('btnModeQuiz');
        const btnModeList = document.getElementById('btnModeList');
        const quizDeckContainer = document.getElementById('quizDeckContainer');
        const quickListContainer = document.getElementById('quickListContainer');

        const checkboxes = Array.from(document.querySelectorAll('.gejala-checkbox'));
        const items = Array.from(document.querySelectorAll('#symptomList .question-card'));
        const catButtons = Array.from(document.querySelectorAll('#categoryFilterTabs .pill-tab'));
        const dotButtons = Array.from(document.querySelectorAll('#quizDotsBar .quiz-dot-btn'));

        const searchInput = document.getElementById('searchGejala');
        const counterEl = document.getElementById('selectedCounter');
        const resetBtn = document.getElementById('btnResetGejala');
        const emptyState = document.getElementById('emptySearchState');
        const clientAlert = document.getElementById('clientValidationAlert');
        const form = document.getElementById('formKonsultasi');
        const loadingOverlay = document.getElementById('prosesLoadingOverlay');

        const floatingBar = document.getElementById('floatingSubmitBar');
        const floatingCircle = document.getElementById('floatingCountCircle');
        const floatingText = document.getElementById('floatingCountText');
        const floatingResetBtn = document.getElementById('floatingResetBtn');
        const floatingSubmitBtn = document.getElementById('floatingSubmitBtn');

        // Quiz Deck Elements
        const quizStepBadge = document.getElementById('quizStepBadge');
        const quizSelectedBadge = document.getElementById('quizSelectedBadge');
        const quizProgressFill = document.getElementById('quizProgressFill');
        const quizPhotoFrame = document.getElementById('quizPhotoFrame');
        const quizPhotoImg = document.getElementById('quizPhotoImg');
        const quizKodeLabel = document.getElementById('quizKodeLabel');
        const quizQuestionText = document.getElementById('quizQuestionText');
        const btnQuizYes = document.getElementById('btnQuizYes');
        const btnQuizNo = document.getElementById('btnQuizNo');
        const btnQuizPrev = document.getElementById('btnQuizPrev');
        const btnQuizNext = document.getElementById('btnQuizNext');

        let currentIdx = 0;
        let activeCategory = 'all';

        function switchMode(mode) {
            if (mode === 'list') {
                quizDeckContainer.style.display = 'none';
                quickListContainer.style.display = 'block';
                btnModeQuiz.classList.remove('active');
                btnModeList.classList.add('active');
            } else {
                quizDeckContainer.style.display = 'block';
                quickListContainer.style.display = 'none';
                btnModeList.classList.remove('active');
                btnModeQuiz.classList.add('active');
                renderQuizSlide();
            }
        }

        function renderQuizSlide() {
            const g = gejalaData[currentIdx];
            if (!g) return;

            const isYes = checkboxes[currentIdx] && checkboxes[currentIdx].checked;

            quizStepBadge.textContent = 'Pertanyaan ' + (currentIdx + 1) + ' / ' + gejalaData.length;
            quizProgressFill.style.width = Math.round(((currentIdx + 1) / gejalaData.length) * 100) + '%';
            quizKodeLabel.textContent = g.kode;
            quizQuestionText.textContent = 'Apakah pada tanaman terlihat gejala: ' + g.nama + '?';

            if (g.url) {
                quizPhotoFrame.style.display = 'block';
                quizPhotoImg.src = g.url;
                quizPhotoImg.alt = g.kode + ' - ' + g.nama;
            } else {
                quizPhotoFrame.style.display = 'none';
            }

            btnQuizYes.classList.toggle('selected', isYes);
            btnQuizNo.classList.toggle('selected', !isYes);
            btnQuizPrev.disabled = currentIdx === 0;
            btnQuizNext.textContent = currentIdx === gejalaData.length - 1 ? 'Ulang ke Awal' : 'Lewati →';

            dotButtons.forEach(function (dot, i) {
                dot.classList.toggle('current', i === currentIdx);
                dot.classList.toggle('answered-yes', checkboxes[i] && checkboxes[i].checked);
            });

            if (dotButtons[currentIdx]) {
                dotButtons[currentIdx].scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }
        }

        quizPhotoFrame.addEventListener('click', function (ev) {
            const g = gejalaData[currentIdx];
            if (g && g.url) {
                window.openImageLightbox(g.url, g.kode + ' — ' + g.nama, ev);
            }
        });

        btnQuizYes.addEventListener('click', function () {
            if (checkboxes[currentIdx]) {
                checkboxes[currentIdx].checked = true;
            }
            updateCounter();
            if (currentIdx < gejalaData.length - 1) {
                currentIdx++;
            }
            renderQuizSlide();
        });

        btnQuizNo.addEventListener('click', function () {
            if (checkboxes[currentIdx]) {
                checkboxes[currentIdx].checked = false;
            }
            updateCounter();
            if (currentIdx < gejalaData.length - 1) {
                currentIdx++;
            }
            renderQuizSlide();
        });

        btnQuizPrev.addEventListener('click', function () {
            if (currentIdx > 0) {
                currentIdx--;
                renderQuizSlide();
            }
        });

        btnQuizNext.addEventListener('click', function () {
            currentIdx = currentIdx < gejalaData.length - 1 ? currentIdx + 1 : 0;
            renderQuizSlide();
        });

        dotButtons.forEach(function (dot) {
            dot.addEventListener('click', function () {
                currentIdx = Number(dot.getAttribute('data-jump-idx')) || 0;
                renderQuizSlide();
            });
        });

        btnModeQuiz.addEventListener('click', () => switchMode('quiz'));
        btnModeList.addEventListener('click', () => switchMode('list'));

        function applyFilters() {
            const q = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;

            items.forEach(function (item) {
                const hay = item.getAttribute('data-search') || '';
                const cats = (item.getAttribute('data-cats') || '').split(',');
                const matchSearch = !q || hay.includes(q);
                const matchCat = activeCategory === 'all' || cats.includes(activeCategory);

                const show = matchSearch && matchCat;
                item.style.display = show ? 'flex' : 'none';
                if (show) visibleCount++;
            });

            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
        }

        function updateCounter() {
            let count = 0;
            checkboxes.forEach(function (cb, i) {
                const parent = cb.closest('.question-card');
                const pill = parent.querySelector('.question-status-pill');
                if (cb.checked) {
                    count++;
                    parent.classList.add('checked');
                    if (pill) pill.textContent = '✓ Ya, Dialami';
                } else {
                    parent.classList.remove('checked');
                    if (pill) pill.textContent = 'Tidak';
                }
                if (dotButtons[i]) {
                    dotButtons[i].classList.toggle('answered-yes', cb.checked);
                }
            });

            counterEl.textContent = count + ' gejala dipilih';
            quizSelectedBadge.textContent = count + ' gejala dipilih';
            resetBtn.style.display = count > 0 ? 'inline-flex' : 'none';

            if (floatingBar) {
                floatingCircle.textContent = count;
                floatingText.textContent = count + ' gejala dipilih';
                floatingBar.classList.toggle('visible', count > 0);
            }

            if (count > 0) {
                clientAlert.style.display = 'none';
            }
        }

        function resetAll() {
            checkboxes.forEach(cb => { cb.checked = false; });
            updateCounter();
            renderQuizSlide();
        }

        checkboxes.forEach(cb => cb.addEventListener('change', function () {
            updateCounter();
            renderQuizSlide();
        }));

        catButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                catButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeCategory = btn.getAttribute('data-cat') || 'all';
                applyFilters();
            });
        });

        searchInput.addEventListener('input', applyFilters);
        resetBtn.addEventListener('click', resetAll);
        if (floatingResetBtn) floatingResetBtn.addEventListener('click', resetAll);
        if (floatingSubmitBtn) {
            floatingSubmitBtn.addEventListener('click', function () {
                form.requestSubmit();
            });
        }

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

        // Jika datang dari hotspot Pohon Mangga (?bagian=buah/daun/bunga/lingkungan), buka langsung Daftar Cepat terfilter
        if (initialBagian && initialBagian !== 'all') {
            const matchBtn = catButtons.find(b => b.getAttribute('data-cat') === initialBagian);
            if (matchBtn) {
                switchMode('list');
                matchBtn.click();
            }
        } else {
            renderQuizSlide();
        }

        updateCounter();
    });
</script>
@endpush
@endsection
