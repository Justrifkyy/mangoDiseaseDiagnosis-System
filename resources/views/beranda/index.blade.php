@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
@php
    $byKode = $gejalas->keyBy('kode_gejala');

    // 5 foto tumpukan kipas (Photo Fan) di Hero
    $fanItems = array_values(array_filter([
        $byKode->get('G01') ? ['url' => $byKode['G01']->gambar_url, 'label' => 'G01 • Bercak Buah', 'cap' => 'G01 — ' . $byKode['G01']->nama_gejala] : null,
        $byKode->get('G07') ? ['url' => $byKode['G07']->gambar_url, 'label' => 'G07 • Tepung Putih', 'cap' => 'G07 — ' . $byKode['G07']->nama_gejala] : null,
        ['url' => asset('images/mangga-login.jpg'), 'label' => 'Mangga Harum Manis', 'cap' => 'Mangga Harum Manis — Desa A\'bbulosibatang, Maros'],
        $byKode->get('G13') ? ['url' => $byKode['G13']->gambar_url, 'label' => 'G13 • Lapisan Hitam', 'cap' => 'G13 — ' . $byKode['G13']->nama_gejala] : null,
        $byKode->get('G04') ? ['url' => $byKode['G04']->gambar_url, 'label' => 'G04 • Spora Oranye', 'cap' => 'G04 — ' . $byKode['G04']->nama_gejala] : null,
    ], fn ($item) => $item && !empty($item['url'])));

    // Data hotspot Pohon Mangga Interaktif
    $treeParts = [
        'buah' => [
            'title'   => 'Gejala pada Buah Mangga',
            'badge'   => 'Bagian Buah',
            'desc'    => 'Bercak hitam cekung, buah membusuk, massa spora oranye saat lembap, atau buah tetap kecil dengan kulit retak bergabus.',
            'kodes'   => ['G01', 'G02', 'G03', 'G04', 'G10'],
            'penyakit'=> 'Sering mengarah ke Antraknosa (P01) atau Embun Tepung (P02)',
        ],
        'daun' => [
            'title'   => 'Gejala pada Daun & Ranting',
            'badge'   => 'Bagian Daun & Ranting',
            'desc'    => 'Lapisan tepung putih pada daun muda, daun mengeriting, atau selaput jelaga hitam tipis hingga menebal di permukaan daun dan ranting.',
            'kodes'   => ['G07', 'G08', 'G09', 'G12', 'G13', 'G14', 'G17'],
            'penyakit'=> 'Sering mengarah ke Embun Tepung (P02) atau Embun Jelaga (P03)',
        ],
        'bunga' => [
            'title'   => 'Gejala pada Bunga & Malai',
            'badge'   => 'Bagian Bunga',
            'desc'    => 'Malai bunga menghitam, tertutup tepung putih, hingga banyak bunga steril dan rontok sebelum sempat menjadi buah.',
            'kodes'   => ['G05', 'G07', 'G08', 'G11'],
            'penyakit'=> 'Sering mengarah ke Embun Tepung (P02) atau Antraknosa (P01)',
        ],
        'hama' => [
            'title'   => 'Hama & Kondisi Lingkungan Kebun',
            'badge'   => 'Hama & Kebun',
            'desc'    => 'Munculnya embun madu dari kutu putih, kutu sisik, atau wereng mangga; gejala cepat meluas saat kelembapan tinggi awal musim hujan.',
            'kodes'   => ['G06', 'G15', 'G16', 'G18'],
            'penyakit'=> 'Faktor pemicu utama Embun Jelaga (P03) dan penyebaran spora',
        ],
    ];

    $treePartsPayload = [];
    foreach ($treeParts as $key => $info) {
        $items = [];
        foreach ($info['kodes'] as $k) {
            if ($g = $byKode->get($k)) {
                $items[] = [
                    'kode' => $g->kode_gejala,
                    'nama' => $g->nama_gejala,
                    'url'  => $g->gambar_url,
                ];
            }
        }
        $treePartsPayload[$key] = array_merge($info, ['gejalas' => $items]);
    }
