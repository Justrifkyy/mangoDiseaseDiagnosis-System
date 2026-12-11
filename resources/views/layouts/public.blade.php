<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') — Sistem Pakar Penyakit Mangga Harum Manis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,600;1,9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body class="public-body">
@php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
@endphp

<!-- Floating Pill Public Navbar -->
<div class="public-nav-wrap no-print">
    <header class="public-navbar">
        <a href="{{ route('home') }}" class="public-brand">
            <span class="brand-leaf-pill">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                </svg>
            </span>
            <span>Pakar Mangga</span>
        </a>

        <nav class="public-nav-links" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="public-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                Beranda
            </a>
            <a href="{{ route('konsultasi.index') }}" class="public-nav-link {{ request()->routeIs('konsultasi.*') ? 'active' : '' }}">
                Analisis Penyakit
            </a>
            <a href="{{ route('informasi.penyakit') }}" class="public-nav-link {{ request()->routeIs('informasi.penyakit') ? 'active' : '' }}">
                Informasi Penyakit
            </a>
            <a href="{{ route('informasi.sistem') }}" class="public-nav-link {{ request()->routeIs('informasi.sistem') ? 'active' : '' }}">
                Tentang Sistem
            </a>
        </nav>

        <div class="public-nav-actions">
            @if ($isAdmin)
                <a href="{{ route('dashboard') }}" class="btn-nav-admin">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                        <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                        <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                        <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                    </svg>
                    Panel Admin
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-nav-admin">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    Login Admin
                </a>
            @endif
        </div>

        <button
            type="button"
            class="public-mobile-toggle"
            id="publicMobileToggle"
            aria-label="Buka menu navigasi"
            onclick="document.getElementById('publicMobileMenu').classList.toggle('open')"
        >
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>
    </header>

    <!-- Mobile Dropdown Menu -->
    <div class="public-mobile-menu" id="publicMobileMenu">
        <a href="{{ route('home') }}" class="public-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('konsultasi.index') }}" class="public-nav-link {{ request()->routeIs('konsultasi.*') ? 'active' : '' }}">Analisis Penyakit</a>
        <a href="{{ route('informasi.penyakit') }}" class="public-nav-link {{ request()->routeIs('informasi.penyakit') ? 'active' : '' }}">Informasi Penyakit</a>
        <a href="{{ route('informasi.sistem') }}" class="public-nav-link {{ request()->routeIs('informasi.sistem') ? 'active' : '' }}">Tentang Sistem</a>
        <div style="height:1px;background:#E5E1D6;margin:6px 4px;"></div>
        @if ($isAdmin)
            <a href="{{ route('dashboard') }}" class="btn-nav-admin" style="justify-content:center;">Panel Admin</a>
        @else
            <a href="{{ route('login') }}" class="btn-nav-admin" style="justify-content:center;">Login Admin</a>
        @endif
    </div>
</div>

<main class="public-container">
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px;">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px;">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px;">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div>
                <strong>Perhatian:</strong>
                <ul style="margin-top:4px;padding-left:18px;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @yield('content')
</main>

<footer class="public-footer">
    <div class="public-footer-inner">
        <div style="display:flex;align-items:center;gap:12px;">
            <span class="brand-leaf-pill" style="width:34px;height:34px;">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                </svg>
            </span>
            <div>
                <div class="font-display" style="font-size:16px;font-weight:700;color:#FFFFFF;">Sistem Pakar Penyakit Mangga Harum Manis</div>
                <div style="font-size:12px;color:#8CA197;">Desa A'bbulosibatang, Kabupaten Maros, Sulawesi Selatan</div>
            </div>
        </div>
        <div style="font-size:12.5px;color:#9BB0A6;">
            Pakar: Pak Asaan (BRIN Makassar) &bull; Universitas Muslim Indonesia | 2027
        </div>
    </div>
</footer>

<!-- Global Image Zoom Lightbox Modal -->
<div class="modal-overlay" id="imageLightboxModal" role="dialog" aria-modal="true" aria-label="Pratinjau Foto Gejala">
    <div class="lightbox-card">
        <div class="lightbox-img-box">
            <img id="lightboxImage" src="" alt="Foto Gejala">
        </div>
        <div class="lightbox-caption">
            <div id="lightboxCaption" style="font-size:13.5px;font-weight:600;color:#14211B;"></div>
            <button type="button" class="btn btn-secondary btn-sm" onclick="closeModal('imageLightboxModal')">Tutup</button>
        </div>
    </div>
</div>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
