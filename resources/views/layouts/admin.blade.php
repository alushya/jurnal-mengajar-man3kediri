<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — M3K-ONE · Monitoring Jurnal Mengajar MAN 3 Kediri</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Primary Colors (M3K-ONE Green) */
            --color-primary-700: #176B45;
            --color-primary-600: #218456;
            --color-primary-500: #2D9A68;
            --color-primary-100: #E8F3EC;
            --color-primary-50: #F3F8F5;

            /* Sidebar & Gold Identity */
            --color-sidebar-bg: #05261A;
            --color-sidebar-hover: rgba(255, 255, 255, 0.06);
            --color-sidebar-border: rgba(255, 255, 255, 0.08);
            --color-gold: #F2C655;
            --color-gold-hover: #F7D16E;

            /* Neutral Colors */
            --color-neutral-950: #17231D;
            --color-neutral-800: #34443A;
            --color-neutral-600: #66756C;
            --color-neutral-400: #A7B1AA;
            --color-neutral-200: #E2E8E3;
            --color-neutral-100: #F1F4F2;
            --color-white: #FFFFFF;

            /* Semantic Colors */
            --color-success: #218653;
            --color-success-bg: #E8F4ED;
            --color-success-border: #CAE3D4;

            --color-emerald: #176B45;
            --color-emerald-bg: #E3F3EB;
            --color-emerald-border: #C1E2D1;

            --color-warning: #B87D14;
            --color-warning-dot: #D99A28;
            --color-warning-bg: #FEF5E3;
            --color-warning-border: #F2DFB4;

            --color-error: #D94C4C;
            --color-error-bg: #FDECEC;
            --color-error-border: #F5CACA;

            --color-info: #2C6EB0;
            --color-info-dot: #347FC4;
            --color-info-bg: #EAF3FC;
            --color-info-border: #C7DDF4;

            /* Backgrounds */
            --color-bg-main: #F6F8F7;
            --color-bg-card: #FFFFFF;

            /* Typography */
            --font-heading: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            --font-body: 'Inter', ui-sans-serif, system-ui, sans-serif;

            /* Layout Dimensions */
            --sidebar-width: 248px;
            --topbar-height: 72px;
            --radius-card: 12px;
            --radius-control: 8px;
            --shadow-card: 0 1px 2px rgba(23, 35, 29, 0.04);
            --shadow-popover: 0 16px 36px -12px rgba(23, 35, 29, 0.16), 0 0 0 1px #E2E8E3;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            min-height: 100%;
            font-family: var(--font-body);
            font-size: 14px;
            color: var(--color-neutral-950);
            background-color: var(--color-bg-main);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        button, input, select, textarea {
            font-family: inherit;
        }

        a {
            color: inherit;
        }

        /* App Shell */
        .app-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Sidebar */
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            width: var(--sidebar-width);
            flex-shrink: 0;
            background: linear-gradient(180deg, #062A1D 0%, #052318 65%, #041D14 100%);
            color: #FFFFFF;
            display: flex;
            flex-direction: column;
            z-index: 30;
        }

        .sidebar__brand {
            padding: 20px 20px 18px;
            border-bottom: 1px solid var(--color-sidebar-border);
            display: flex;
            align-items: flex-start;
            gap: 12px;
            text-decoration: none;
        }

        /* Slot logo resmi MAN 3 Kediri */
        .sidebar__logo-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--color-gold);
            margin-top: 2px;
        }

        .sidebar__logo-box svg {
            width: 21px;
            height: 21px;
        }

        .sidebar__brand-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .sidebar__wordmark {
            font-family: var(--font-heading);
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.02em;
            line-height: 1.2;
            color: #FFFFFF;
        }

        .sidebar__app-name {
            font-size: 11.5px;
            line-height: 1.35;
            color: rgba(232, 243, 236, 0.72);
        }

        .sidebar__school {
            font-size: 11.5px;
            font-weight: 600;
            line-height: 1.35;
            color: var(--color-gold);
        }

        .sidebar__nav {
            flex: 1;
            overflow-y: auto;
            padding: 18px 14px 20px;
            display: flex;
            flex-direction: column;
            gap: 22px;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.15) transparent;
        }

        .nav-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-group__label {
            padding: 0 12px 6px;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.02em;
            color: rgba(232, 243, 236, 0.48);
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            height: 40px;
            padding: 0 12px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 500;
            color: rgba(232, 243, 236, 0.84);
            text-decoration: none;
            transition: background-color 150ms ease, color 150ms ease;
        }

        .nav-item svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            color: rgba(232, 243, 236, 0.65);
            transition: color 150ms ease;
        }

        .nav-item:hover {
            background-color: var(--color-sidebar-hover);
            color: #FFFFFF;
        }

        .nav-item:hover svg {
            color: #FFFFFF;
        }

        .nav-item--active {
            background-color: var(--color-gold);
            color: var(--color-neutral-950);
            font-weight: 600;
        }

        .nav-item--active svg {
            color: var(--color-neutral-950);
        }

        .nav-item--active:hover {
            background-color: var(--color-gold-hover);
            color: var(--color-neutral-950);
        }

        .nav-item--active:hover svg {
            color: var(--color-neutral-950);
        }

        .sidebar__footer {
            padding: 14px;
            border-top: 1px solid var(--color-sidebar-border);
        }

        .logout-btn {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: rgba(232, 243, 236, 0.82);
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: background-color 150ms ease, color 150ms ease;
        }

        .logout-btn svg {
            width: 17px;
            height: 17px;
            color: rgba(232, 243, 236, 0.65);
        }

        .logout-btn:hover {
            background: rgba(217, 76, 76, 0.16);
            color: #FFD1D1;
        }

        .logout-btn:hover svg {
            color: #F88E8E;
        }

        /* Main Area */
        .app-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .topbar {
            position: sticky;
            top: 0;
            height: var(--topbar-height);
            background-color: var(--color-white);
            border-bottom: 1px solid var(--color-neutral-200);
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            z-index: 20;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            color: var(--color-neutral-600);
        }

        .breadcrumb__sep {
            color: var(--color-neutral-400);
        }

        .breadcrumb__current {
            color: var(--color-neutral-950);
            font-weight: 600;
        }

        .topbar__right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar__divider {
            width: 1px;
            height: 28px;
            background-color: var(--color-neutral-200);
        }

        /* Notification button */
        .notif-wrap, .profile-wrap {
            position: relative;
        }

        .icon-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid var(--color-neutral-200);
            background: var(--color-white);
            color: var(--color-neutral-800);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 150ms ease, border-color 150ms ease;
        }

        .icon-btn:hover {
            background: var(--color-neutral-100);
            border-color: #CFD8D2;
        }

        .icon-btn svg {
            width: 18px;
            height: 18px;
        }

        .notif-count {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 9999px;
            background: var(--color-error);
            color: #FFFFFF;
            font-size: 10.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #FFFFFF;
        }

        /* Profile trigger */
        .profile-btn {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            padding: 5px 8px 5px 5px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: transparent;
            cursor: pointer;
            text-align: left;
            transition: background-color 150ms ease, border-color 150ms ease;
        }

        .profile-btn:hover {
            background: var(--color-neutral-100);
            border-color: var(--color-neutral-200);
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            border-radius: 9999px;
            background: var(--color-primary-700);
            color: #FFFFFF;
            font-family: var(--font-heading);
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .profile-meta {
            display: flex;
            flex-direction: column;
            gap: 1px;
        }

        .profile-name {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--color-neutral-950);
            line-height: 1.25;
            white-space: nowrap;
        }

        .profile-role {
            font-size: 12px;
            color: var(--color-neutral-600);
            line-height: 1.25;
        }

        .profile-chevron {
            width: 16px;
            height: 16px;
            color: var(--color-neutral-600);
            margin-left: 2px;
        }

        /* Popovers */
        .popover {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            min-width: 240px;
            background: var(--color-white);
            border-radius: 12px;
            box-shadow: var(--shadow-popover);
            padding: 8px;
            z-index: 40;
            display: none;
        }

        .popover.is-open {
            display: block;
        }

        .popover--notif {
            width: 320px;
            padding: 0;
            overflow: hidden;
        }

        .popover__head {
            padding: 12px 16px;
            border-bottom: 1px solid var(--color-neutral-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 600;
            font-size: 13.5px;
        }

        .popover__badge {
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 9999px;
            background: var(--color-error-bg);
            color: var(--color-error);
        }

        .notif-item {
            padding: 12px 16px;
            border-bottom: 1px solid var(--color-neutral-100);
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .notif-item:last-child {
            border-bottom: none;
        }

        .notif-item__title {
            font-size: 13px;
            font-weight: 500;
            color: var(--color-neutral-950);
        }

        .notif-item__time {
            font-size: 11.5px;
            color: var(--color-neutral-600);
        }

        .popover__item {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: var(--color-neutral-800);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            text-align: left;
            transition: background-color 140ms ease;
        }

        .popover__item:hover {
            background: var(--color-neutral-100);
        }

        .popover__item--danger {
            color: var(--color-error);
        }

        .popover__item--danger:hover {
            background: var(--color-error-bg);
        }

        .popover__item svg {
            width: 16px;
            height: 16px;
        }

        .popover__sep {
            height: 1px;
            background: var(--color-neutral-200);
            margin: 6px 4px;
        }

        /* Content Container */
        .content {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 28px 32px 40px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* Reusable Cards */
        .card {
            background: var(--color-bg-card);
            border: 1px solid var(--color-neutral-200);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-card);
            padding: 24px;
        }

        /* Reusable Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 38px;
            padding: 0 15px;
            border-radius: var(--radius-control);
            font-size: 13px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 150ms ease, border-color 150ms ease, color 150ms ease;
        }

        .btn svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        .btn--sm {
            height: 30px;
            padding: 0 12px;
            font-size: 12px;
            border-radius: 7px;
        }

        .btn--primary {
            background: var(--color-primary-700);
            color: #FFFFFF;
        }

        .btn--primary:hover {
            background: #135A3A;
        }

        .btn--soft {
            background: var(--color-primary-100);
            color: var(--color-primary-700);
        }

        .btn--soft:hover {
            background: #D9ECE0;
        }

        .btn--outline-primary {
            background: var(--color-white);
            border-color: var(--color-primary-600);
            color: var(--color-primary-700);
        }

        .btn--outline-primary:hover {
            background: var(--color-primary-50);
        }

        .btn--outline {
            background: var(--color-white);
            border-color: var(--color-neutral-200);
            color: var(--color-neutral-800);
            font-weight: 500;
        }

        .btn--outline:hover {
            background: var(--color-neutral-100);
            border-color: #CFD8D2;
        }

        .link-primary {
            font-size: 13px;
            font-weight: 600;
            color: var(--color-primary-700);
            text-decoration: none;
            white-space: nowrap;
        }

        .link-primary:hover {
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        /* Status Badge System */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.3;
            white-space: nowrap;
        }

        .status-badge__dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            flex-shrink: 0;
        }

        .badge--success {
            background: var(--color-success-bg);
            color: var(--color-success);
        }
        .badge--success .status-badge__dot { background: var(--color-success); }

        .badge--emerald {
            background: var(--color-emerald-bg);
            color: var(--color-emerald);
        }
        .badge--emerald .status-badge__dot { background: var(--color-emerald); }

        .badge--info {
            background: var(--color-info-bg);
            color: var(--color-info);
        }
        .badge--info .status-badge__dot { background: var(--color-info-dot); }

        .badge--warning {
            background: var(--color-warning-bg);
            color: var(--color-warning);
        }
        .badge--warning .status-badge__dot { background: var(--color-warning-dot); }

        .badge--error {
            background: var(--color-error-bg);
            color: var(--color-error);
        }
        .badge--error .status-badge__dot { background: var(--color-error); }

        .badge--neutral {
            background: var(--color-neutral-100);
            color: var(--color-neutral-600);
        }
        .badge--neutral .status-badge__dot { background: var(--color-neutral-400); }

        /* Toast notification */
        .toast {
            position: fixed;
            right: 24px;
            bottom: 24px;
            max-width: 360px;
            padding: 12px 16px;
            border-radius: 10px;
            background: var(--color-neutral-950);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 500;
            box-shadow: 0 12px 30px -10px rgba(0, 0, 0, 0.35);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 60;
            opacity: 0;
            transform: translateY(12px);
            pointer-events: none;
            transition: opacity 180ms ease, transform 180ms ease;
        }

        .toast.is-show {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .toast svg {
            width: 17px;
            height: 17px;
            color: var(--color-gold);
            flex-shrink: 0;
        }

        /* Modal */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 28, 22, 0.48);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 70;
        }

        .modal-backdrop.is-open {
            display: flex;
        }

        .modal {
            width: 100%;
            max-width: 480px;
            background: var(--color-white);
            border-radius: 14px;
            border: 1px solid var(--color-neutral-200);
            box-shadow: 0 24px 48px -16px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }

        .modal__head {
            padding: 18px 22px;
            border-bottom: 1px solid var(--color-neutral-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .modal__title {
            font-family: var(--font-heading);
            font-size: 16px;
            font-weight: 700;
            color: var(--color-neutral-950);
        }

        .modal__close {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: var(--color-neutral-600);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .modal__close:hover {
            background: var(--color-neutral-100);
            color: var(--color-neutral-950);
        }

        .modal__body {
            padding: 20px 22px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .modal__foot {
            padding: 14px 22px;
            background: var(--color-bg-main);
            border-top: 1px solid var(--color-neutral-200);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        @stack('styles')
    </style>
</head>
<body>
    @php
        $authUser = auth()->user();
        $displayName = $authUser?->nama_pengguna ?: 'Drs. H. M. Ridwan';
        $displayRole = match ($authUser?->role) {
            'Admin' => 'Admin Sekolah',
            'Guru Piket' => 'Guru Piket',
            'Guru' => 'Guru',
            default => 'Admin Sekolah',
        };
        $words = preg_split('/\s+/', trim(preg_replace('/\b(Drs|Dr|Hj|H|M|S\.Pd|M\.Pd|S\.Si|M\.Ag|S\.Ag|M\.E)\.?/i', '', $displayName)));
        $words = array_values(array_filter($words));
        $initials = count($words) >= 2
            ? strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1))
            : strtoupper(mb_substr($displayName, 0, 2));
        if ($displayName === 'Drs. H. M. Ridwan') {
            $initials = 'MR';
        }
        $activeMenu = $activeMenu ?? 'dashboard';
    @endphp

    <div class="app-shell">
        {{-- Sidebar Navigasi --}}
        <aside class="sidebar" aria-label="Menu utama aplikasi">
            <a href="{{ route('admin.dashboard') }}" class="sidebar__brand">
                <div class="sidebar__logo-box" aria-hidden="true">
                    {{-- Ganti dengan <img src="..." alt="Logo MAN 3 Kediri"> saat logo resmi tersedia --}}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/>
                        <path d="M22 10v6"/>
                        <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>
                    </svg>
                </div>
                <div class="sidebar__brand-text">
                    <span class="sidebar__wordmark">M3K-ONE</span>
                    <span class="sidebar__app-name">Monitoring Jurnal Mengajar</span>
                    <span class="sidebar__school">MAN 3 Kediri</span>
                </div>
            </a>

            <nav class="sidebar__nav">
                <div class="nav-group">
                    <div class="nav-group__label">Menu Utama</div>
                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ $activeMenu === 'dashboard' ? 'nav-item--active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="7" height="7" x="3" y="3" rx="1"/>
                            <rect width="7" height="7" x="14" y="3" rx="1"/>
                            <rect width="7" height="7" x="14" y="14" rx="1"/>
                            <rect width="7" height="7" x="3" y="14" rx="1"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.monitoring-kbm') }}" class="nav-item {{ $activeMenu === 'monitoring-kbm' ? 'nav-item--active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 7v14"/>
                            <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>
                        </svg>
                        <span>Monitoring KBM</span>
                    </a>
                    <a href="{{ route('admin.jurnal-mengajar') }}" class="nav-item {{ $activeMenu === 'jurnal-mengajar' ? 'nav-item--active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                            <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                            <path d="M10 9H8"/>
                            <path d="M16 13H8"/>
                            <path d="M16 17H8"/>
                        </svg>
                        <span>Jurnal Mengajar</span>
                    </a>
                    <a href="{{ route('admin.pengajuan-izin') }}" class="nav-item {{ $activeMenu === 'pengajuan-izin' ? 'nav-item--active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                            <path d="M12 11h4"/>
                            <path d="M12 16h4"/>
                            <path d="M8 11h.01"/>
                            <path d="M8 16h.01"/>
                        </svg>
                        <span>Pengajuan Izin</span>
                    </a>
                </div>

                <div class="nav-group">
                    <div class="nav-group__label">Data Master</div>
                    <a href="{{ route('admin.data-guru') }}" class="nav-item {{ $activeMenu === 'data-guru' ? 'nav-item--active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span>Data Guru</span>
                    </a>
                    <a href="{{ route('admin.data-siswa') }}" class="nav-item {{ $activeMenu === 'data-siswa' ? 'nav-item--active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/>
                            <path d="M22 10v6"/>
                            <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>
                        </svg>
                        <span>Data Siswa</span>
                    </a>
                    <a href="{{ route('admin.data-kelas') }}" class="nav-item {{ $activeMenu === 'data-kelas' ? 'nav-item--active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 22v-4a2 2 0 1 0-4 0v4"/>
                            <path d="m18 10 3.447 1.724a1 1 0 0 1 .553.894V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-7.382a1 1 0 0 1 .553-.894L6 10"/>
                            <path d="M18 5v17"/>
                            <path d="m4 6 7.106-3.553a2 2 0 0 1 1.788 0L20 6"/>
                            <path d="M6 5v17"/>
                            <circle cx="12" cy="9" r="2"/>
                        </svg>
                        <span>Data Kelas</span>
                    </a>
                    <a href="{{ route('admin.mata-pelajaran') }}" class="nav-item {{ $activeMenu === 'mata-pelajaran' ? 'nav-item--active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="14" height="20" x="5" y="2" rx="2" ry="2"/>
                            <path d="M12 18h.01"/>
                        </svg>
                        <span>Mata Pelajaran</span>
                    </a>
                    <a href="{{ route('admin.periode-akademik') }}" class="nav-item {{ $activeMenu === 'periode-akademik' ? 'nav-item--active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        <span>Periode Akademik</span>
                    </a>
                    <a href="{{ route('admin.jadwal-pelajaran') }}" class="nav-item {{ $activeMenu === 'jadwal-pelajaran' ? 'nav-item--active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 2v4"/>
                            <path d="M16 2v4"/>
                            <rect width="18" height="18" x="3" y="4" rx="2"/>
                            <path d="M3 10h18"/>
                        </svg>
                        <span>Jadwal Pelajaran</span>
                    </a>
                </div>

                <div class="nav-group">
                    <div class="nav-group__label">Lainnya</div>
                    <a href="{{ route('admin.qr-code-kelas') }}" class="nav-item {{ $activeMenu === 'qr-code' ? 'nav-item--active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="5" height="5" x="3" y="3" rx="1"/>
                            <rect width="5" height="5" x="16" y="3" rx="1"/>
                            <rect width="5" height="5" x="3" y="16" rx="1"/>
                            <path d="M21 16h-3a2 2 0 0 0-2 2v3"/>
                            <path d="M21 21v.01"/>
                            <path d="M12 7v3a2 2 0 0 1-2 2H7"/>
                            <path d="M3 12h.01"/>
                            <path d="M12 3h.01"/>
                            <path d="M12 16v.01"/>
                            <path d="M16 12h1"/>
                            <path d="M21 12v.01"/>
                            <path d="M12 21v-1"/>
                        </svg>
                        <span>QR Code Kelas</span>
                    </a>
                    <a href="{{ route('admin.pengaturan') }}" class="nav-item {{ $activeMenu === 'pengaturan' ? 'nav-item--active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <span>Pengaturan</span>
                    </a>
                </div>
            </nav>

            <div class="sidebar__footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" x2="9" y1="12" y2="12"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Utama --}}
        <div class="app-main">
            <header class="topbar">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <span>Beranda</span>
                    @hasSection('breadcrumb_parent')
                        <span class="breadcrumb__sep">/</span>
                        <span>@yield('breadcrumb_parent')</span>
                    @endif
                    <span class="breadcrumb__sep">/</span>
                    <span class="breadcrumb__current">@yield('breadcrumb', 'Dashboard')</span>
                </nav>

                <div class="topbar__right">
                    {{-- Notifikasi --}}
                    <div class="notif-wrap">
                        <button type="button" class="icon-btn" id="notif-trigger" aria-label="Notifikasi" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                            </svg>
                            <span class="notif-count">3</span>
                        </button>

                        <div class="popover popover--notif" id="notif-popover" role="region" aria-label="Daftar notifikasi">
                            <div class="popover__head">
                                <span>Notifikasi</span>
                                <span class="popover__badge">3 baru</span>
                            </div>
                            <div class="notif-item">
                                <span class="notif-item__title">Pengajuan izin baru dari Budi Santoso, S.Pd.</span>
                                <span class="notif-item__time">08.15 WIB &middot; XI IPA 1 (Jam 1–2)</span>
                            </div>
                            <div class="notif-item">
                                <span class="notif-item__title">Kelas X IPA 1 belum ada scan QR guru</span>
                                <span class="notif-item__time">08.35 WIB &middot; Fisika</span>
                            </div>
                            <div class="notif-item">
                                <span class="notif-item__title">4 sesi selesai belum memiliki jurnal mengajar</span>
                                <span class="notif-item__time">Hari ini &middot; Perlu dipantau</span>
                            </div>
                        </div>
                    </div>

                    <span class="topbar__divider" aria-hidden="true"></span>

                    {{-- Dropdown Profil --}}
                    <div class="profile-wrap">
                        <button type="button" class="profile-btn" id="profile-trigger" aria-expanded="false" aria-haspopup="menu">
                            <span class="profile-avatar" aria-hidden="true">{{ $initials }}</span>
                            <span class="profile-meta">
                                <span class="profile-name">{{ $displayName }}</span>
                                <span class="profile-role">{{ $displayRole }}</span>
                            </span>
                            <svg class="profile-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>

                        <div class="popover" id="profile-popover" role="menu">
                            <a href="{{ route('admin.pengaturan', ['tab' => 'profil']) }}" class="popover__item" role="menuitem">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="8" r="5"/>
                                    <path d="M20 21a8 8 0 0 0-16 0"/>
                                </svg>
                                <span>Profil Akun</span>
                            </a>
                            <a href="{{ route('admin.pengaturan') }}" class="popover__item" role="menuitem">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <span>Pengaturan</span>
                            </a>
                            <div class="popover__sep"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="popover__item popover__item--danger" role="menuitem">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                        <polyline points="16 17 21 12 16 7"/>
                                        <line x1="21" x2="9" y1="12" y2="12"/>
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Toast Notification --}}
    <div id="app-toast" class="toast" role="status" aria-live="polite">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" x2="12" y1="16" y2="12"/>
            <line x1="12" x2="12.01" y1="8" y2="8"/>
        </svg>
        <span id="app-toast-text"></span>
    </div>

    <script>
        (function () {
            const notifTrigger = document.getElementById('notif-trigger');
            const notifPopover = document.getElementById('notif-popover');
            const profileTrigger = document.getElementById('profile-trigger');
            const profilePopover = document.getElementById('profile-popover');
            const toast = document.getElementById('app-toast');
            const toastText = document.getElementById('app-toast-text');
            let toastTimer = null;

            window.showToast = function (message) {
                if (!toast || !toastText) return;
                toastText.textContent = message;
                toast.classList.add('is-show');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2600);
            };

            function closePopovers() {
                if (notifPopover) notifPopover.classList.remove('is-open');
                if (notifTrigger) notifTrigger.setAttribute('aria-expanded', 'false');
                if (profilePopover) profilePopover.classList.remove('is-open');
                if (profileTrigger) profileTrigger.setAttribute('aria-expanded', 'false');
            }

            if (notifTrigger && notifPopover) {
                notifTrigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const willOpen = !notifPopover.classList.contains('is-open');
                    closePopovers();
                    if (willOpen) {
                        notifPopover.classList.add('is-open');
                        notifTrigger.setAttribute('aria-expanded', 'true');
                    }
                });
            }

            if (profileTrigger && profilePopover) {
                profileTrigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const willOpen = !profilePopover.classList.contains('is-open');
                    closePopovers();
                    if (willOpen) {
                        profilePopover.classList.add('is-open');
                        profileTrigger.setAttribute('aria-expanded', 'true');
                    }
                });
            }

            document.addEventListener('click', closePopovers);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closePopovers();
            });

            document.querySelectorAll('[data-soon]').forEach(function (el) {
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    closePopovers();
                    window.showToast(el.getAttribute('data-soon') + ' sedang dalam tahap pengembangan.');
                });
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