@endphp

<!-- 1. CENTERED ORGANIC HERO + FANNED PHOTO RIBBON -->
<section class="creative-hero-center">
    <h1 class="creative-hero-h1"><span class="hero-line-1">Sistem Pakar Diagnosis Penyakit</span> <br><em>Mangga Harum Manis<svg class="editorial-underline" viewBox="0 0 260 12" fill="none" preserveAspectRatio="none" aria-hidden="true"><path d="M3 9C55 2 145 2 257 8" stroke="#E8981A" stroke-width="4" stroke-linecap="round"/></svg></em></h1>

    <p class="creative-hero-sub">
        Cukup amati kebun, cocokkan foto gejala, dan jawab pertanyaan singkat secara interaktif. Sistem menelusuri <strong>{{ $stats['total_rule'] }} aturan Forward Chaining</strong> serta menghitung tingkat keyakinan <strong>Naive Bayes</strong> secara instan.
    </p>

    <div class="creative-hero-actions">
        <a href="{{ route('konsultasi.index') }}" class="btn-pill-cta">
            <span>Mulai Tanya Jawab Analisis</span>
            <span class="btn-pill-arrow">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </span>
        </a>
        <a href="#eksplorasi-pohon" class="btn-link-editorial">
            Eksplorasi Pohon Mangga &darr;
        </a>
    </div>

    <!-- 5 Overlapping Fanned Photo Deck (Hover untuk mekar, Klik untuk zoom!) -->
    @if (count($fanItems) >= 3)
        <div class="hero-photo-fan" aria-label="Galeri kipas foto gejala">
            @foreach ($fanItems as $fi)
                <div
                    class="fan-card"
                    title="Klik untuk memperbesar"
                    onclick="openImageLightbox('{{ $fi['url'] }}', {{ Js::from($fi['cap']) }}, event)"
                >
                    <img src="{{ $fi['url'] }}" alt="{{ $fi['label'] }}" loading="lazy">
                    <span class="fan-card-label">{{ $fi['label'] }}</span>
                </div>
            @endforeach
        </div>
    @endif

    <div style="display:inline-flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:18px;font-size:13px;font-weight:700;color:var(--ink-500);">
        <span><strong style="color:var(--ink-950);">{{ $stats['total_penyakit'] }}</strong> Penyakit Utama</span>
        <span>&bull;</span>
        <span><strong style="color:var(--ink-950);">{{ $stats['total_gejala'] }}</strong> Foto Gejala HD</span>
        <span>&bull;</span>
        <span><strong style="color:var(--ink-950);">{{ $stats['total_rule'] }}</strong> Rule Base Pakar</span>
        <span>&bull;</span>
        <span><strong style="color:var(--ink-950);">{{ $stats['total_solusi'] }}</strong> Solusi Pengendalian</span>
    </div>
</section>

