@extends('layouts.app')

@section('title', $tab === 'probabilitas' ? 'Nilai Probabilitas' : 'Rule Base')

@section('content')
@php
    $isAdmin = auth()->user()->isAdmin();
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">
            {{ $tab === 'probabilitas' ? 'Nilai Probabilitas Gejala terhadap Penyakit' : 'Rule Base' }}
        </h1>
        <p class="page-subtitle">
            {{ $tab === 'probabilitas'
                ? 'Matriks nilai likelihood P(Xi | H) untuk perhitungan metode Naive Bayes'
                : 'Aturan inferensi IF–THEN untuk penelusuran Forward Chaining' }}
        </p>
    </div>

    @if ($isAdmin && $tab !== 'probabilitas')
        <button type="button" class="btn btn-primary" onclick="openModal('modalTambahRule')">
            + Tambah Rule
        </button>
    @endif
</div>

<!-- Pill Tabs (Gambar 11 & 12) -->
<div class="pill-tabs">
    <a href="{{ route('rule-base.index', ['tab' => 'rule']) }}" class="pill-tab {{ $tab !== 'probabilitas' ? 'active' : '' }}">
        Rule Base
    </a>
    <a href="{{ route('rule-base.index', ['tab' => 'probabilitas']) }}" class="pill-tab {{ $tab === 'probabilitas' ? 'active' : '' }}">
        Nilai Probabilitas
    </a>
</div>

@if ($tab !== 'probabilitas')
    <!-- TAB 1: RULE BASE -->
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th style="width: 110px;">Kode Rule</th>
                    <th>Kondisi (IF)</th>
                    <th style="width: 210px;">Kesimpulan (THEN)</th>
                    @if ($isAdmin)
                        <th style="width: 100px;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($rules as $index => $rule)
                    <tr>
                        <td>{{ $rules->firstItem() + $index }}</td>
                        <td><span class="badge badge-dark">{{ $rule->kode_rule }}</span></td>
                        <td>
                            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:6px;">
                                <span class="text-xs text-muted" style="font-weight:700;">IF</span>
                                @foreach ($rule->gejalas as $gIndex => $gejala)
                                    @if ($gIndex > 0)
                                        <span class="text-xs text-muted" style="font-weight:600;">AND</span>
                                    @endif
                                    <span class="badge badge-gray" title="{{ $gejala->nama_gejala }}">{{ $gejala->kode_gejala }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td>
                            @if ($rule->penyakit)
                                <strong>{{ $rule->penyakit->kode_penyakit }}</strong> — {{ $rule->penyakit->nama_penyakit }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        @if ($isAdmin)
                            <td>
                                <div class="action-cell">
                                    <button
                                        type="button"
                                        class="btn-icon"
                                        title="Ubah Rule"
                                        onclick="openEditRule(
                                            {{ Js::from([
                                                'kode_rule' => $rule->kode_rule,
                                                'id_penyakit' => $rule->id_penyakit,
                                                'gejala_ids' => $rule->gejalas->pluck('id_gejala')->all(),
                                            ]) }},
                                            '{{ route('rule-base.update', $rule->id_rule) }}'
                                        )"
                                    >
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                            <path d="m15 5 4 4"></path>
                                        </svg>
                                    </button>
                                    <button
                                        type="button"
                                        class="btn-icon danger"
                                        title="Hapus Rule"
                                        onclick="confirmDelete('{{ route('rule-base.destroy', $rule->id_rule) }}', 'rule {{ $rule->kode_rule }}')"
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
                        <td colspan="{{ $isAdmin ? 5 : 4 }}" class="text-muted" style="text-align:center;padding:28px;">
                            Belum ada data rule base.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $rules->links('vendor.pagination.custom') }}
@else
    <!-- TAB 2: NILAI PROBABILITAS (Gambar 12) -->
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th style="width: 110px;">Kode Gejala</th>
                    <th>Nama Gejala</th>
                    @foreach ($penyakits as $p)
                        <th style="width: 135px;">{{ $p->kode_penyakit }} ({{ $p->nama_penyakit }})</th>
                    @endforeach
                    @if ($isAdmin)
                        <th style="width: 80px;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($gejalaProbs as $index => $g)
                    @php
                        $probByPenyakit = $g->nilaiProbabilitas->pluck('nilai_probabilitas', 'id_penyakit');
                    @endphp
                    <tr>
                        <td>{{ $gejalaProbs->firstItem() + $index }}</td>
                        <td><span class="badge badge-dark">{{ $g->kode_gejala }}</span></td>
                        <td>{{ $g->nama_gejala }}</td>
                        @foreach ($penyakits as $p)
                            @php
                                $val = (float) ($probByPenyakit[$p->id_penyakit] ?? 0);
                            @endphp
                            <td>
                                <span style="{{ $val > 0 ? 'font-weight:700;color:#111827;' : 'color:#9CA3AF;' }}">
                                    {{ number_format($val, 2, ',', '.') }}
                                </span>
                            </td>
                        @endforeach
                        @if ($isAdmin)
                            <td>
                                <button
                                    type="button"
                                    class="btn-icon"
                                    title="Ubah Nilai Probabilitas"
                                    onclick="openEditProb(
                                        {{ Js::from([
                                            'kode_gejala' => $g->kode_gejala,
                                            'nama_gejala' => $g->nama_gejala,
                                            'probs' => $probByPenyakit->toArray(),
                                        ]) }},
                                        '{{ route('probabilitas.update', $g->id_gejala) }}'
                                    )"
                                >
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                        <path d="m15 5 4 4"></path>
                                    </svg>
                                </button>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 3 + $penyakits->count() + ($isAdmin ? 1 : 0) }}" class="text-muted" style="text-align:center;padding:28px;">
                            Belum ada data probabilitas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $gejalaProbs->links('vendor.pagination.custom') }}
