<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — M3K-ONE · Monitoring Jurnal Mengajar MAN 3 Kediri</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-primary-700: #176B45;
            --color-primary-600: #218456;
            --color-primary-500: #2D9A68;
            --color-primary-100: #E8F3EC;
            --color-primary-50: #F3F8F5;
            --color-neutral-950: #17231D;
            --color-gold: #F2C655;
            --color-gold-hover: #F7D16E;
            --color-gold-active: #E5B641;
            --color-error-bg: rgba(217, 76, 76, 0.14);
            --color-error-border: rgba(242, 118, 118, 0.45);
            --color-error-text: #FFD1D1;
            --font-heading: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            --font-body: 'Inter', ui-sans-serif, system-ui, sans-serif;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            min-height: 100%;
            font-family: var(--font-body);
            color: #FFFFFF;
            background-color: #06281C;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Latar belakang hijau emerald khas MAN 3 Kediri / M3K-ONE */
        .page-shell {
            position: relative;
            min-height: 100vh;
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-x: hidden;
            background:
                radial-gradient(ellipse 65% 55% at 18% 12%, rgba(28, 112, 74, 0.55) 0%, rgba(16, 74, 49, 0.25) 45%, transparent 75%),
                radial-gradient(ellipse 60% 55% at 50% 48%, rgba(23, 107, 69, 0.48) 0%, rgba(10, 56, 38, 0.15) 60%, transparent 80%),
                radial-gradient(ellipse 55% 50% at 88% 85%, rgba(6, 40, 28, 0.85) 0%, transparent 70%),
                linear-gradient(155deg, #0D442F 0%, #0A3A28 42%, #06291D 76%, #041F15 100%);
        }

        /* Header atas */
        .topbar {
            width: 100%;
            max-width: 1380px;
            margin: 0 auto;
            padding: 28px 40px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: inherit;
        }

        /* Slot ikon / logo resmi MAN 3 Kediri (bisa diganti <img> logo resmi nanti) */
        .brand-mark {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.16);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--color-gold);
        }

        .brand-mark svg {
            width: 22px;
            height: 22px;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .brand-title {
            font-family: var(--font-heading);
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.02em;
            line-height: 1.2;
            color: #FFFFFF;
        }

        .brand-subtitle {
            font-size: 12.5px;
            font-weight: 400;
            color: rgba(232, 243, 236, 0.72);
            line-height: 1.3;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Tombol pill reusable (header & footer) */
        .pill-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 20px;
            border-radius: 9999px;
            font-family: var(--font-body);
            font-size: 13px;
            font-weight: 500;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 160ms ease, border-color 160ms ease, color 160ms ease, transform 120ms ease;
        }

        .pill-btn svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        .pill-btn--ghost {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: rgba(255, 255, 255, 0.92);
        }

        .pill-btn--ghost:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.34);
            color: #FFFFFF;
        }

        .pill-btn--gold {
            background: var(--color-gold);
            border: 1px solid var(--color-gold);
            color: var(--color-neutral-950);
            font-weight: 600;
        }

        .pill-btn--gold:hover {
            background: var(--color-gold-hover);
            border-color: var(--color-gold-hover);
        }

        .pill-btn:focus-visible {
            outline: 2px solid var(--color-gold);
            outline-offset: 2px;
        }

        /* Area konten utama */
        .main-content {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 20px 32px 32px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 32px;
            flex: 1;
        }

        .hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 22px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 18px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.045);
            border: 1px solid rgba(255, 255, 255, 0.16);
            font-size: 13px;
            font-weight: 500;
            color: rgba(232, 243, 236, 0.86);
            letter-spacing: 0.005em;
        }

        .hero-badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 9999px;
            background-color: var(--color-gold);
            box-shadow: 0 0 0 3px rgba(242, 198, 85, 0.16);
            flex-shrink: 0;
        }

        .hero-title {
            font-family: var(--font-heading);
            font-size: clamp(30px, 3.2vw, 44px);
            font-weight: 700;
            line-height: 1.18;
            letter-spacing: -0.025em;
            color: #FFFFFF;
        }

        .hero-title .accent {
            color: var(--color-gold);
        }

        /* Kartu login */
        .login-card {
            width: 100%;
            max-width: 444px;
            background: rgba(11, 56, 39, 0.68);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 16px;
            padding: 36px 36px 34px;
            box-shadow:
                0 28px 64px -20px rgba(0, 0, 0, 0.48),
                0 1px 0 rgba(255, 255, 255, 0.06) inset;
            backdrop-filter: blur(8px);
        }

        .card-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .card-title {
            font-family: var(--font-heading);
            font-size: 24px;
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -0.015em;
            color: #FFFFFF;
        }

        .card-subtitle {
            margin-top: 6px;
            font-size: 13.5px;
            font-weight: 400;
            line-height: 1.5;
            color: rgba(232, 243, 236, 0.72);
        }

        /* Alert error validasi / autentikasi */
        .alert-error {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: var(--color-error-bg);
            border: 1px solid var(--color-error-border);
            color: var(--color-error-text);
            font-size: 13px;
            line-height: 1.45;
        }

        .alert-error svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            margin-top: 1px;
            color: #F88E8E;
        }

        .form-stack {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.94);
            line-height: 1.3;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            width: 17px;
            height: 17px;
            color: rgba(232, 243, 236, 0.5);
            pointer-events: none;
            transition: color 160ms ease;
        }

        .form-input {
            width: 100%;
            height: 46px;
            padding: 0 14px 0 42px;
            border-radius: 8px;
            background: rgba(6, 36, 25, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #FFFFFF;
            font-family: var(--font-body);
            font-size: 14px;
            font-weight: 400;
            outline: none;
            transition: border-color 160ms ease, background-color 160ms ease, box-shadow 160ms ease;
        }

        .form-input--password {
            padding-right: 44px;
        }

        .form-input::placeholder {
            color: rgba(203, 219, 209, 0.45);
        }

        .form-input:hover {
            border-color: rgba(255, 255, 255, 0.24);
        }

        .form-input:focus {
            background: rgba(5, 32, 22, 0.88);
            border-color: rgba(242, 198, 85, 0.72);
            box-shadow: 0 0 0 3px rgba(242, 198, 85, 0.14);
        }

        .input-wrapper:focus-within .input-icon {
            color: var(--color-gold);
        }

        .form-input--invalid {
            border-color: rgba(242, 118, 118, 0.68);
        }

        .form-input--invalid:focus {
            border-color: rgba(242, 118, 118, 0.9);
            box-shadow: 0 0 0 3px rgba(217, 76, 76, 0.2);
        }

        .toggle-password {
            position: absolute;
            right: 8px;
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 6px;
            background: transparent;
            color: rgba(232, 243, 236, 0.55);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 160ms ease, background-color 160ms ease;
        }

        .toggle-password:hover {
            color: rgba(255, 255, 255, 0.92);
            background: rgba(255, 255, 255, 0.06);
        }

        .toggle-password:focus-visible {
            outline: 2px solid var(--color-gold);
            outline-offset: 1px;
        }

        .toggle-password svg {
            width: 17px;
            height: 17px;
        }

        .hidden {
            display: none;
        }

        /* Autofill browser tetap menyatu dengan tema gelap */
        .form-input:-webkit-autofill,
        .form-input:-webkit-autofill:hover,
        .form-input:-webkit-autofill:focus {
            -webkit-text-fill-color: #FFFFFF;
            -webkit-box-shadow: 0 0 0 1000px #082F21 inset;
            caret-color: #FFFFFF;
            transition: background-color 9999s ease-in-out 0s;
        }

        /* Baris ingat saya & daftar role */
        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 2px;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
            font-weight: 400;
            color: rgba(232, 243, 236, 0.88);
            cursor: pointer;
            user-select: none;
        }

        .remember-checkbox {
            appearance: none;
            -webkit-appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 4px;
            background: rgba(6, 36, 25, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.28);
            display: inline-grid;
            place-content: center;
            cursor: pointer;
            transition: background-color 150ms ease, border-color 150ms ease;
            flex-shrink: 0;
        }

        .remember-checkbox::before {
            content: '';
            width: 9px;
            height: 9px;
            transform: scale(0);
            transition: transform 120ms ease;
            background-color: var(--color-neutral-950);
            clip-path: polygon(14% 44%, 0 65%, 50% 100%, 100% 16%, 80% 0%, 43% 62%);
        }

        .remember-checkbox:checked {
            background-color: var(--color-gold);
            border-color: var(--color-gold);
        }

        .remember-checkbox:checked::before {
            transform: scale(1);
        }

        .remember-checkbox:focus-visible {
            outline: 2px solid var(--color-gold);
            outline-offset: 2px;
        }

        .role-hint {
            font-size: 12px;
            color: rgba(232, 243, 236, 0.6);
            white-space: nowrap;
        }

        /* Tombol submit utama */
        .submit-btn {
            width: 100%;
            height: 48px;
            margin-top: 6px;
            border: none;
            border-radius: 8px;
            background: var(--color-gold);
            color: var(--color-neutral-950);
            font-family: var(--font-body);
            font-size: 14.5px;
            font-weight: 600;
            letter-spacing: 0.005em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: background-color 160ms ease, transform 120ms ease, opacity 160ms ease;
        }

        .submit-btn:hover {
            background: var(--color-gold-hover);
        }

        .submit-btn:active {
            background: var(--color-gold-active);
            transform: translateY(1px);
        }

        .submit-btn:focus-visible {
            outline: 2px solid #FFFFFF;
            outline-offset: 2px;
        }

        .submit-btn:disabled {
            opacity: 0.72;
            cursor: not-allowed;
            transform: none;
        }

        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(23, 35, 29, 0.28);
            border-top-color: var(--color-neutral-950);
            border-radius: 9999px;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Footer tautan & hak cipta */
        .footer {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 12px 32px 28px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .footer-links .pill-btn {
            height: 36px;
            padding: 0 18px;
            font-size: 12.5px;
        }

        .copyright {
            font-size: 12px;
            color: rgba(232, 243, 236, 0.5);
            text-align: center;
        }

        /* Penyesuaian layar desktop kecil / laptop */
        @media (max-height: 760px) {
            .topbar {
                padding-top: 20px;
                padding-bottom: 10px;
            }
            .main-content {
                gap: 22px;
                padding-top: 10px;
                padding-bottom: 20px;
            }
            .hero {
                gap: 16px;
            }
            .login-card {
                padding: 28px 32px 26px;
            }
            .card-header {
                margin-bottom: 22px;
            }
            .footer {
                padding-bottom: 20px;
                gap: 14px;
            }
        }

        @media (max-width: 768px) {
            .topbar {
                padding: 20px 20px 12px;
                flex-wrap: wrap;
            }
            .main-content {
                padding: 16px 20px 24px;
            }
            .login-card {
                padding: 28px 24px;
            }
            .form-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        {{-- Header Atas --}}
        <header class="topbar">
            <a href="{{ url('/login') }}" class="brand" aria-label="MAN 3 Kediri - M3K-ONE Monitoring Jurnal Mengajar">
                <div class="brand-mark" aria-hidden="true">
                    {{-- Ganti blok SVG ini dengan <img src="..." alt="Logo MAN 3 Kediri"> saat logo resmi tersedia --}}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/>
                        <path d="M22 10v6"/>
                        <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>
                    </svg>
                </div>
                <div class="brand-text">
                    <span class="brand-title">MAN 3 KEDIRI</span>
                    <span class="brand-subtitle">M3K-ONE &middot; Monitoring Jurnal Mengajar</span>
                </div>
            </a>

            <nav class="topbar-actions" aria-label="Tautan cepat">
                {{-- Sesuaikan href dengan URL resmi madrasah & portal layanan --}}
                <a href="#" class="pill-btn pill-btn--ghost">Website Madrasah</a>
                <a href="#" class="pill-btn pill-btn--gold">Portal Layanan</a>
            </nav>
        </header>

        {{-- Area Utama --}}
        <main class="main-content">
            <section class="hero" aria-labelledby="hero-heading">
                <div class="hero-badge">
                    <span class="hero-badge-dot" aria-hidden="true"></span>
                    <span>M3K-ONE &middot; MAN 3 Kediri One-Stop Network E-Service</span>
                </div>

                <h1 id="hero-heading" class="hero-title">
                    Satu pintu untuk <span class="accent">Jurnal Mengajar</span> MAN 3 Kediri.
                </h1>
            </section>

            {{-- Kartu Form Login --}}
            <section class="login-card" aria-labelledby="login-heading">
                <div class="card-header">
                    <h2 id="login-heading" class="card-title">Selamat Datang</h2>
                    <p class="card-subtitle">Silakan masuk dengan akun M3K-ONE Anda.</p>
                </div>

                @if ($errors->any())
                    <div class="alert-error" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" x2="12" y1="8" y2="12"/>
                            <line x1="12" x2="12.01" y1="16" y2="16"/>
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form id="login-form" method="POST" action="{{ route('login.process') }}" class="form-stack" novalidate>
                    @csrf

                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <input
                                id="username"
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                class="form-input @error('username') form-input--invalid @enderror"
                                placeholder="Masukkan username atau NIP"
                                autocomplete="username"
                                autofocus
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-input form-input--password @error('password') form-input--invalid @enderror"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                type="button"
                                id="toggle-password"
                                class="toggle-password"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                            >
                                <svg id="icon-eye" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg id="icon-eye-off" class="hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/>
                                    <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/>
                                    <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/>
                                    <path d="m2 2 20 20"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-meta">
                        <label class="remember-label" for="remember">
                            <input id="remember" type="checkbox" name="remember" value="1" class="remember-checkbox" {{ old('remember') ? 'checked' : '' }}>
                            <span>Ingat saya</span>
                        </label>
                        <span class="role-hint">Admin &middot; Guru &middot; Piket &middot; Wali Kelas</span>
                    </div>

                    <button type="submit" id="submit-btn" class="submit-btn">
                        <span id="submit-label">Masuk ke Jurnal Mengajar</span>
                    </button>
                </form>
            </section>
        </main>

        {{-- Footer --}}
        <footer class="footer">
            <nav class="footer-links" aria-label="Informasi dan bantuan">
                {{-- Sesuaikan href dengan tautan resmi madrasah --}}
                <a href="#" class="pill-btn pill-btn--ghost">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/>
                        <path d="M2 12h20"/>
                    </svg>
                    <span>Website Madrasah</span>
                </a>
                <a href="#" class="pill-btn pill-btn--ghost">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    <span>Zona Integritas</span>
                </a>
                <a href="#" class="pill-btn pill-btn--gold">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 7v14"/>
                        <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>
                    </svg>
                    <span>Panduan Jurnal</span>
                </a>
                <a href="#" class="pill-btn pill-btn--ghost">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>
                    </svg>
                    <span>Bantuan Admin</span>
                </a>
            </nav>

            <p class="copyright">&copy; 2026 MAN 3 Kediri. Seluruh hak cipta dilindungi.</p>
        </footer>
    </div>

    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('toggle-password');
            const iconEye = document.getElementById('icon-eye');
            const iconEyeOff = document.getElementById('icon-eye-off');
            const form = document.getElementById('login-form');
            const submitBtn = document.getElementById('submit-btn');
            const submitLabel = document.getElementById('submit-label');

            if (toggleButton && passwordInput) {
                toggleButton.addEventListener('click', function () {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    toggleButton.setAttribute('aria-pressed', String(isHidden));
                    toggleButton.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                    iconEye.classList.toggle('hidden', isHidden);
                    iconEyeOff.classList.toggle('hidden', !isHidden);
                });
            }

            if (form && submitBtn && submitLabel) {
                form.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    submitLabel.textContent = 'Memproses...';
                    const spinner = document.createElement('span');
                    spinner.className = 'spinner';
                    spinner.setAttribute('aria-hidden', 'true');
                    submitBtn.prepend(spinner);
                });
            }
        })();
    </script>
</body>
</html>