<!-- 2. FULL-BLEED ORGANIC WAVE BAND: INTERACTIVE MANGO TREE EXPLORER -->
<section id="eksplorasi-pohon" class="full-bleed-band" style="margin-top: 28px;">
    <!-- Top Organic Wave -->
    <svg class="band-wave-top" viewBox="0 0 1440 70" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,42 C320,84 640,0 980,36 C1180,58 1340,48 1440,22 L1440,70 L0,70 Z" fill="#EBF3EC"></path>
    </svg>

    <div class="band-sage">
        <div class="band-inner">
            <div class="tree-explorer-wrap">
                <!-- Left: Heading + Dynamic Detail Panel (terkunci di samping pohon, tidak pernah turun ke bawah!) -->
                <div class="tree-info-col">
                    <div style="margin-bottom:22px;">
                        <span class="badge badge-emerald">Eksplorasi Interaktif</span>
                        <h2 class="editorial-h2" style="font-size:34px;">Sentuh Bagian Tanaman Mangga yang Bermasalah</h2>
                        <p class="text-muted text-sm">
                            Tidak tahu harus mulai dari mana? Klik titik pada ilustrasi pohon mangga di samping untuk melihat gejala lapangan dan foto aslinya pada setiap bagian tanaman.
                        </p>
                    </div>

                    <div class="tree-detail-panel" id="treeDetailPanel">
                        <span class="badge badge-mango" id="treeBadge">Bagian Buah</span>
                        <h3 class="font-display" style="font-size:24px;margin:10px 0 8px;" id="treeTitle">Gejala pada Buah Mangga</h3>
                        <p class="text-muted text-sm" style="line-height:1.7;" id="treeDesc"></p>

                        <div class="tree-photo-strip" id="treePhotoStrip"></div>

                        <div style="padding:12px 15px;border-radius:14px;background:var(--leaf-50);border:1px solid var(--leaf-100);font-size:13px;color:var(--leaf-700);font-weight:600;margin-bottom:18px;" id="treeHint"></div>

                        <a href="{{ route('konsultasi.index') }}" id="treeCtaLink" class="btn btn-primary btn-full">
                            Periksa Gejala Ini di Analisis Penyakit &rarr;
                        </a>
                    </div>
                </div>

                <!-- Right: Custom Illustrated Mango Tree + Interactive Hotspots (Tetap di sebelah kanan!) -->
                <div class="tree-canvas-stage">
                    <svg class="tree-svg-art" viewBox="0 0 420 400" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Ilustrasi Pohon Mangga Harum Manis">
                        <!-- Sun glow behind tree -->
                        <circle cx="295" cy="115" r="78" fill="#FDE6A8" opacity="0.65"/>
                        <!-- Ground hill -->
                        <ellipse cx="210" cy="364" rx="168" ry="22" fill="#CFE2D2"/>
                        <!-- Trunk & Branches -->
                        <path d="M196 360 C196 290 198 250 205 205 C175 182 152 172 132 155" stroke="#5E4534" stroke-width="18" stroke-linecap="round"/>
                        <path d="M214 360 C216 292 216 250 218 202 C245 182 272 172 292 154" stroke="#5E4534" stroke-width="18" stroke-linecap="round"/>
                        <path d="M208 242 C208 210 210 170 215 135" stroke="#5E4534" stroke-width="12" stroke-linecap="round"/>
                        <!-- Canopy organic foliage clusters -->
                        <circle cx="130" cy="162" r="74" fill="#1B6B44"/>
                        <circle cx="288" cy="164" r="76" fill="#145334"/>
                        <circle cx="210" cy="118" r="88" fill="#248857"/>
                        <circle cx="168" cy="196" r="56" fill="#1F774B"/>
                        <circle cx="256" cy="196" r="58" fill="#1B6B44"/>
                        <!-- Highlight leaves -->
                        <ellipse cx="182" cy="82" rx="34" ry="18" transform="rotate(-18 182 82)" fill="#34A86F" opacity="0.55"/>
                        <ellipse cx="268" cy="138" rx="30" ry="15" transform="rotate(22 268 138)" fill="#34A86F" opacity="0.45"/>
                        <!-- Blossoms / Malai Bunga -->
                        <g transform="translate(230, 58)">
                            <path d="M14 28 C16 14 22 6 28 2" stroke="#D4810B" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="24" cy="8" r="5" fill="#FFFBF0"/>
                            <circle cx="31" cy="12" r="4.5" fill="#F6B93B"/>
                            <circle cx="19" cy="15" r="4" fill="#FFFBF0"/>
                            <circle cx="27" cy="19" r="4" fill="#FDE6A8"/>
                        </g>
                        <!-- Hanging Harum Manis Mangoes -->
                        <g transform="translate(262, 186)">
                            <path d="M20 0 C20 12 20 18 20 22" stroke="#5E4534" stroke-width="3"/>
                            <path d="M20 18 C36 18 44 36 38 56 C33 70 16 74 8 64 C-1 53 4 22 20 18 Z" fill="url(#mangoGrad1)"/>
                            <ellipse cx="28" cy="36" rx="5" ry="12" transform="rotate(14 28 36)" fill="#FFFFFF" opacity="0.28"/>
                        </g>
                        <g transform="translate(120, 198)">
                            <path d="M16 0 C16 10 16 14 16 18" stroke="#5E4534" stroke-width="2.5"/>
                            <path d="M16 15 C29 15 35 30 30 46 C26 57 12 60 6 52 C-1 43 3 18 16 15 Z" fill="url(#mangoGrad2)"/>
                        </g>
                        <!-- Small grass tufts near base -->
                        <path d="M148 362 C145 348 138 342 132 338 M156 362 C158 348 164 342 170 340 M265 362 C268 348 276 340 282 336" stroke="#1B6B44" stroke-width="3.5" stroke-linecap="round"/>
                        <defs>
                            <linearGradient id="mangoGrad1" x1="10" y1="18" x2="36" y2="70" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#38A169"/>
                                <stop offset="0.55" stop-color="#E8981A"/>
                                <stop offset="1" stop-color="#F6B93B"/>
                            </linearGradient>
                            <linearGradient id="mangoGrad2" x1="8" y1="15" x2="30" y2="56" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#2F855A"/>
                                <stop offset="0.7" stop-color="#D4810B"/>
                                <stop offset="1" stop-color="#F6B93B"/>
                            </linearGradient>
                        </defs>
                    </svg>

                    <!-- Interactive Hotspots -->
                    <button type="button" class="tree-hotspot hotspot-buah active" data-tree-part="buah">
                        <span class="hotspot-dot"></span> Buah Mangga
                    </button>
                    <button type="button" class="tree-hotspot hotspot-daun" data-tree-part="daun">
                        <span class="hotspot-dot"></span> Daun &amp; Ranting
                    </button>
                    <button type="button" class="tree-hotspot hotspot-bunga" data-tree-part="bunga">
                        <span class="hotspot-dot"></span> Bunga &amp; Malai
                    </button>
                    <button type="button" class="tree-hotspot hotspot-hama" data-tree-part="hama">
                        <span class="hotspot-dot"></span> Hama &amp; Kebun
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Organic Wave transitioning into Deep Forest Band -->
    <svg class="band-wave-bottom" viewBox="0 0 1440 70" preserveAspectRatio="none" aria-hidden="true" style="background:#0F1E17;">
        <path d="M0,0 L1440,0 L1440,26 C1120,72 760,4 420,48 C210,74 80,50 0,32 Z" fill="#EBF3EC"></path>
    </svg>
