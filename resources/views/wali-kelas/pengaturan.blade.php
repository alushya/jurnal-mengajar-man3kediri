@extends('layouts.wali-kelas')

@section('title', 'Pengaturan')
@section('breadcrumb_parent', 'Lainnya')
@section('breadcrumb', 'Pengaturan')

@php($activeMenu = 'pengaturan')

@section('content')

    <style>
        .settings-heading { margin-bottom: 24px; }
        .settings-heading h1 { font-family: var(--font-heading); font-size: 28px; font-weight: 700; color: var(--color-neutral-950); }
        .settings-heading p { margin-top: 5px; color: var(--color-neutral-600); font-size: 14px; }
        .settings-layout { display: grid; grid-template-columns: 224px minmax(0, 1fr); gap: 24px; align-items: start; }
        .settings-tabs { background: #fff; border: 1px solid var(--color-neutral-200); border-radius: 12px; padding: 12px; box-shadow: var(--shadow-card); }
        .settings-tab { width: 100%; display: flex; align-items: center; gap: 11px; padding: 10px 12px; border: 0; border-radius: 8px; background: transparent; color: var(--color-neutral-800); font: 500 13px var(--font-body); text-align: left; cursor: pointer; }
        .settings-tab + .settings-tab { margin-top: 3px; }
        .settings-tab svg { width: 16px; height: 16px; flex: 0 0 16px; }
        .settings-tab.is-active { color: var(--color-primary-700); background: var(--color-primary-100); }
        .settings-panel { background: #fff; border: 1px solid var(--color-neutral-200); border-radius: 12px; box-shadow: var(--shadow-card); overflow: hidden; }
        .settings-panel-head { min-height: 92px; padding: 22px 24px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--color-neutral-200); }
        .settings-panel-head h2 { font-family: var(--font-heading); font-size: 20px; font-weight: 700; }
        .settings-panel-head p { margin-top: 3px; color: var(--color-neutral-600); font-size: 12px; }
        .settings-panel-body { padding: 24px; }
        .settings-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px 16px; }
        .settings-field { display: flex; flex-direction: column; gap: 7px; min-width: 0; font-size: 13px; font-weight: 500; }
        .settings-field input { width: 100%; height: 39px; padding: 0 12px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: #f1f4f2; color: var(--color-neutral-800); font-size: 13px; }
        .settings-field small { color: var(--color-neutral-600); font-size: 11.5px; line-height: 1.45; font-weight: 400; }
        .settings-panel[hidden], .settings-tab-panel[hidden] { display: none !important; }
        .settings-actions { margin-top: 20px; }
        @media (max-width: 760px) {
            .settings-layout { grid-template-columns: 1fr; gap: 16px; }
            .settings-fields { grid-template-columns: 1fr; }
            .settings-panel-head, .settings-panel-body { padding: 18px; }
        }
    </style>

    <div class="settings-heading">
        <h1>Pengaturan</h1>
        <p>Kelola informasi akun dan keamanan akun Wali Kelas.</p>
    </div>

    <div class="settings-layout">
        <aside class="settings-tabs" aria-label="Kategori pengaturan">
            <button type="button" class="settings-tab {{ request('tab', 'profile') === 'profile' ? 'is-active' : '' }}" data-settings-tab="profile" aria-selected="{{ request('tab', 'profile') === 'profile' ? 'true' : 'false' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
                Profil Akun
            </button>
            <button type="button" class="settings-tab {{ request('tab') === 'security' ? 'is-active' : '' }}" data-settings-tab="security" aria-selected="{{ request('tab') === 'security' ? 'true' : 'false' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Keamanan Akun
            </button>
        </aside>

        <section class="settings-panel">
            <div class="settings-tab-panel" data-settings-panel="profile" {{ request('tab', 'profile') !== 'profile' ? 'hidden' : '' }}>
                <header class="settings-panel-head">
                    <div>
                        <h2>Profil Akun</h2>
                        <p>Informasi identitas akun Wali Kelas yang sedang masuk.</p>
                    </div>
                </header>
                <div class="settings-panel-body">
                    <div class="settings-fields">
                        <label class="settings-field">
                            Nama Lengkap
                            <input type="text" value="{{ auth()->user()?->guru?->nama_guru ?? auth()->user()?->nama_pengguna ?? '-' }}" readonly>
                        </label>
                        <label class="settings-field">
                            NIP
                            <input type="text" value="{{ auth()->user()?->guru?->nip ?? '-' }}" readonly>
                        </label>
                        <label class="settings-field">
                            Username
                            <input type="text" value="{{ auth()->user()?->username ?? '-' }}" readonly>
                        </label>
                        <label class="settings-field">
                            Role Akun
                            <input type="text" value="{{ auth()->user()?->role ?? '-' }}" readonly>
                            <small>Role akun tidak dapat diubah melalui halaman pengaturan.</small>
                        </label>
                        <label class="settings-field">
                            Status Akun
                            <input type="text" value="{{ auth()->user()?->status_akun ?? '-' }}" readonly>
                        </label>
                    </div>
                    <div style="margin-top:24px;">
                        <h3 style="font-size:15px;font-weight:700;margin-bottom:14px;">Informasi Kelas Binaan</h3>
                        @if (auth()->user()?->guru && auth()->user()->guru->kelasWali->isNotEmpty())
                            <div class="settings-fields">
                                @foreach (auth()->user()->guru->kelasWali as $kelas)
                                    <label class="settings-field">
                                        Nama Kelas
                                        <input type="text" value="{{ $kelas->nama_kelas ?? '-' }}" readonly>
                                    </label>
                                    <label class="settings-field">
                                        Tingkat
                                        <input type="text" value="{{ $kelas->tingkat ?? '-' }}" readonly>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <p style="font-size:13px;color:var(--color-neutral-600);">Belum ada data kelas binaan yang terhubung dengan akun ini.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="settings-tab-panel" data-settings-panel="security" {{ request('tab') !== 'security' ? 'hidden' : '' }}>
                <header class="settings-panel-head">
                    <div>
                        <h2>Keamanan Akun</h2>
                        <p>Perbarui password untuk menjaga keamanan akun.</p>
                    </div>
                </header>
                <div class="settings-panel-body">
                    @if (session('status'))
                        <div style="padding:11px 13px;border-radius:8px;background:#E8F4ED;color:#176B45;margin-bottom:16px;font-size:13px;">{{ session('status') }}</div>
                    @endif
                    @if ($errors->any())
                        <div style="padding:11px 13px;border-radius:8px;background:#FDECEC;color:#B42318;margin-bottom:16px;font-size:13px;">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('wali-kelas.pengaturan.password') }}">
                        @csrf
                        @method('PUT')
                        <div class="settings-fields">
                            <label class="settings-field" style="grid-column:1 / -1;">
                                Password Saat Ini
                                <input type="password" name="current_password" required autocomplete="current-password" style="background:#fff;">
                            </label>
                            <label class="settings-field">
                                Password Baru
                                <input type="password" name="password" required minlength="8" autocomplete="new-password" style="background:#fff;">
                            </label>
                            <label class="settings-field">
                                Konfirmasi Password Baru
                                <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" style="background:#fff;">
                            </label>
                        </div>
                        <div class="settings-actions">
                            <button type="submit" class="btn btn--primary">Simpan Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <script>
        (function () {
            const tabs = document.querySelectorAll('[data-settings-tab]');
            const panels = document.querySelectorAll('[data-settings-panel]');
            if (!tabs.length || !panels.length) return;

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    const selected = tab.getAttribute('data-settings-tab');
                    tabs.forEach(function (item) {
                        const active = item === tab;
                        item.classList.toggle('is-active', active);
                        item.setAttribute('aria-selected', active ? 'true' : 'false');
                    });
                    panels.forEach(function (panel) {
                        panel.hidden = panel.getAttribute('data-settings-panel') !== selected;
                    });
                });
            });
        })();
    </script>
@endsection
