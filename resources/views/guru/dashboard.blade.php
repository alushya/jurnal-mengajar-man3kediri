
@extends('layouts.guru', ['activeMenu' => 'dashboard'])

@section('title', 'Dashboard Guru')
@section('breadcrumb', 'Dashboard')

@push('styles')
    .page-header { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
    .page-title { font-family: var(--font-heading); font-size: 28px; font-weight: 700; line-height: 1.2; letter-spacing: -0.02em; }
    .welcome { margin-top: 8px; font-family: var(--font-heading); font-size: 16px; font-weight: 600; color: var(--color-primary-700); }
    .page-subtitle { margin-top: 4px; font-size: 14px; color: var(--color-neutral-600); }
    .chips { display: flex; gap: 12px; }
    .chip { display: inline-flex; align-items: center; gap: 8px; height: 36px; padding: 0 16px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: var(--color-white); font-size: 13px; font-weight: 600; }
    .chip svg { width: 15px; height: 15px; color: var(--color-neutral-600); }
    .chip--active { background: var(--color-primary-50); color: var(--color-primary-700); }
    .chip__dot { width: 8px; height: 8px; border-radius: 9999px; background: var(--color-success); }

    .scan { display: flex; align-items: center; gap: 16px; background: var(--color-primary-50); border-color: var(--color-success-border); }
    .scan__icon { width: 48px; height: 48px; flex-shrink: 0; border-radius: 10px; display: flex; align-items: center; justify-content: center; background: var(--color-primary-600); color: #FFFFFF; }
    .scan__icon svg { width: 24px; height: 24px; }
    .scan__text { flex: 1; min-width: 0; }
    .scan__title { font-family: var(--font-heading); font-size: 20px; font-weight: 600; }
    .scan__desc { margin-top: 4px; font-size: 14px; font-weight: 500; color: var(--color-neutral-800); }
    .scan__next { margin-top: 8px; font-size: 12px; font-weight: 600; color: var(--color-primary-700); }
    .scan .btn { height: 56px; padding: 0 24px; font-size: 16px; }
    .scan .btn svg { width: 20px; height: 20px; }

    .stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
    .stat { display: flex; justify-content: space-between; gap: 12px; padding: 20px; }
    .stat__label, .stat__note { font-size: 12.5px; color: var(--color-neutral-600); }
    .stat__label { font-weight: 600; }
    .stat__value { margin: 6px 0 4px; font-family: var(--font-heading); font-size: 28px; font-weight: 600; line-height: 1.2; }
    .stat__icon { width: 40px; height: 40px; flex-shrink: 0; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
    .stat__icon svg { width: 20px; height: 20px; }
    .tone-primary { background: var(--color-primary-50); color: var(--color-primary-700); }
    .tone-success { background: var(--color-success-bg); color: var(--color-success); }
    .tone-info { background: var(--color-info-bg); color: var(--color-info); }
    .tone-warning { background: var(--color-warning-bg); color: var(--color-warning); }

    .panel { padding: 0; }
    .panel__head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 20px 24px; border-bottom: 1px solid var(--color-neutral-200); }
    .panel__title { display: flex; align-items: center; gap: 8px; font-family: var(--font-heading); font-size: 18px; font-weight: 600; }
    .panel__title svg { width: 17px; height: 17px; color: var(--color-neutral-600); }
    .panel__desc { margin-top: 2px; font-size: 12.5px; color: var(--color-neutral-600); }
    .panel__count { font-size: 12.5px; font-weight: 600; color: var(--color-neutral-600); }

    .table-scroll { overflow-x: auto; }
    .table { width: 100%; border-collapse: collapse; }
    .table th { padding: 13px 12px; text-align: left; font-size: 14px; font-weight: 600; background: var(--color-neutral-100); white-space: nowrap; }
    .table td { padding: 12px; font-size: 14px; font-weight: 500; border-top: 1px solid var(--color-neutral-200); white-space: nowrap; }
    .table .strong { font-size: inherit; font-weight: 700; }
    .table .right { text-align: right; }
    .sub { display: block; margin-top: 4px; font-size: 12px; color: var(--color-neutral-600); }

    .bottom { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; align-items: start; }
    .reminder { margin: 20px; padding: 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px; border: 1px solid var(--color-warning-border); border-radius: 8px; background: var(--color-warning-bg); }
    .item-title { font-size: 13.5px; font-weight: 600; }
    .item-meta { margin-top: 2px; font-size: 12px; color: var(--color-neutral-600); }
    .activity { list-style: none; }
    .activity li { display: flex; gap: 12px; padding: 12px 24px; border-top: 1px solid var(--color-neutral-200); }
    .activity li:first-child { border-top: none; }
    .activity__dot { width: 8px; height: 8px; margin-top: 6px; flex-shrink: 0; border-radius: 9999px; background: var(--color-success); }
    .activity__dot--info { background: var(--color-info); }

    @media (max-width: 1100px) {
        .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .bottom { grid-template-columns: 1fr; }
    }

    @media (max-width: 700px) {
        .scan { flex-wrap: wrap; }
        .scan .btn { width: 100%; }
        .chips { flex-wrap: wrap; }
    }
@endpush

@section('content')
    @php
        // Data contoh sesuai desain (belum diambil dari database).
        $jadwal = [
            ['jam' => 'Jam 1–2', 'waktu' => '07.00–08.30', 'mapel' => 'Informatika', 'kelas' => 'X A', 'ruang' => 'Ruang 101', 'kbm' => 'Selesai', 'mulai' => null, 'jurnal' => 'Menunggu Jurnal', 'aksi' => 'isi'],
            ['jam' => 'Jam 3–4', 'waktu' => '08.30–10.00', 'mapel' => 'Informatika', 'kelas' => 'X B', 'ruang' => 'Ruang 102', 'kbm' => 'Berlangsung', 'mulai' => '08.32 WIB', 'jurnal' => 'Belum Tersedia', 'aksi' => 'presensi'],
            ['jam' => 'Jam 5–6', 'waktu' => '10.15–11.45', 'mapel' => 'Informatika', 'kelas' => 'XI A', 'ruang' => 'Ruang 201', 'kbm' => 'Belum Dimulai', 'mulai' => null, 'jurnal' => 'Belum Tersedia', 'aksi' => null],
            ['jam' => 'Jam 7–8', 'waktu' => '12.30–14.00', 'mapel' => 'Informatika', 'kelas' => 'XI B', 'ruang' => 'Ruang 202', 'kbm' => 'Izin Disetujui', 'mulai' => null, 'jurnal' => 'Belum Tersedia', 'aksi' => null],
        ];

        $hitung = collect($jadwal);
        $menunggu = $hitung->where('jurnal', 'Menunggu Jurnal');
        $berikutnya = $hitung->firstWhere('kbm', 'Belum Dimulai');
        $hariIni = now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y');
        $namaSapaan = \Illuminate\Support\Str::before(auth()->user()->nama_pengguna, ',');

        $stats = [
            ['Jadwal Hari Ini', $hitung->count(), 'Sesi mengajar terjadwal', 'primary', '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>'],
            ['KBM Selesai', $hitung->where('kbm', 'Selesai')->count(), 'Sesi telah berakhir', 'success', '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>'],
            ['KBM Berlangsung', $hitung->where('kbm', 'Berlangsung')->count(), 'Sedang berjalan saat ini', 'info', '<path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>'],
            ['Menunggu Jurnal', $menunggu->count(), 'Perlu segera diisi', 'warning', '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>'],
        ];
    @endphp

    {{-- HEADER DASHBOARD --}}
    <section class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="welcome">Selamat Datang, {{ $namaSapaan }}!</p>
            <p class="page-subtitle">Pantau jadwal mengajar dan aktivitas pembelajaran Anda hari ini.</p>
        </div>

        <div class="chips">
            <span class="chip">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M8 2v4"/>
                    <path d="M16 2v4"/>
                    <rect width="18" height="18" x="3" y="4" rx="2"/>
                    <path d="M3 10h18"/>
                </svg>
                {{ $hariIni }}
            </span>

            <span class="chip chip--active">
                <span class="chip__dot" aria-hidden="true"></span>
                Semester Ganjil 2026/2027
            </span>
        </div>
    </section>

    {{-- SCAN QR CODE --}}
    <section class="card scan">
        <span class="scan__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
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
        </span>

        <div class="scan__text">
            <h2 class="scan__title">Mulai Kegiatan Belajar Mengajar</h2>

            <p class="scan__desc">
                Pindai QR Code yang tersedia di ruang kelas untuk memulai KBM sesuai jadwal mengajar Anda.
            </p>

            @if ($berikutnya)
                <p class="scan__next">
                    Jadwal berikutnya: {{ $berikutnya['mapel'] }} — Kelas {{ $berikutnya['kelas'] }} ({{ $berikutnya['ruang'] }}) • {{ $berikutnya['waktu'] }} WIB
                </p>
            @endif
        </div>

        {{-- Tombol menuju halaman Scan QR --}}
        <a href="{{ route('guru.scan-qr') }}" class="btn btn--primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 7V5a2 2 0 0 1 2-2h2"/>
                <path d="M17 3h2a2 2 0 0 1 2 2v2"/>
                <path d="M21 17v2a2 2 0 0 1-2 2h-2"/>
                <path d="M7 21H5a2 2 0 0 1-2-2v-2"/>
                <path d="M7 12h10"/>
            </svg>
            Scan QR Code
        </a>
    </section>

    {{-- STATISTIK --}}
    <section class="stats">
        @foreach ($stats as [$label, $nilai, $catatan, $warna, $ikon])
            <div class="card stat">
                <div>
                    <p class="stat__label">{{ $label }}</p>
                    <p class="stat__value">{{ $nilai }}</p>
                    <p class="stat__note">{{ $catatan }}</p>
                </div>

                <span class="stat__icon tone-{{ $warna }}" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $ikon !!}</svg>
                </span>
            </div>
        @endforeach
    </section>

    {{-- JADWAL MENGAJAR --}}
    <section class="card panel">
        <div class="panel__head">
            <div>
                <h2 class="panel__title">Jadwal Mengajar Hari Ini</h2>
                <p class="panel__desc">Pindai QR Code ruang kelas untuk memulai KBM sesuai jadwal aktif Anda.</p>
            </div>

            <span class="panel__count">{{ count($jadwal) }} jadwal mengajar</span>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Jam Pelajaran</th>
                        <th>Waktu</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Ruang Kelas</th>
                        <th>Status KBM</th>
                        <th>Status Jurnal</th>
                        <th class="right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($jadwal as $j)
                        <tr>
                            <td>{{ $j['jam'] }}</td>
                            <td>{{ $j['waktu'] }}</td>
                            <td class="strong">{{ $j['mapel'] }}</td>
                            <td>{{ $j['kelas'] }}</td>
                            <td>{{ $j['ruang'] }}</td>

                            <td>
                                <x-status-badge :status="$j['kbm']" :dot="true"/>

                                @if ($j['mulai'])
                                    <span class="sub">Mulai: {{ $j['mulai'] }}</span>
                                @endif
                            </td>

                            <td>
                                <x-status-badge :status="$j['jurnal']"/>
                            </td>

                            <td class="right">
                                @if ($j['aksi'] === 'isi')
                                    <a href="{{ route('guru.jurnal-mengajar') }}"
                                    class="btn btn--primary btn--sm">
                                        Isi Jurnal
                                    </a>
                                @elseif ($j['aksi'] === 'presensi')
                                    <a href="{{ route('guru.presensi-siswa') }}"
                                    class="btn btn--outline btn--sm">
                                        Lihat Presensi
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- PENGINGAT DAN AKTIVITAS --}}
    <div class="bottom">

        <section class="card panel">
            <div class="panel__head">
                <h2 class="panel__title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                    </svg>
                    Pengingat Jurnal
                </h2>

                <x-status-badge :status="$menunggu->count() . ' menunggu'" tone="warning"/>
            </div>

            @foreach ($menunggu as $j)
                <div class="reminder">
                    <div>
                        <p class="item-title">{{ $j['mapel'] }} — Kelas {{ $j['kelas'] }}</p>
                        <p class="item-meta">{{ $hariIni }} • {{ $j['jam'] }} ({{ $j['waktu'] }})</p>
                    </div>

                    <a href="{{ route('guru.jurnal-mengajar') }}"
                    class="btn btn--primary btn--sm">
                        Isi Jurnal
                    </a>
                </div>
            @endforeach
        </section>

        <section class="card panel">
            <div class="panel__head">
                <h2 class="panel__title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                        <path d="M3 3v5h5"/>
                        <path d="M12 7v5l4 2"/>
                    </svg>
                    Aktivitas Terakhir
                </h2>
            </div>

            <ul class="activity">
                <li>
                    <span class="activity__dot"></span>
                    <div>
                        <p class="item-title">KBM Informatika kelas X A selesai.</p>
                        <p class="item-meta">Hari ini, 08.30 WIB</p>
                    </div>
                </li>

                <li>
                    <span class="activity__dot activity__dot--info"></span>
                    <div>
                        <p class="item-title">Presensi siswa kelas X B berhasil dicatat.</p>
                        <p class="item-meta">Hari ini, 08.35 WIB</p>
                    </div>
                </li>

                <li>
                    <span class="activity__dot"></span>
                    <div>
                        <p class="item-title">Jurnal Mengajar Informatika kelas XI A berhasil dikirim.</p>
                        <p class="item-meta">Kemarin, 14.10 WIB</p>
                    </div>
                </li>
            </ul>
        </section>

    </div>
@endsection