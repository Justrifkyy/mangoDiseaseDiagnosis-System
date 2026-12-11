<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Sistem Pakar Penyakit Mangga Harum Manis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,600;1,9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="auth-page">
    <!-- Left Dark Panel -->
    <section class="auth-left">
        <div class="auth-left-bg" style="background-image: url('{{ asset('images/mangga-login.jpg') }}');"></div>
        <div class="auth-left-overlay"></div>

        <div class="auth-left-content">
            <div class="auth-brand-badge">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                </svg>
                <span>Panel Pengelolaan Basis Pengetahuan</span>
            </div>

            <h1 class="auth-hero-title">Sistem Pakar Penyakit Mangga Harum Manis</h1>
            <p class="auth-hero-sub">
                Halaman masuk khusus Administrator untuk mengelola data penyakit, gejala, rule base Forward Chaining, nilai probabilitas Naive Bayes, dan solusi penanganan.
            </p>
        </div>

        <div class="auth-left-footer">
            Program Studi Teknik Informatika &bull; Universitas Muslim Indonesia
        </div>
    </section>

    <!-- Right Form Card -->
    <section class="auth-right">
        <div class="auth-card">
            <h2 class="auth-card-title">Login Admin</h2>
            <p class="auth-card-sub">Masuk untuk mengelola basis pengetahuan &amp; aturan sistem</p>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if ($errors->has('login'))
                <div class="alert alert-danger">{{ $errors->first('login') }}</div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="username">Username Admin</label>
                    <div class="input-icon-wrap">
                        <span class="input-icon-left">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-control has-left-icon"
                            placeholder="Masukkan username admin"
                            value="{{ old('username') }}"
                            required
                            autofocus
                        >
                    </div>
                    @error('username')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom: 22px;">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-icon-wrap">
                        <span class="input-icon-left">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control has-left-icon has-right-icon"
                            placeholder="Masukkan password"
                            required
                        >
                        <button type="button" class="input-icon-right-btn" data-toggle-password="password" aria-label="Tampilkan password">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-full" style="padding: 10px 16px;">
                    Masuk ke Panel Admin
                </button>
            </form>

            <div class="auth-footer-link">
                Bukan admin? Petani bisa langsung mendiagnosis tanpa login.<br>
                <a href="{{ route('home') }}" style="display:inline-block;margin-top:8px;">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </section>
</div>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
