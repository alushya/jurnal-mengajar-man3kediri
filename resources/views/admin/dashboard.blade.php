@extends('layouts.admin', ['activeMenu' => 'dashboard'])

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Dashboard')

@push('styles')
    /* Page Header */
    .page-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .page-title {
        font-family: var(--font-heading);
        font-size: 28px;
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.02em;
        color: var(--color-neutral-950);
    }

    .page-greeting {
        margin-top: 6px;
        font-size: 15px;
        font-weight: 600;
        color: var(--color-primary-700);
        line-height: 1.35;
    }

    .page-subtitle {
        margin-top: 3px;
        font-size: 13.5px;
        color: var(--color-neutral-600);
        line-height: 1.45;
    }

    .header-chips {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .info-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 36px;
        padding: 0 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        white-space: nowrap;
    }

    .info-chip svg {
        width: 15px;
        height: 15px;
        color: var(--color-neutral-600);
    }

    .info-chip--date {
        background: var(--color-white);
        border: 1px solid var(--color-neutral-200);
        color: var(--color-neutral-800);
    }

    .info-chip--semester {
        background: var(--color-primary-100);
        border: 1px solid #C9E2D2;
        color: var(--color-primary-700);
        font-weight: 600;
    }

    .info-chip__dot {
        width: 7px;
        height: 7px;
        border-radius: 9999px;
        background: var(--color-success);
    }

    /* Statistic Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 16px;
    }

    .stat-card {
        background: var(--color-white);
        border: 1px solid var(--color-neutral-200);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card);
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 16px;
        min-height: 156px;
    }

    .stat-card__top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .stat-card__label {
        font-size: 13px;
        font-weight: 500;
        line-height: 1.35;
        color: var(--color-neutral-600);
    }

    .stat-card__icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-card__icon svg {
        width: 18px;
        height: 18px;
    }

    .stat-card__icon--green { background: var(--color-primary-100); color: var(--color-primary-700); }
    .stat-card__icon--blue { background: var(--color-info-bg); color: var(--color-info); }
    .stat-card__icon--red { background: var(--color-error-bg); color: var(--color-error); }
    .stat-card__icon--amber { background: var(--color-warning-bg); color: var(--color-warning); }

    .stat-card__bottom {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .stat-card__value {
        font-family: var(--font-heading);
        font-size: 32px;
        font-weight: 700;
        line-height: 1.1;
        letter-spacing: -0.02em;
        color: var(--color-neutral-950);
    }

    .stat-card__hint {
        font-size: 12px;
        line-height: 1.4;
        color: var(--color-neutral-600);
    }

    /* Section Header inside Card */
    .card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .card-head--inline {
        align-items: center;
    }

    .card-title {
        font-family: var(--font-heading);
        font-size: 20px;
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: -0.015em;
        color: var(--color-neutral-950);
    }

    .card-title--sm {
        font-size: 17px;
    }

    .card-subtitle {
        margin-top: 4px;
        font-size: 13px;
        color: var(--color-neutral-600);
    }

    .card-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    /* Filter Toolbar */
    .filter-bar {
        margin-top: 18px;
        display: grid;
        grid-template-columns: minmax(220px, 1.45fr) minmax(160px, 1fr) minmax(150px, 0.9fr) minmax(170px, 1fr);
        gap: 12px;
    }

    .control-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .control-icon {
        position: absolute;
        left: 12px;
        width: 16px;
        height: 16px;
        color: var(--color-neutral-400);
        pointer-events: none;
    }

    .control {
        width: 100%;
        height: 40px;
        padding: 0 12px;
        border-radius: var(--radius-control);
        border: 1px solid var(--color-neutral-200);
        background: var(--color-white);
        color: var(--color-neutral-950);
        font-size: 13.5px;
        outline: none;
        transition: border-color 150ms ease, box-shadow 150ms ease;
    }

    .control--search {
        padding-left: 38px;
    }

    .control::placeholder {
        color: var(--color-neutral-400);
    }

    .control:hover {
        border-color: #CBD5CE;
    }

    .control:focus {
        border-color: var(--color-primary-600);
        box-shadow: 0 0 0 3px rgba(33, 132, 86, 0.12);
    }

    /* Data Table */
    .table-scroll {
        width: 100%;
        overflow-x: auto;
        margin-top: 18px;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 720px;
    }

    .data-table--compact {
        min-width: 520px;
    }

    .data-table thead th {
        padding: 11px 14px;
        text-align: left;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--color-neutral-600);
        background: #F6F8F7;
        border-top: 1px solid var(--color-neutral-200);
        border-bottom: 1px solid var(--color-neutral-200);
        white-space: nowrap;
    }

    .data-table thead th:first-child {
        border-top-left-radius: 8px;
    }

    .data-table thead th:last-child {
        border-top-right-radius: 8px;
    }

    .data-table tbody td {
        padding: 14px;
        border-bottom: 1px solid #EDF1EE;
        font-size: 13.5px;
        color: var(--color-neutral-800);
        vertical-align: middle;
    }

    .data-table tbody tr:last-child td {
        border-bottom: none;
    }

    .data-table tbody tr:hover td {
        background: #FAFBFB;
    }

    .cell-strong {
        font-weight: 600;
        color: var(--color-neutral-950);
    }

    .cell-time {
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .th-right, .td-right {
        text-align: right !important;
    }

    .empty-row td {
        text-align: center;
        padding: 28px 14px !important;
        color: var(--color-neutral-600);
        font-size: 13px;
    }

    /* Two-column Middle Grid */
    .split-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.55fr);
        gap: 20px;
        align-items: stretch;
    }

    .journal-card {
        display: flex;
        flex-direction: column;
    }

    .progress-meta {
        margin-top: 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-size: 12.5px;
    }

    .progress-meta__label {
        color: var(--color-neutral-600);
    }

    .progress-meta__value {
        font-weight: 700;
        color: var(--color-neutral-950);
    }

    .progress-track {
        margin-top: 9px;
        width: 100%;
        height: 8px;
        border-radius: 9999px;
        background: var(--color-neutral-100);
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 9999px;
        background: var(--color-primary-600);
    }

    .mini-stats {
        margin-top: 18px;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .mini-stat {
        border-radius: 10px;
        padding: 14px 16px;
        border: 1px solid transparent;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .mini-stat__label {
        font-size: 12px;
        font-weight: 500;
    }

    .mini-stat__value {
        font-family: var(--font-heading);
        font-size: 22px;
        font-weight: 700;
        line-height: 1.2;
    }

    .mini-stat--neutral {
        background: var(--color-neutral-100);
        border-color: var(--color-neutral-200);
    }
    .mini-stat--neutral .mini-stat__label { color: var(--color-neutral-600); }
    .mini-stat--neutral .mini-stat__value { color: var(--color-neutral-950); }

    .mini-stat--success {
        background: var(--color-success-bg);
        border-color: var(--color-success-border);
    }
    .mini-stat--success .mini-stat__label,
    .mini-stat--success .mini-stat__value { color: var(--color-success); }

    .mini-stat--warning {
        background: var(--color-warning-bg);
        border-color: var(--color-warning-border);
    }
    .mini-stat--warning .mini-stat__label,
    .mini-stat--warning .mini-stat__value { color: var(--color-warning); }

    .journal-note {
        margin-top: auto;
        padding-top: 20px;
        font-size: 12.5px;
        line-height: 1.55;
        color: var(--color-neutral-600);
    }

    .journal-note::before {
        content: '';
        display: block;
        height: 1px;
        background: var(--color-neutral-200);
        margin-bottom: 14px;
    }

    /* Recent Activities */
    .activity-grid {
        margin-top: 16px;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .activity-item {
        background: #F6F8F7;
        border: 1px solid #E5ECE7;
        border-radius: 10px;
        padding: 14px 16px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .activity-item__icon {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .activity-item__icon--blue { color: var(--color-info); }
    .activity-item__icon--green { color: var(--color-success); }
    .activity-item__icon--amber { color: var(--color-warning-dot); }

    .activity-item__title {
        font-size: 13px;
        font-weight: 600;
        line-height: 1.35;
        color: var(--color-neutral-950);
    }

    .activity-item__meta {
        margin-top: 3px;
        font-size: 12px;
        line-height: 1.4;
        color: var(--color-neutral-600);
    }

    /* Modal Detail Grid */
    .detail-list {
        display: grid;
        grid-template-columns: 128px 1fr;
        gap: 10px 14px;
        font-size: 13.5px;
    }

    .detail-list dt {
        color: var(--color-neutral-600);
        font-weight: 500;
    }

    .detail-list dd {
        color: var(--color-neutral-950);
        font-weight: 500;
    }

    @media (max-width: 1240px) {
        .stats-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .split-grid {
            grid-template-columns: 1fr;
        }
        .activity-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 960px) {
        .filter-bar {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
@endpush

@section('content')
    @php
        $statCards = $statCards ?? [
            ['label' => 'Total Kelas', 'value' => 36, 'hint' => 'Rombel aktif semester ini', 'icon' => 'graduation', 'tone' => 'green'],
            ['label' => 'KBM Berlangsung', 'value' => 24, 'hint' => 'Sesi aktif pada jam ke-3', 'icon' => 'book', 'tone' => 'blue'],
            ['label' => 'Kelas Kosong', 'value' => 2, 'hint' => 'Perlu cek guru piket', 'icon' => 'alert', 'tone' => 'red'],
            ['label' => 'Menunggu Jurnal', 'value' => 4, 'hint' => 'Sesi selesai belum diisi', 'icon' => 'clock', 'tone' => 'amber'],
            ['label' => 'Pengajuan Izin', 'value' => 3, 'hint' => 'Menunggu tinjauan admin', 'icon' => 'clipboard', 'tone' => 'green'],
        ];

        $kbmRows = $kbmRows ?? [
            ['waktu' => '07.00 – 08.30', 'kelas' => 'XII IPA 2', 'mapel' => 'Matematika Wajib', 'guru' => 'Siti Aminah, S.Pd.', 'status_kbm' => 'Selesai', 'status_jurnal' => 'Jurnal Tercatat'],
            ['waktu' => '08.30 – 10.00', 'kelas' => 'XI IPS 1', 'mapel' => 'Ekonomi', 'guru' => 'Hendra Wijaya, M.E.', 'status_kbm' => 'Berlangsung', 'status_jurnal' => 'Belum Tersedia'],
            ['waktu' => '08.30 – 10.00', 'kelas' => 'X IPA 1', 'mapel' => 'Fisika', 'guru' => 'Budi Santoso, S.Pd.', 'status_kbm' => 'Kosong', 'status_jurnal' => 'Belum Tersedia'],
            ['waktu' => '08.30 – 10.00', 'kelas' => 'X Agama 1', 'mapel' => 'Fikih', 'guru' => 'Nurul Hidayah, M.Ag.', 'status_kbm' => 'Izin Disetujui', 'status_jurnal' => 'Belum Tersedia'],
            ['waktu' => '07.00 – 08.30', 'kelas' => 'XI IPA 3', 'mapel' => 'Bahasa Indonesia', 'guru' => 'Rina Kusuma, S.Si.', 'status_kbm' => 'Selesai', 'status_jurnal' => 'Menunggu Jurnal'],
            ['waktu' => '10.15 – 11.45', 'kelas' => 'XII IPS 2', 'mapel' => 'Sejarah Indonesia', 'guru' => 'Ahmad Zaini, S.Pd.I.', 'status_kbm' => 'Belum Dimulai', 'status_jurnal' => 'Belum Tersedia'],
        ];

        $izinRows = $izinRows ?? [
            ['guru' => 'Nurul Hidayah, M.Ag.', 'tanggal' => '23 Des 2026', 'jadwal' => 'X Agama 1 (Jam 3–4)', 'status' => 'Disetujui', 'action' => 'Detail', 'alasan' => 'Mengikuti rapat koordinasi MGMP tingkat kota.', 'tugas' => 'Latihan soal halaman 48–50 dikumpulkan ke ketua kelas.'],
            ['guru' => 'Budi Santoso, S.Pd.', 'tanggal' => '24 Des 2026', 'jadwal' => 'XI IPA 1 (Jam 1–2)', 'status' => 'Menunggu Persetujuan', 'action' => 'Tinjau', 'alasan' => 'Keperluan keluarga mendesak (surat keterangan terlampir).', 'tugas' => 'Merangkum materi hukum Newton dan mengerjakan 5 soal evaluasi.'],
            ['guru' => 'Dian Permata, S.Pd.', 'tanggal' => '22 Des 2026', 'jadwal' => 'XII Bahasa (Jam 5–6)', 'status' => 'Ditolak', 'action' => 'Detail', 'alasan' => 'Jadwal bentrok dengan agenda pribadi tanpa pengganti.', 'tugas' => '-'],
        ];

        $jurnalSummary = $jurnalSummary ?? [
            'sesi_selesai' => 18,
            'jurnal_tercatat' => 14,
            'menunggu_jurnal' => 4,
            'belum_tersedia' => 18,
        ];
        $progressPct = $jurnalSummary['sesi_selesai'] > 0
            ? (int) round(($jurnalSummary['jurnal_tercatat'] / $jurnalSummary['sesi_selesai']) * 100)
            : 0;

        $activities = $activities ?? [
            ['tone' => 'blue', 'icon' => 'book', 'title' => 'Sesi KBM dimulai di XI IPS 1', 'meta' => 'Hendra Wijaya, M.E. • 08.32 WIB'],
            ['tone' => 'green', 'icon' => 'check', 'title' => 'Jurnal mengajar XII IPA 2 tercatat', 'meta' => 'Siti Aminah, S.Pd. • 08.28 WIB'],
            ['tone' => 'amber', 'icon' => 'clipboard', 'title' => 'Pengajuan izin mengajar baru', 'meta' => 'Budi Santoso, S.Pd. • 08.15 WIB'],
            ['tone' => 'green', 'icon' => 'file', 'title' => 'Catatan evaluasi jurnal ditambahkan', 'meta' => 'Drs. H. M. Ridwan • 07.50 WIB'],
        ];

        $kelasOptions = collect($kbmRows)->pluck('kelas')->unique()->sort()->values();
        $statusKbmOptions = ['Belum Dimulai', 'Kosong', 'Berlangsung', 'Selesai', 'Tidak Terlaksana', 'Izin Disetujui'];
    @endphp

    {{-- Header Halaman --}}
    <section class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-greeting">Selamat Datang, Admin!</p>
            <p class="page-subtitle">Pantau aktivitas kegiatan belajar mengajar dan informasi sekolah hari ini.</p>
        </div>

        <div class="header-chips">
            <span class="info-chip info-chip--date">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M8 2v4"/>
                    <path d="M16 2v4"/>
                    <rect width="18" height="18" x="3" y="4" rx="2"/>
                    <path d="M3 10h18"/>
                </svg>
                <span>{{ $tanggalHariIni ?? 'Rabu, 23 Desember 2026' }}</span>
            </span>
            <span class="info-chip info-chip--semester">
                <span class="info-chip__dot" aria-hidden="true"></span>
                <span>{{ $periodeAktif ?? 'Semester Ganjil 2026/2027' }}</span>
            </span>
        </div>
    </section>

    {{-- 5 Kartu Statistik --}}
    <section class="stats-grid" aria-label="Ringkasan statistik hari ini">
        @foreach ($statCards as $stat)
            <article class="stat-card">
                <div class="stat-card__top">
                    <span class="stat-card__label">{{ $stat['label'] }}</span>
                    <span class="stat-card__icon stat-card__icon--{{ $stat['tone'] }}" aria-hidden="true">
                        @switch($stat['icon'])
                            @case('graduation')
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/>
                                    <path d="M22 10v6"/>
                                    <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>
                                </svg>
                                @break
                            @case('book')
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 7v14"/>
                                    <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>
                                </svg>
                                @break
                            @case('alert')
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="12" x2="12" y1="8" y2="12"/>
                                    <line x1="12" x2="12.01" y1="16" y2="16"/>
                                </svg>
                                @break
                            @case('clock')
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                @break
                            @default
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                    <path d="M12 11h4"/>
                                    <path d="M12 16h4"/>
                                    <path d="M8 11h.01"/>
                                    <path d="M8 16h.01"/>
                                </svg>
                        @endswitch
                    </span>
                </div>
                <div class="stat-card__bottom">
                    <div class="stat-card__value">{{ $stat['value'] }}</div>
                    <p class="stat-card__hint">{{ $stat['hint'] }}</p>
                </div>
            </article>
        @endforeach
    </section>

    {{-- Tabel Monitoring KBM Hari Ini --}}
    <section class="card" aria-labelledby="monitoring-heading">
        <div class="card-head">
            <div>
                <h2 id="monitoring-heading" class="card-title">Monitoring KBM Hari Ini</h2>
                <p class="card-subtitle">Pantau status kegiatan belajar mengajar di seluruh kelas.</p>
            </div>
            <div class="card-actions">
            <button type="button" class="btn btn--outline-primary" id="exportKbm">
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                    <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                    <path d="M8 13h2"/>
                    <path d="M14 13h2"/>
                    <path d="M8 17h2"/>
                    <path d="M14 17h2"/>
                </svg>
                <span>Unduh Excel</span>
            </button>
                <a href="{{ route('admin.monitoring-kbm') }}" class="btn btn--soft">Lihat Semua</a>
            </div>
        </div>

        <div class="filter-bar">
            <div class="control-wrap">
                <svg class="control-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input id="filter-search" type="search" class="control control--search" placeholder="Cari guru atau mata pelajaran...">
            </div>

            <input id="filter-date" type="date" class="control" value="2026-12-23" aria-label="Pilih tanggal KBM">

            <select id="filter-kelas" class="control" aria-label="Filter kelas">
                <option value="">Semua Kelas</option>
                @foreach ($kelasOptions as $kelas)
                    <option value="{{ $kelas }}">{{ $kelas }}</option>
                @endforeach
            </select>

            <select id="filter-status" class="control" aria-label="Filter status KBM">
                <option value="">Semua Status KBM</option>
                @foreach ($statusKbmOptions as $statusOpt)
                    <option value="{{ $statusOpt }}">{{ $statusOpt }}</option>
                @endforeach
            </select>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru</th>
                        <th>Status KBM</th>
                        <th>Status Jurnal</th>
                    </tr>
                </thead>
                <tbody id="kbm-tbody">
                    @foreach ($kbmRows as $row)
                        <tr
                            data-search="{{ strtolower($row['guru'] . ' ' . $row['mapel'] . ' ' . $row['kelas']) }}"
                            data-tanggal="{{ $tanggalFilter ?? '2026-12-23' }}"
                            data-kelas="{{ $row['kelas'] }}"
                            data-status="{{ $row['status_kbm'] }}"
                        >
                            <td class="cell-time">{{ $row['waktu'] }}</td>
                            <td class="cell-strong">{{ $row['kelas'] }}</td>
                            <td>{{ $row['mapel'] }}</td>
                            <td>{{ $row['guru'] }}</td>
                            <td><x-status-badge :status="$row['status_kbm']" :dot="true" /></td>
                            <td><x-status-badge :status="$row['status_jurnal']" /></td>
                        </tr>
                    @endforeach
                    <tr id="kbm-empty-row" class="empty-row" style="display: none;">
                        <td colspan="6">Tidak ada jadwal KBM yang sesuai dengan pencarian atau filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- Grid Tengah: Status Jurnal & Pengajuan Izin --}}
    <section class="split-grid">
        <article class="card journal-card" aria-labelledby="jurnal-heading">
            <div class="card-head card-head--inline">
                <h2 id="jurnal-heading" class="card-title">Status Jurnal Mengajar</h2>
                <a href="{{ route('admin.jurnal-mengajar') }}" class="link-primary">Lihat Semua Jurnal</a>
            </div>

            <div class="progress-meta">
                <span class="progress-meta__label">Progres Pengisian Jurnal Selesai</span>
                <span class="progress-meta__value">{{ $jurnalSummary['jurnal_tercatat'] }} / {{ $jurnalSummary['sesi_selesai'] }} ({{ $progressPct }}%)</span>
            </div>
            <div class="progress-track" role="progressbar" aria-valuenow="{{ $progressPct }}" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-fill" style="width: {{ $progressPct }}%;"></div>
            </div>

            <div class="mini-stats">
                <div class="mini-stat mini-stat--neutral">
                    <span class="mini-stat__label">Sesi Selesai</span>
                    <span class="mini-stat__value">{{ $jurnalSummary['sesi_selesai'] }}</span>
                </div>
                <div class="mini-stat mini-stat--success">
                    <span class="mini-stat__label">Jurnal Tercatat</span>
                    <span class="mini-stat__value">{{ $jurnalSummary['jurnal_tercatat'] }}</span>
                </div>
                <div class="mini-stat mini-stat--warning">
                    <span class="mini-stat__label">Menunggu Jurnal</span>
                    <span class="mini-stat__value">{{ $jurnalSummary['menunggu_jurnal'] }}</span>
                </div>
                <div class="mini-stat mini-stat--neutral">
                    <span class="mini-stat__label">Belum Tersedia</span>
                    <span class="mini-stat__value">{{ $jurnalSummary['belum_tersedia'] }}</span>
                </div>
            </div>

            <p class="journal-note">
                Jurnal yang dikirim guru langsung tercatat otomatis. Admin dapat meninjau detail dan menambahkan catatan evaluasi.
            </p>
        </article>

        <article class="card" aria-labelledby="izin-heading">
            <div class="card-head card-head--inline">
                <h2 id="izin-heading" class="card-title">Pengajuan Izin Guru</h2>
                <div class="card-actions">
                <button type="button" class="btn btn--outline-primary" id="exportIzin">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                        <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                        <path d="M8 13h2"/>
                        <path d="M14 13h2"/>
                        <path d="M8 17h2"/>
                        <path d="M14 17h2"/>
                    </svg>
                    <span>Unduh Excel</span>
                </button>
                    <a href="{{ route('admin.pengajuan-izin') }}" class="link-primary">Lihat Semua Pengajuan</a>
                </div>
            </div>

            <div class="table-scroll">
                <table class="data-table data-table--compact">
                    <thead>
                        <tr>
                            <th>Nama Guru</th>
                            <th>Tanggal Izin</th>
                            <th>Jadwal Mengajar</th>
                            <th>Status Pengajuan</th>
                            <th class="th-right">Action</th>
                        </tr>
                    </thead>
                    <tbody id="izin-tbody">
                        @foreach ($izinRows as $izin)
                            <tr>
                                <td class="cell-strong">{{ $izin['guru'] }}</td>
                                <td class="cell-time">{{ $izin['tanggal'] }}</td>
                                <td>{{ $izin['jadwal'] }}</td>
                                <td><x-status-badge :status="$izin['status']" /></td>
                                <td class="td-right">
                                    <button
                                        type="button"
                                        class="btn btn--sm {{ $izin['action'] === 'Tinjau' ? 'btn--primary' : 'btn--outline' }}"
                                        data-izin-modal
                                        data-guru="{{ $izin['guru'] }}"
                                        data-tanggal="{{ $izin['tanggal'] }}"
                                        data-jadwal="{{ $izin['jadwal'] }}"
                                        data-status="{{ $izin['status'] }}"
                                        data-alasan="{{ $izin['alasan'] }}"
                                        data-tugas="{{ $izin['tugas'] }}"
                                        data-mode="{{ $izin['action'] }}"
                                    >
                                        {{ $izin['action'] }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    {{-- Aktivitas Terbaru --}}
    <section class="card" aria-labelledby="aktivitas-heading">
        <h2 id="aktivitas-heading" class="card-title card-title--sm">Aktivitas Terbaru</h2>
        <div class="activity-grid">
            @foreach ($activities as $activity)
                <article class="activity-item">
                    @switch($activity['icon'])
                        @case('book')
                            <svg class="activity-item__icon activity-item__icon--{{ $activity['tone'] }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 7v14"/>
                                <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>
                            </svg>
                            @break
                        @case('check')
                            <svg class="activity-item__icon activity-item__icon--{{ $activity['tone'] }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                            @break
                        @case('clipboard')
                            <svg class="activity-item__icon activity-item__icon--{{ $activity['tone'] }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                <path d="M12 11h4"/>
                                <path d="M12 16h4"/>
                                <path d="M8 11h.01"/>
                                <path d="M8 16h.01"/>
                            </svg>
                            @break
                        @default
                            <svg class="activity-item__icon activity-item__icon--{{ $activity['tone'] }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                                <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                                <path d="M10 9H8"/>
                                <path d="M16 13H8"/>
                                <path d="M16 17H8"/>
                            </svg>
                    @endswitch
                    <div>
                        <p class="activity-item__title">{{ $activity['title'] }}</p>
                        <p class="activity-item__meta">{{ $activity['meta'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Modal Detail / Tinjau Pengajuan Izin (simulasi) --}}
    <div id="izin-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="izin-modal-title">
        <div class="modal">
            <div class="modal__head">
                <h3 id="izin-modal-title" class="modal__title">Detail Pengajuan Izin</h3>
                <button type="button" class="modal__close" id="izin-modal-close" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal__body">
                <dl class="detail-list">
                    <dt>Nama Guru</dt>
                    <dd id="m-guru">-</dd>
                    <dt>Tanggal Izin</dt>
                    <dd id="m-tanggal">-</dd>
                    <dt>Jadwal Mengajar</dt>
                    <dd id="m-jadwal">-</dd>
                    <dt>Status</dt>
                    <dd id="m-status">-</dd>
                    <dt>Alasan</dt>
                    <dd id="m-alasan">-</dd>
                    <dt>Informasi Tugas</dt>
                    <dd id="m-tugas">-</dd>
                </dl>
            </div>
            <div class="modal__foot" id="izin-modal-footer">
                <button type="button" class="btn btn--outline" id="izin-modal-cancel">Tutup</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            // Filter tabel Monitoring KBM (simulasi client-side)
            const searchInput = document.getElementById('filter-search');
            const kelasSelect = document.getElementById('filter-kelas');
            const statusSelect = document.getElementById('filter-status');
            const dateInput = document.getElementById('filter-date');
            const tbody = document.getElementById('kbm-tbody');
            const emptyRow = document.getElementById('kbm-empty-row');

            function applyFilter() {
                if (!tbody) return;
                const q = (searchInput?.value || '').trim().toLowerCase();
                const kelas = kelasSelect?.value || '';
                const status = statusSelect?.value || '';
                const tanggal = dateInput?.value || '';
                const rows = tbody.querySelectorAll('tr[data-search]');
                let visibleCount = 0;

                rows.forEach(function (row) {
                    const matchQ = !q || row.dataset.search.includes(q);
                    const matchKelas = !kelas || row.dataset.kelas === kelas;
                    const matchStatus = !status || row.dataset.status === status;
                    const matchTanggal = !tanggal || row.dataset.tanggal === tanggal;
                    const show = matchQ && matchKelas && matchStatus && matchTanggal;
                    row.style.display = show ? '' : 'none';
                    if (show) visibleCount++;
                });

                if (emptyRow) {
                    emptyRow.style.display = visibleCount === 0 ? '' : 'none';
                }
            }

            [searchInput, dateInput, kelasSelect, statusSelect].forEach(function (el) {
                if (!el) return;
                el.addEventListener('input', applyFilter);
                el.addEventListener('change', applyFilter);
            });

            // Export Monitoring KBM ke CSV yang bisa dibuka di Excel
            const exportButton = document.getElementById('exportKbm');

            if (exportButton) {
                exportButton.addEventListener('click', function () {
                    const rows = Array.from(
                        document.querySelectorAll('#kbm-tbody tr[data-search]')
                    ).filter(function (row) {
                        return row.style.display !== 'none';
                    });

                    if (rows.length === 0) {
                        alert('Tidak ada data Monitoring KBM untuk diekspor.');
                        return;
                    }

                    const headers = [
                        'Waktu',
                        'Kelas',
                        'Mata Pelajaran',
                        'Guru',
                        'Status KBM',
                        'Status Jurnal'
                    ];

                    const data = rows.map(function (row) {
                        return Array.from(row.querySelectorAll('td'))
                            .slice(0, 6)
                            .map(function (cell) {
                                return cell.innerText.trim().replace(/\s+/g, ' ');
                            });
                    });

                    function escapeCsv(value) {
                        return '"' + String(value).replace(/"/g, '""') + '"';
                    }

                    const csvContent = [
                        headers.map(escapeCsv).join(';'),
                        ...data.map(function (row) {
                            return row.map(escapeCsv).join(';');
                        })
                    ].join('\r\n');

                    // BOM agar karakter Indonesia terbaca dengan benar di Excel
                    const blob = new Blob(
                        ['\uFEFF' + csvContent],
                        { type: 'text/csv;charset=utf-8;' }
                    );

                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');

                    link.href = url;
                    link.download = 'Monitoring_KBM.csv';

                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    // Beri browser waktu memulai unduhan sebelum URL dilepas.
                    window.setTimeout(function () {
                        URL.revokeObjectURL(url);
                    }, 1000);
                });
            }

            // Export Pengajuan Izin Guru
            const exportIzinButton = document.getElementById('exportIzin');

            if (exportIzinButton) {
                exportIzinButton.addEventListener('click', function () {
                    const izinTbody = document.getElementById('izin-tbody');
                    const rows = izinTbody ? izinTbody.querySelectorAll('tr') : [];

                    if (rows.length === 0) {
                        alert('Tidak ada data pengajuan izin untuk diekspor.');
                        return;
                    }

                    const headers = [
                        'Nama Guru',
                        'Tanggal Izin',
                        'Jadwal Mengajar',
                        'Status Pengajuan'
                    ];

                    const data = Array.from(rows).map(function (row) {
                        const cells = row.querySelectorAll('td');

                        return [
                            cells[0]?.innerText.trim(),
                            cells[1]?.innerText.trim(),
                            cells[2]?.innerText.trim(),
                            cells[3]?.innerText.trim()
                        ].map(value => (value || '').replace(/\s+/g, ' '));
                    });

                    function escapeCsv(value) {
                        return '"' + String(value).replace(/"/g, '""') + '"';
                    }

                    const csvContent = [
                        headers.map(escapeCsv).join(';'),
                        ...data.map(row => row.map(escapeCsv).join(';'))
                    ].join('\r\n');

                    const blob = new Blob(
                        ['\uFEFF' + csvContent],
                        { type: 'text/csv;charset=utf-8;' }
                    );

                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');

                    link.href = url;
                    link.download = 'Data_Pengajuan_Izin_Guru.csv';

                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    // Beri browser waktu memulai unduhan sebelum URL dilepas.
                    window.setTimeout(function () {
                        URL.revokeObjectURL(url);
                    }, 1000);
                });
            }

            // Modal Detail / Tinjau Pengajuan Izin
            const modal = document.getElementById('izin-modal');
            const modalTitle = document.getElementById('izin-modal-title');
            const modalFooter = document.getElementById('izin-modal-footer');
            const closeBtn = document.getElementById('izin-modal-close');
            const cancelBtn = document.getElementById('izin-modal-cancel');

            function closeModal() {
                if (modal) modal.classList.remove('is-open');
            }

            document.querySelectorAll('[data-izin-modal]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (!modal || !modalTitle || !modalFooter) return;
                    const mode = btn.dataset.mode;
                    modalTitle.textContent = mode === 'Tinjau' ? 'Tinjau Pengajuan Izin' : 'Detail Pengajuan Izin';
                    document.getElementById('m-guru').textContent = btn.dataset.guru;
                    document.getElementById('m-tanggal').textContent = btn.dataset.tanggal;
                    document.getElementById('m-jadwal').textContent = btn.dataset.jadwal;
                    document.getElementById('m-status').textContent = btn.dataset.status;
                    document.getElementById('m-alasan').textContent = btn.dataset.alasan;
                    document.getElementById('m-tugas').textContent = btn.dataset.tugas;

                    modalFooter.innerHTML = '';
                    if (mode === 'Tinjau') {
                        const rejectBtn = document.createElement('button');
                        rejectBtn.type = 'button';
                        rejectBtn.className = 'btn btn--outline';
                        rejectBtn.textContent = 'Tolak';
                        rejectBtn.addEventListener('click', function () {
                            closeModal();
                            window.showToast('Simulasi: pengajuan izin ditolak.');
                        });

                        const approveBtn = document.createElement('button');
                        approveBtn.type = 'button';
                        approveBtn.className = 'btn btn--primary';
                        approveBtn.textContent = 'Setujui Izin';
                        approveBtn.addEventListener('click', function () {
                            closeModal();
                            window.showToast('Simulasi: pengajuan izin disetujui.');
                        });

                        modalFooter.append(rejectBtn, approveBtn);
                    } else {
                        const closeOnly = document.createElement('button');
                        closeOnly.type = 'button';
                        closeOnly.className = 'btn btn--outline';
                        closeOnly.textContent = 'Tutup';
                        closeOnly.addEventListener('click', closeModal);
                        modalFooter.append(closeOnly);
                    }

                    modal.classList.add('is-open');
                });
            });

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) closeModal();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeModal();
            });
        })();
    </script>
@endpush