@endif

@if ($isAdmin)
    <!-- Modal Tambah Rule -->
    <div class="modal-overlay" id="modalTambahRule" role="dialog" aria-modal="true">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Rule Baru</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalTambahRule')" aria-label="Tutup">&times;</button>
            </div>
            <form action="{{ route('rule-base.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="add_kode_rule">Kode Rule</label>
                        <input type="text" id="add_kode_rule" name="kode_rule" class="form-control" placeholder="Contoh: R32" maxlength="10" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kondisi (IF) — Pilih minimal 2 gejala</label>
                        <div class="multi-select-box">
                            @foreach ($allGejalas as $g)
                                <label class="multi-select-item">
                                    <input type="checkbox" name="gejala[]" value="{{ $g->id_gejala }}">
                                    <span><strong>{{ $g->kode_gejala }}</strong> — {{ $g->nama_gejala }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label" for="add_rule_penyakit">Kesimpulan (THEN)</label>
                        <select id="add_rule_penyakit" name="id_penyakit" class="form-control" required>
                            <option value="" disabled selected>Pilih Penyakit</option>
                            @foreach ($penyakits as $p)
                                <option value="{{ $p->id_penyakit }}">{{ $p->kode_penyakit }} — {{ $p->nama_penyakit }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahRule')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Rule</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ubah Rule -->
    <div class="modal-overlay" id="modalEditRule" role="dialog" aria-modal="true">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title">Ubah Rule</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalEditRule')" aria-label="Tutup">&times;</button>
            </div>
            <form id="formEditRule" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="edit_kode_rule">Kode Rule</label>
                        <input type="text" id="edit_kode_rule" name="kode_rule" class="form-control" maxlength="10" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kondisi (IF) — Pilih minimal 2 gejala</label>
                        <div class="multi-select-box" id="editRuleGejalaBox">
                            @foreach ($allGejalas as $g)
                                <label class="multi-select-item">
                                    <input type="checkbox" name="gejala[]" value="{{ $g->id_gejala }}">
                                    <span><strong>{{ $g->kode_gejala }}</strong> — {{ $g->nama_gejala }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label" for="edit_rule_penyakit">Kesimpulan (THEN)</label>
                        <select id="edit_rule_penyakit" name="id_penyakit" class="form-control" required>
                            @foreach ($penyakits as $p)
                                <option value="{{ $p->id_penyakit }}">{{ $p->kode_penyakit }} — {{ $p->nama_penyakit }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditRule')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ubah Probabilitas -->
    <div class="modal-overlay" id="modalEditProb" role="dialog" aria-modal="true">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title">Ubah Nilai Probabilitas</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalEditProb')" aria-label="Tutup">&times;</button>
            </div>
            <form id="formEditProb" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="prob_page" value="{{ request('prob_page', 1) }}">
                <div class="modal-body">
                    <div class="alert alert-info" style="margin-bottom:16px;">
                        <div>
                            <strong id="probGejalaKode"></strong> — <span id="probGejalaNama"></span>
                        </div>
                    </div>

                    @foreach ($penyakits as $p)
                        <div class="form-group">
                            <label class="form-label" for="prob_input_{{ $p->id_penyakit }}">
                                {{ $p->kode_penyakit }} — {{ $p->nama_penyakit }}
                            </label>
                            <input
                                type="number"
                                id="prob_input_{{ $p->id_penyakit }}"
                                name="probabilitas[{{ $p->id_penyakit }}]"
                                class="form-control"
                                step="0.01"
                                min="0"
                                max="1"
                                value="0"
                                required
                            >
                        </div>
                    @endforeach
                    <div class="form-hint">Masukkan nilai desimal antara 0 sampai 1 (misal: 0.85 atau 0).</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditProb')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Probabilitas</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openEditRule(data, actionUrl) {
            document.getElementById('formEditRule').action = actionUrl;
            document.getElementById('edit_kode_rule').value = data.kode_rule || '';
            document.getElementById('edit_rule_penyakit').value = data.id_penyakit || '';

            const selected = (data.gejala_ids || []).map(Number);
            document.querySelectorAll('#editRuleGejalaBox input[type="checkbox"]').forEach(function (cb) {
                cb.checked = selected.includes(Number(cb.value));
            });

            openModal('modalEditRule');
        }

        function openEditProb(data, actionUrl) {
            document.getElementById('formEditProb').action = actionUrl;
            document.getElementById('probGejalaKode').textContent = data.kode_gejala || '';
            document.getElementById('probGejalaNama').textContent = data.nama_gejala || '';

            const probs = data.probs || {};
            @foreach ($penyakits as $p)
                (function () {
                    const el = document.getElementById('prob_input_{{ $p->id_penyakit }}');
                    if (el) {
                        el.value = probs[{{ $p->id_penyakit }}] !== undefined ? Number(probs[{{ $p->id_penyakit }}]) : 0;
                    }
                })();
            @endforeach

            openModal('modalEditProb');
        }
    </script>
    @endpush
@endif
@endsection
