@extends('layouts.admin', ['activeMenu' => 'pengaturan'])

@section('title', 'Pengaturan')
@section('breadcrumb_parent', 'Lainnya')
@section('breadcrumb', 'Pengaturan')

@push('styles')
    .page-title { font-family: var(--font-heading); font-size: 28px; font-weight: 700; line-height: 1.2; letter-spacing: -0.02em; }
    .page-subtitle { margin-top: 4px; font-size: 14px; color: var(--color-neutral-600); }

    .alert { padding: 12px 16px; border-radius: var(--radius-control); font-size: 13.5px; font-weight: 500; border: 1px solid; }
    .alert--success { background: var(--color-success-bg); border-color: var(--color-success-border); color: var(--color-success); }
    .alert--error { background: var(--color-error-bg); border-color: var(--color-error-border); color: #A52F2F; }

    .settings { display: grid; grid-template-columns: 224px minmax(0, 1fr); gap: 24px; align-items: start; }
    .settings-nav { padding: 12px; display: flex; flex-direction: column; gap: 4px; }
    .settings-nav a { display: flex; align-items: center; gap: 12px; height: 34px; padding: 0 12px; border-radius: 8px; font-size: 13px; font-weight: 500; color: var(--color-neutral-800); text-decoration: none; }
    .settings-nav a:hover { background: var(--color-neutral-100); }
    .settings-nav a.is-active { background: var(--color-primary-100); color: var(--color-primary-700); }
    .settings-nav svg { width: 16px; height: 16px; flex-shrink: 0; }

    .panel { padding: 0; }
    .panel__head { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 24px; border-bottom: 1px solid var(--color-neutral-200); }
    .panel__title { font-family: var(--font-heading); font-size: 20px; font-weight: 600; }
    .panel__desc { margin-top: 2px; font-size: 12px; color: var(--color-neutral-600); }
    .panel__body { padding: 24px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px 16px; align-items: start; }
    .panel__foot { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 24px; border-top: 1px solid var(--color-neutral-200); }
    .panel__foot[hidden] { display: none; }

    .field { display: flex; flex-direction: column; gap: 6px; }
    .field--full { grid-column: 1 / -1; }
    .field label { font-size: 13px; font-weight: 500; }
    .control { width: 100%; height: 38px; padding: 0 12px; border: 1px solid var(--color-neutral-200); border-radius: var(--radius-control); background: var(--color-white); color: var(--color-neutral-950); font-size: 14px; outline: none; }
    .control:focus { border-color: var(--color-primary-600); box-shadow: 0 0 0 3px rgba(33, 132, 86, 0.12); }
    .control[readonly], .control:disabled { background: var(--color-neutral-100); }
    .control:disabled { color: var(--color-neutral-600); }
    .control.is-invalid { border-color: var(--color-error); }
    .hint { font-size: 12px; color: var(--color-neutral-600); }
    .error { font-size: 12px; color: #A52F2F; }


    @media (max-width: 1100px) { .settings, .panel__body { grid-template-columns: 1fr; } }
@endpush

@section('content')
    @php
        $requestedTab = $tab ?? request()->query('tab', 'profil');
        $tab = in_array($requestedTab, ['profil', 'keamanan', 'sekolah', 'sistem'], true)
            ? $requestedTab
            : 'profil';
    @endphp
    <section>
        <h1 class="page-title">Pengaturan</h1>
        <p class="page-subtitle">Kelola informasi akun dan pengaturan dasar sistem Jurnal Mengajar.</p>
    </section>

    @if (session('sukses'))
        <div class="alert alert--success" role="status">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert--error" role="alert">Data belum tersimpan. Periksa kembali isian yang ditandai.</div>
    @endif

    <div class="settings">
        <nav class="card settings-nav" aria-label="Menu pengaturan">
            <a href="{{ route('admin.pengaturan', ['tab' => 'profil']) }}" class="{{ $tab === 'profil' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Profil Admin
            </a>
            <a href="{{ route('admin.pengaturan', ['tab' => 'keamanan']) }}" class="{{ $tab === 'keamanan' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Keamanan Akun
            </a>
            <a href="{{ route('admin.pengaturan', ['tab' => 'sekolah']) }}" class="{{ $tab === 'sekolah' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/></svg>
                Informasi Sekolah
            </a>
            <a href="{{ route('admin.pengaturan', ['tab' => 'sistem']) }}" class="{{ $tab === 'sistem' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 4h-7"/><path d="M10 4H3"/><path d="M21 12h-9"/><path d="M8 12H3"/><path d="M21 20h-5"/><path d="M12 20H3"/><path d="M14 2v4"/><path d="M8 10v4"/><path d="M16 18v4"/></svg>
                Pengaturan Sistem
            </a>
        </nav>

        @if ($tab === 'profil')
            @php $editing = $errors->any(); @endphp
            <form class="card panel" method="POST" action="{{ route('admin.pengaturan.profil') }}">
                @csrf
                @method('PUT')
                <div class="panel__head">
                    <div>
                        <h2 class="panel__title">Profil Admin</h2>
                        <p class="panel__desc">Informasi identitas akun Admin Sekolah yang sedang masuk.</p>
                    </div>
                    <button type="button" class="btn btn--outline" id="btn-edit" @if ($editing) hidden @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        Edit Profil
                    </button>
                </div>
                <div class="panel__body">
                    @foreach ([
                        ['nama_pengguna', 'Nama Lengkap', 'text', null],
                        ['username', 'Username', 'text', 'Username harus unik dan digunakan untuk masuk ke sistem.'],
                    ] as [$name, $label, $type, $hint])
                        <div class="field">
                            <label for="{{ $name }}">{{ $label }}</label>
                            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" class="control @error($name) is-invalid @enderror" value="{{ old($name, $user->$name) }}" data-editable required maxlength="100" @if ($name === 'username') autocomplete="username" @endif @if (!$editing) readonly @endif>
                            @error($name) <span class="error">{{ $message }}</span> @enderror
                            @if ($hint) <span class="hint">{{ $hint }}</span> @endif
                        </div>
                    @endforeach
                    @foreach (['email' => 'Email', 'no_telepon' => 'Nomor Telepon'] as $name => $label)
                        <div class="field">
                            <label for="{{ $name }}">{{ $label }}</label>
                            <input id="{{ $name }}" type="text" class="control" value="-" disabled>
                            <span class="hint">Belum tersedia pada data akun.</span>
                        </div>
                    @endforeach
                    <div class="field">
                        <label for="role">Role Akun</label>
                        <input id="role" type="text" class="control" value="Admin Sekolah" disabled>
                        <span class="hint">Role akun tidak dapat diubah melalui halaman pengaturan.</span>
                    </div>
                </div>
                <div class="panel__foot" id="profil-foot" @if (!$editing) hidden @endif>
                    <a href="{{ route('admin.pengaturan') }}" class="btn btn--outline">Batal</a>
                    <button type="submit" class="btn btn--primary">Simpan Perubahan</button>
                </div>
            </form>
        @elseif ($tab === 'keamanan')
            <form class="card panel" method="POST" action="{{ route('admin.pengaturan.password') }}">
                @csrf
                @method('PUT')
                <div class="panel__head">
                    <div>
                        <h2 class="panel__title">Keamanan Akun</h2>
                        <p class="panel__desc">Ubah kata sandi yang digunakan untuk masuk ke sistem.</p>
                    </div>
                </div>
                <div class="panel__body">
                    @foreach ([
                        ['password_lama', 'Kata Sandi Saat Ini', 'current-password', true],
                        ['password', 'Kata Sandi Baru', 'new-password', false],
                        ['password_confirmation', 'Konfirmasi Kata Sandi Baru', 'new-password', false],
                    ] as [$name, $label, $autocomplete, $full])
                        <div class="field {{ $full ? 'field--full' : '' }}">
                            <label for="{{ $name }}">{{ $label }}</label>
                            <input id="{{ $name }}" name="{{ $name }}" type="password" class="control @error($name) is-invalid @enderror" autocomplete="{{ $autocomplete }}" required @if ($name !== 'password_lama') minlength="8" @endif>
                            @error($name) <span class="error">{{ $message }}</span> @enderror
                            @if ($name === 'password') <span class="hint">Minimal 8 karakter.</span> @endif
                        </div>
                    @endforeach
                </div>
                <div class="panel__foot">
                    <button type="submit" class="btn btn--primary">Ubah Kata Sandi</button>
                </div>
            </form>
        @else
            <section class="card panel">
                <div class="panel__head">
                    <div>
                        <h2 class="panel__title">{{ $tab === 'sekolah' ? 'Informasi Sekolah' : 'Pengaturan Sistem' }}</h2>
                        <p class="panel__desc">Bagian ini belum tersedia.</p>
                    </div>
                </div>
            </section>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const btn = document.getElementById('btn-edit');
        if (!btn) return;
        btn.addEventListener('click', function () {
            document.querySelectorAll('[data-editable]').forEach(el => {
                el.readOnly = false;
            });

            const footer = document.getElementById('profil-foot');
            if (footer) footer.hidden = false;

            btn.hidden = true;

            const nameInput = document.getElementById('nama_pengguna');
            if (nameInput) nameInput.focus();
        });
    })();
</script>
@endpush