</section>

<!-- 3. FULL-BLEED DEEP FOREST BAND: INTERACTIVE DISEASE STORY SWITCHER -->
<section class="full-bleed-band band-forest">
    <div class="band-inner" style="padding-top: 44px; padding-bottom: 64px;">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:18px;margin-bottom:26px;">
            <div style="max-width:580px;">
                <span class="badge" style="background:rgba(246,185,59,0.2);color:#F6B93B;margin-bottom:10px;">
                    Sorotan Penyakit Utama
                </span>
                <h2 class="font-display" style="font-size:38px;line-height:1.15;color:#FFFFFF;">
                    Kenali Tiga Penyakit Utama Kebun Mangga
                </h2>
            </div>

            <!-- Interactive Switcher Pill -->
            <div class="story-switcher-tabs" role="tablist" aria-label="Pilih Penyakit">
                @foreach ($penyakits as $idx => $p)
                    <button
                        type="button"
                        class="story-tab-btn {{ $idx === 0 ? 'active' : '' }}"
                        data-story-target="story-pane-{{ $p->id_penyakit }}"
                        role="tab"
                    >
                        0{{ $idx + 1 }} &bull; {{ $p->nama_penyakit }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Story Stage Panes -->
        @foreach ($penyakits as $idx => $p)
            @php
                $rankedProbs = $p->nilaiProbabilitas->sortByDesc('nilai_probabilitas')->filter(fn ($np) => $np->gejala);
                $photoGejalas = $rankedProbs->filter(fn ($np) => $np->gejala->gambar_url)->values();
                $p1 = $photoGejalas->get(0)?->gejala;
                $p2 = $photoGejalas->get(1)?->gejala;
                $p3 = $photoGejalas->get(2)?->gejala;
            @endphp
            <div class="story-stage-pane {{ $idx === 0 ? 'active' : '' }}" id="story-pane-{{ $p->id_penyakit }}">
                <!-- Left: Overlapping Organic Arched Polaroids -->
                <div class="story-fan-visual">
                    @if ($p2 && $p2->gambar_url)
                        <div
                            class="story-polaroid-sub left"
                            onclick="openImageLightbox('{{ $p2->gambar_url }}', {{ Js::from($p2->kode_gejala . ' — ' . $p2->nama_gejala) }}, event)"
                        >
                            <img src="{{ $p2->gambar_url }}" alt="{{ $p2->kode_gejala }}" loading="lazy">
                        </div>
                    @endif

                    <div
                        class="story-polaroid-main"
                        @if ($p1 && $p1->gambar_url)
                            onclick="openImageLightbox('{{ $p1->gambar_url }}', {{ Js::from($p1->kode_gejala . ' — ' . $p1->nama_gejala) }}, event)"
                        @endif
                    >
                        <img src="{{ $p1?->gambar_url ?? asset('images/mangga-login.jpg') }}" alt="{{ $p->nama_penyakit }}" loading="lazy">
                    </div>

                    @if ($p3 && $p3->gambar_url)
                        <div
                            class="story-polaroid-sub right"
                            onclick="openImageLightbox('{{ $p3->gambar_url }}', {{ Js::from($p3->kode_gejala . ' — ' . $p3->nama_gejala) }}, event)"
                        >
                            <img src="{{ $p3->gambar_url }}" alt="{{ $p3->kode_gejala }}" loading="lazy">
                        </div>
                    @endif
                </div>

                <!-- Right: Storytelling Copy -->
                <div class="story-copy-col">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">
                        <span class="badge" style="background:rgba(246,185,59,0.22);color:#F6B93B;">{{ $p->kode_penyakit }}</span>
                        <span class="badge" style="background:rgba(255,255,255,0.12);color:#D1DDD6;">{{ $rankedProbs->count() }} Gejala Terkait</span>
                    </div>

                    <h3 class="font-display" style="font-size:36px;line-height:1.15;color:#FFFFFF;margin-bottom:6px;">
                        {{ $p->nama_penyakit }}
                    </h3>
                    <div class="scientific-name" style="color:#86EFAC;font-size:15px;margin-bottom:16px;">
                        Disebabkan oleh {{ $p->penyebab }}
                    </div>

                    <p style="color:#D1DDD6;line-height:1.75;margin-bottom:20px;font-size:15px;">
                        {{ $p->deskripsi }}
                    </p>

                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:26px;">
                        @foreach ($rankedProbs->take(4) as $np)
                            <span style="padding:6px 12px;border-radius:999px;background:rgba(255,255,255,0.09);border:1px solid rgba(255,255,255,0.14);font-size:12.5px;color:#ECFDF5;">
                                <strong style="color:#F6B93B;">{{ $np->gejala->kode_gejala }}</strong>
                                {{ \Illuminate\Support\Str::limit($np->gejala->nama_gejala, 34) }}
                            </span>
                        @endforeach
                    </div>

                    <div style="display:flex;flex-wrap:wrap;gap:12px;">
                        <a href="{{ route('informasi.penyakit', ['id' => $p->id_penyakit]) }}" class="btn-mango-gold" style="padding:12px 22px;font-size:14px;">
                            Pelajari Gejala &amp; Penanganan &rarr;
                        </a>
                        <a href="{{ route('konsultasi.index') }}" class="btn" style="background:rgba(255,255,255,0.1);color:#FFFFFF;border-color:rgba(255,255,255,0.22);">
                            Mulai Analisis
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Bottom Organic Wave back to Warm Cream -->
    <svg class="band-wave-bottom" viewBox="0 0 1440 70" preserveAspectRatio="none" aria-hidden="true" style="background:#FAF8F3;">
        <path d="M0,0 L1440,0 L1440,34 C1120,80 680,10 320,52 C140,72 40,46 0,24 Z" fill="#11241B"></path>
    </svg>
</section>

<!-- 4. OPEN-SPACE CLOSING CTA (Tanpa Kotak Kaku!) -->
<section style="text-align:center;max-width:740px;margin:56px auto 12px;">
    <span class="badge badge-mango" style="margin-bottom:14px;">Siap Mendiagnosis Kebun Anda?</span>
    <h2 class="editorial-h2" style="font-size:clamp(28px, 4vw, 42px);">
        Jawab Pertanyaan Singkat, Dapatkan Hasil &amp; Solusi Instan
    </h2>
    <p class="text-muted" style="font-size:15.5px;line-height:1.75;margin:12px 0 28px;">
        Dirancang khusus bersama pakar BRIN Makassar untuk petani Mangga Harum Manis di Desa A'bbulosibatang, Kabupaten Maros.
    </p>

    <div style="display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:14px;">
        <a href="{{ route('konsultasi.index') }}" class="btn-pill-cta">
            <span>Buka Halaman Analisis Penyakit</span>
            <span class="btn-pill-arrow">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </span>
        </a>
        <a href="{{ route('informasi.sistem') }}" class="btn-link-editorial">
            Tentang Metode &amp; Pakar
        </a>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Interactive Mango Tree Hotspots
        const treeData = @json($treePartsPayload);
        const hotspotBtns = document.querySelectorAll('.tree-hotspot');
        const badgeEl = document.getElementById('treeBadge');
        const titleEl = document.getElementById('treeTitle');
        const descEl = document.getElementById('treeDesc');
        const stripEl = document.getElementById('treePhotoStrip');
        const hintEl = document.getElementById('treeHint');
        const ctaEl = document.getElementById('treeCtaLink');

        function renderTreePart(partKey) {
            const info = treeData[partKey];
            if (!info) return;

            badgeEl.textContent = info.badge;
            titleEl.textContent = info.title;
            descEl.textContent = info.desc;
            hintEl.textContent = info.penyakit;
            ctaEl.href = "{{ route('konsultasi.index') }}?bagian=" + encodeURIComponent(partKey === 'hama' ? 'lingkungan' : partKey);

            stripEl.innerHTML = '';
            (info.gejalas || []).forEach(function (g) {
                if (!g.url) return;
                const box = document.createElement('div');
                box.className = 'tree-mini-shot';
                box.title = g.kode + ' — ' + g.nama;
                box.innerHTML = '<img src="' + g.url + '" alt="' + g.kode + '" loading="lazy"><span>' + g.kode + '</span>';
                box.addEventListener('click', function (ev) {
                    window.openImageLightbox(g.url, g.kode + ' — ' + g.nama, ev);
                });
                stripEl.appendChild(box);
            });
        }

        hotspotBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                hotspotBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                renderTreePart(btn.getAttribute('data-tree-part'));
            });
        });

        renderTreePart('buah');

        // 2. Interactive Disease Story Switcher
        const storyBtns = document.querySelectorAll('.story-tab-btn');
        const storyPanes = document.querySelectorAll('.story-stage-pane');

        storyBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetId = btn.getAttribute('data-story-target');
                storyBtns.forEach(b => b.classList.remove('active'));
                storyPanes.forEach(p => p.classList.remove('active'));

                btn.classList.add('active');
                const pane = document.getElementById(targetId);
                if (pane) pane.classList.add('active');
            });
        });
    });
</script>
@endpush
@endsection
