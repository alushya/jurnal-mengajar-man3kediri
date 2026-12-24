@extends('layouts.admin', ['activeMenu' => 'monitoring-kbm'])

@section('title', 'Monitoring KBM')
@section('breadcrumb', 'Monitoring KBM')

@push('styles')
    /* Page Header */
    .page-header {
        display: flex;
        align-items: center;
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

    .page-subtitle {
        margin-top: 4px;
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

    /* 4 Summary Stat Cards */
    .stats-grid-4 {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .stat-card-inline {
        background: var(--color-white);
        border: 1px solid var(--color-neutral-200);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card);
        padding: 20px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .stat-card-inline__meta {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .stat-card-inline__label {
        font-size: 13px;
        font-weight: 500;
        line-height: 1.35;
        color: var(--color-neutral-600);
    }

    .stat-card-inline__value {
        font-family: var(--font-heading);
        font-size: 30px;
        font-weight: 700;
        line-height: 1.1;
        letter-spacing: -0.02em;
        color: var(--color-neutral-950);
    }

    .stat-card__icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-card__icon svg {
        width: 20px;
        height: 20px;
    }

    .stat-card__icon--green { background: var(--color-primary-100); color: var(--color-primary-700); }
    .stat-card__icon--blue { background: var(--color-info-bg); color: var(--color-info); }
    .stat-card__icon--amber { background: var(--color-warning-bg); color: var(--color-warning); }
    .stat-card__icon--success { background: var(--color-success-bg); color: var(--color-success); }

    /* Card Head */
    .card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .card-title {
        font-family: var(--font-heading);
        font-size: 20px;
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: -0.015em;
        color: var(--color-neutral-950);
    }

    .card-actions {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .count-label {
        font-size: 13px;
        color: var(--color-neutral-600);
        white-space: nowrap;
    }

    /* Filter Toolbar (5 controls) */
    .filter-bar-5 {
        margin-top: 18px;
        display: grid;
        grid-template-columns: minmax(145px, 0.9fr) minmax(140px, 0.95fr) minmax(165px, 1.15fr) minmax(190px, 1.35fr) auto;
        gap: 12px;
        align-items: center;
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

    .btn-reset {
        height: 40px;
        padding: 0 16px;
    }

    /* Data Table */
    .table-scroll {
        width: 100%;
        overflow-x: auto;
        margin-top: 20px;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 820px;
    }

    .data-table thead th {
        padding: 12px 14px;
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
        padding: 16px 14px;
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
        white-space: nowrap;
    }

    .empty-row td {
        text-align: center;
        padding: 36px 14px !important;
        color: var(--color-neutral-600);
        font-size: 13px;
    }

    /* Modal Detail Grid */
    .detail-list {
        display: grid;
        grid-template-columns: 140px 1fr;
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

    .detail-divider {
        height: 1px;
        background: var(--color-neutral-200);
        margin: 6px 0;
    }

    .detail-section-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--color-neutral-600);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .attendance-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
    }

    .attendance-box {
        background: var(--color-neutral-100);
        border: 1px solid var(--color-neutral-200);
        border-radius: 8px;
        padding: 10px 12px;
        text-align: center;
    }

    .attendance-box__val {
        font-family: var(--font-heading);
        font-size: 18px;
        font-weight: 700;
        color: var(--color-neutral-950);
    }

    .attendance-box__label {
        margin-top: 2px;
        font-size: 11.5px;
        color: var(--color-neutral-600);
    }

    .modal-wide {
        max-width: 540px;
    }

    @media (max-width: 1240px) {
        .filter-bar-5 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .stats-grid-4 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 900px) {
        .filter-bar-5 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
@endpush

@section('content')
    @php
        $statCards = $statCards ?? [
            ['label' => 'Total Jadwal Hari Ini', 'value' => 36, 'icon' => 'calendar', 'tone' => 'green'],
            ['label' => 'KBM Berlangsung', 'value' => 12, 'icon' => 'book', 'tone' => 'blue'],
            ['label' => 'Kelas Kosong', 'value' => 2, 'icon' => 'alert', 'tone' => 'amber'],
            ['label' => 'KBM Selesai', 'value' => 14, 'icon' => 'check', 'tone' => 'success'],
        ];

        $kbmList = $kbmList ?? [
            [
                'waktu' => '07.00–08.30',
                'jam_ke' => 'Jam ke-1–2',
                'kelas' => 'X A',
                'mapel' => 'Informatika',
                'guru' => 'Budi Santoso, S.Pd.',
                'status_kbm' => 'Selesai',
                'status_jurnal' => 'Jurnal Tercatat',
                'waktu_scan' => '07.03 WIB',
                'waktu_selesai' => '08.28 WIB',
                'materi' => 'Pengenalan algoritma dan flowchart dasar.',
                'presensi' => ['H' => 32, 'I' => 1, 'S' => 1, 'A' => 0],
            ],
            [
                'waktu' => '07.00–08.30',
                'jam_ke' => 'Jam ke-1–2',
                'kelas' => 'X B',
                'mapel' => 'Matematika',
                'guru' => 'Siti Aminah, S.Pd.',
                'status_kbm' => 'Kosong',
                'status_jurnal' => 'Belum Tersedia',
                'waktu_scan' => 'Belum scan QR',
                'waktu_selesai' => '-',
                'materi' => 'Belum ada catatan sesi. Perlu konfirmasi guru piket.',
                'presensi' => ['H' => 0, 'I' => 0, 'S' => 0, 'A' => 0],
            ],
            [
                'waktu' => '08.30–10.00',
                'jam_ke' => 'Jam ke-3–4',
                'kelas' => 'XI A',
                'mapel' => 'Bahasa Indonesia',
                'guru' => 'Rina Wulandari, M.Pd.',
                'status_kbm' => 'Berlangsung',
                'status_jurnal' => 'Belum Tersedia',
                'waktu_scan' => '08.32 WIB',
                'waktu_selesai' => '-',
                'materi' => 'Sesi KBM sedang berlangsung. Jurnal dapat diisi setelah sesi selesai.',
                'presensi' => ['H' => 33, 'I' => 0, 'S' => 1, 'A' => 0],
            ],
            [
                'waktu' => '10.00–11.30',
                'jam_ke' => 'Jam ke-5–6',
                'kelas' => 'XI B',
                'mapel' => 'IPA',
                'guru' => 'Ahmad Fauzi, S.Si.',
                'status_kbm' => 'Belum Dimulai',
                'status_jurnal' => 'Belum Tersedia',
                'waktu_scan' => 'Belum dimulai',
                'waktu_selesai' => '-',
                'materi' => 'Jadwal belum memasuki waktu pelaksanaan.',
                'presensi' => ['H' => 0, 'I' => 0, 'S' => 0, 'A' => 0],
            ],
            [
                'waktu' => '07.00–08.30',
                'jam_ke' => 'Jam ke-1–2',
                'kelas' => 'XII A',
                'mapel' => 'Sejarah',
                'guru' => 'Dedi Pratama, M.Pd.',
                'status_kbm' => 'Izin Disetujui',
                'status_jurnal' => 'Belum Tersedia',
                'waktu_scan' => '-',
                'waktu_selesai' => '-',
                'materi' => 'Guru izin resmi (disetujui admin). Tugas mandiri diberikan kepada ketua kelas.',
                'presensi' => ['H' => 0, 'I' => 0, 'S' => 0, 'A' => 0],
            ],
            [
                'waktu' => '07.00–08.30',
                'jam_ke' => 'Jam ke-1–2',
                'kelas' => 'XII B',
                'mapel' => 'Kimia',
                'guru' => 'Hendra Wijaya, M.Si.',
                'status_kbm' => 'Selesai',
                'status_jurnal' => 'Menunggu Jurnal',
                'waktu_scan' => '07.05 WIB',
                'waktu_selesai' => '08.30 WIB',
                'materi' => 'Sesi telah selesai namun guru belum mengirim jurnal mengajar.',
                'presensi' => ['H' => 31, 'I' => 1, 'S' => 0, 'A' => 1],
            ],
            [
                'waktu' => '07.00–08.30',
                'jam_ke' => 'Jam ke-1–2',
                'kelas' => 'XI C',
                'mapel' => 'Fisika',
                'guru' => 'Nurul Hidayah, M.Pd.',
                'status_kbm' => 'Tidak Terlaksana',
                'status_jurnal' => 'Belum Tersedia',
                'waktu_scan' => '-',
                'waktu_selesai' => '-',
                'materi' => 'Sesi KBM tidak terlaksana tanpa pengajuan izin.',
                'presensi' => ['H' => 0, 'I' => 0, 'S' => 0, 'A' => 0],
            ],
        ];

        $kelasOptions = collect($kbmList)->pluck('kelas')->unique()->sort()->values();
        $statusKbmOptions = ['Belum Dimulai', 'Kosong', 'Berlangsung', 'Selesai', 'Tidak Terlaksana', 'Izin Disetujui'];
    @endphp

    {{-- Header Halaman --}}
    <section class="page-header">
        <div>
            <h1 class="page-title">Monitoring KBM</h1>
            <p class="page-subtitle">Pantau pelaksanaan kegiatan belajar mengajar di seluruh kelas.</p>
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

    {{-- 4 Kartu Ringkasan --}}
    <section class="stats-grid-4" aria-label="Ringkasan jadwal KBM">
        @foreach ($statCards as $stat)
            <article class="stat-card-inline">
                <div class="stat-card-inline__meta">
                    <span class="stat-card-inline__label">{{ $stat['label'] }}</span>
                    <span class="stat-card-inline__value">{{ $stat['value'] }}</span>
                </div>
                <span class="stat-card__icon stat-card__icon--{{ $stat['tone'] }}" aria-hidden="true">
                    @switch($stat['icon'])
                        @case('calendar')
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M8 2v4"/>
                                <path d="M16 2v4"/>
                                <rect width="18" height="18" x="3" y="4" rx="2"/>
                                <path d="M3 10h18"/>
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
                        @default
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                    @endswitch
                </span>
            </article>
        @endforeach
    </section>

    {{-- Daftar Monitoring KBM --}}
    <section class="card" aria-labelledby="monitoring-list-heading">
        <div class="card-head">
            <h2 id="monitoring-list-heading" class="card-title">Daftar Monitoring KBM</h2>
            <div class="card-actions">
                <span class="count-label" id="kbm-count">Menampilkan {{ count($kbmList) }} jadwal</span>
                <button type="button" id="mk-export" class="btn btn--outline-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                        <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                        <path d="M8 13h2"/>
                        <path d="M14 13h2"/>
                        <path d="M8 17h2"/>
                        <path d="M14 17h2"/>
                    </svg>
                    <span>Unduh Excel</span>
                </button>
            </div>
        </div>

        <div class="filter-bar-5">
            <input id="mk-date" type="date" class="control" value="{{ $tanggalFilter ?? '2026-12-23' }}" aria-label="Pilih tanggal KBM">

            <select id="mk-kelas" class="control" aria-label="Filter kelas">
                <option value="">Semua Kelas</option>
                @foreach ($kelasOptions as $kelas)
                    <option value="{{ $kelas }}">{{ $kelas }}</option>
                @endforeach
            </select>

            <select id="mk-status" class="control" aria-label="Filter status KBM">
                <option value="">Semua Status KBM</option>
                @foreach ($statusKbmOptions as $statusOpt)
                    <option value="{{ $statusOpt }}">{{ $statusOpt }}</option>
                @endforeach
            </select>

            <div class="control-wrap">
                <svg class="control-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input id="mk-search" type="search" class="control control--search" placeholder="Cari nama guru atau mapel...">
            </div>

            <button type="button" id="mk-reset" class="btn btn--outline btn-reset">Reset Filter</button>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengajar</th>
                        <th>Status KBM</th>
                        <th>Status Jurnal</th>
                        <th class="th-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="mk-tbody">
                    @foreach ($kbmList as $item)
                        <tr
                            data-search="{{ strtolower($item['guru'] . ' ' . $item['mapel'] . ' ' . $item['kelas']) }}"
                            data-kelas="{{ $item['kelas'] }}"
                            data-status="{{ $item['status_kbm'] }}"
                            data-tanggal="{{ $item['tanggal'] ?? ($tanggalFilter ?? '2026-12-23') }}"
                        >
                            <td class="cell-time">{{ $item['waktu'] }}</td>
                            <td class="cell-strong">{{ $item['kelas'] }}</td>
                            <td>{{ $item['mapel'] }}</td>
                            <td>{{ $item['guru'] }}</td>
                            <td><x-status-badge :status="$item['status_kbm']" :dot="true" /></td>
                            <td><x-status-badge :status="$item['status_jurnal']" /></td>
                            <td class="td-right">
                                <button
                                    type="button"
                                    class="btn btn--outline btn--sm"
                                    data-kbm-detail
                                    data-waktu="{{ $item['waktu'] }}"
                                    data-jam-ke="{{ $item['jam_ke'] }}"
                                    data-kelas="{{ $item['kelas'] }}"
                                    data-mapel="{{ $item['mapel'] }}"
                                    data-guru="{{ $item['guru'] }}"
                                    data-status-kbm="{{ $item['status_kbm'] }}"
                                    data-status-jurnal="{{ $item['status_jurnal'] }}"
                                    data-scan="{{ $item['waktu_scan'] }}"
                                    data-selesai="{{ $item['waktu_selesai'] }}"
                                    data-materi="{{ $item['materi'] }}"
                                    data-hadir="{{ $item['presensi']['H'] }}"
                                    data-izin="{{ $item['presensi']['I'] }}"
                                    data-sakit="{{ $item['presensi']['S'] }}"
                                    data-alpha="{{ $item['presensi']['A'] }}"
                                >
                                    Lihat Detail
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    <tr id="mk-empty" class="empty-row" style="display: none;">
                        <td colspan="7">Tidak ada jadwal KBM yang cocok dengan filter saat ini.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- Modal Detail Sesi KBM --}}
    <div id="kbm-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="kbm-modal-title">
        <div class="modal modal-wide">
            <div class="modal__head">
                <h3 id="kbm-modal-title" class="modal__title">Detail Sesi KBM</h3>
                <button type="button" class="modal__close" id="kbm-modal-close" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal__body">
                <dl class="detail-list">
                    <dt>Kelas / Jam Ke</dt>
                    <dd id="kd-kelas">-</dd>
                    <dt>Waktu Jadwal</dt>
                    <dd id="kd-waktu">-</dd>
                    <dt>Mata Pelajaran</dt>
                    <dd id="kd-mapel">-</dd>
                    <dt>Guru Pengajar</dt>
                    <dd id="kd-guru">-</dd>
                    <dt>Status KBM</dt>
                    <dd id="kd-status-kbm">-</dd>
                    <dt>Status Jurnal</dt>
                    <dd id="kd-status-jurnal">-</dd>
                    <dt>Waktu Scan QR</dt>
                    <dd id="kd-scan">-</dd>
                    <dt>Waktu Selesai</dt>
                    <dd id="kd-selesai">-</dd>
                    <dt>Catatan / Materi</dt>
                    <dd id="kd-materi">-</dd>
                </dl>

                <div class="detail-divider"></div>
                <span class="detail-section-label">Rekap Presensi Siswa</span>
                <div class="attendance-grid">
                    <div class="attendance-box">
                        <div class="attendance-box__val" id="kd-h">0</div>
                        <div class="attendance-box__label">Hadir</div>
                    </div>
                    <div class="attendance-box">
                        <div class="attendance-box__val" id="kd-i">0</div>
                        <div class="attendance-box__label">Izin</div>
                    </div>
                    <div class="attendance-box">
                        <div class="attendance-box__val" id="kd-s">0</div>
                        <div class="attendance-box__label">Sakit</div>
                    </div>
                    <div class="attendance-box">
                        <div class="attendance-box__val" id="kd-a">0</div>
                        <div class="attendance-box__label">Alpha</div>
                    </div>
                </div>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" id="kbm-modal-ok">Tutup</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const dateInput = document.getElementById('mk-date');
            const kelasSelect = document.getElementById('mk-kelas');
            const statusSelect = document.getElementById('mk-status');
            const searchInput = document.getElementById('mk-search');
            const resetBtn = document.getElementById('mk-reset');
            const tbody = document.getElementById('mk-tbody');
            const emptyRow = document.getElementById('mk-empty');
            const countLabel = document.getElementById('kbm-count');
            const defaultDate = dateInput ? dateInput.value : '';

            function applyFilter() {
                if (!tbody) return;

                const q = (searchInput?.value || '').trim().toLowerCase();
                const kelas = kelasSelect?.value || '';
                const status = statusSelect?.value || '';
                const tanggal = dateInput?.value || '';

                const rows = tbody.querySelectorAll('tr[data-search]');
                let visible = 0;

                rows.forEach(function (row) {
                    const matchQ = !q || row.dataset.search.includes(q);
                    const matchKelas = !kelas || row.dataset.kelas === kelas;
                    const matchStatus = !status || row.dataset.status === status;
                    const matchTanggal = !tanggal || row.dataset.tanggal === tanggal;

                    const show = matchQ && matchKelas && matchStatus && matchTanggal;
                    row.style.display = show ? '' : 'none';

                    if (show) visible++;
                });

                if (emptyRow) {
                    emptyRow.style.display = visible === 0 ? '' : 'none';
                }

                if (countLabel) {
                    countLabel.textContent = 'Menampilkan ' + visible + ' jadwal';
                }
            }

            // Export Monitoring KBM sesuai data yang sedang terlihat
            const exportButton = document.getElementById('mk-export');

            if (exportButton) {
                exportButton.addEventListener('click', function () {
                    if (!tbody) return;

                    const rows = Array.from(
                        tbody.querySelectorAll('tr[data-search]')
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
                        'Guru Pengajar',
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

                    window.setTimeout(function () {
                        URL.revokeObjectURL(url);
                    }, 1000);
                });
            }

            [dateInput, kelasSelect, statusSelect, searchInput].forEach(function (el) {
                if (!el) return;
                el.addEventListener('input', applyFilter);
                el.addEventListener('change', applyFilter);
            });

            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    if (dateInput) dateInput.value = defaultDate;
                    if (kelasSelect) kelasSelect.value = '';
                    if (statusSelect) statusSelect.value = '';
                    if (searchInput) searchInput.value = '';
                    applyFilter();
                });
            }

            // Modal Detail Sesi KBM
            const modal = document.getElementById('kbm-modal');
            const closeBtn = document.getElementById('kbm-modal-close');
            const okBtn = document.getElementById('kbm-modal-ok');

            function badgeClass(status) {
                const map = {
                    'Selesai': 'badge--success',
                    'Jurnal Tercatat': 'badge--success',
                    'Disetujui': 'badge--success',
                    'Izin Disetujui': 'badge--emerald',
                    'Berlangsung': 'badge--info',
                    'Kosong': 'badge--warning',
                    'Menunggu Jurnal': 'badge--warning',
                    'Menunggu Persetujuan': 'badge--warning',
                    'Tidak Terlaksana': 'badge--error',
                    'Ditolak': 'badge--error',
                };
                return map[status] || 'badge--neutral';
            }

            function renderBadge(targetId, status, withDot) {
                const el = document.getElementById(targetId);
                if (!el) return;
                const span = document.createElement('span');
                span.className = 'status-badge ' + badgeClass(status);
                if (withDot) {
                    const dot = document.createElement('span');
                    dot.className = 'status-badge__dot';
                    span.appendChild(dot);
                }
                const text = document.createElement('span');
                text.textContent = status;
                span.appendChild(text);
                el.innerHTML = '';
                el.appendChild(span);
            }

            function closeModal() {
                if (modal) modal.classList.remove('is-open');
            }

            document.querySelectorAll('[data-kbm-detail]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('kd-kelas').textContent = btn.dataset.kelas + ' (' + btn.dataset.jamKe + ')';
                    document.getElementById('kd-waktu').textContent = btn.dataset.waktu + ' WIB';
                    document.getElementById('kd-mapel').textContent = btn.dataset.mapel;
                    document.getElementById('kd-guru').textContent = btn.dataset.guru;
                    renderBadge('kd-status-kbm', btn.dataset.statusKbm, true);
                    renderBadge('kd-status-jurnal', btn.dataset.statusJurnal, false);
                    document.getElementById('kd-scan').textContent = btn.dataset.scan;
                    document.getElementById('kd-selesai').textContent = btn.dataset.selesai;
                    document.getElementById('kd-materi').textContent = btn.dataset.materi;
                    document.getElementById('kd-h').textContent = btn.dataset.hadir;
                    document.getElementById('kd-i').textContent = btn.dataset.izin;
                    document.getElementById('kd-s').textContent = btn.dataset.sakit;
                    document.getElementById('kd-a').textContent = btn.dataset.alpha;
                    if (modal) modal.classList.add('is-open');
                });
            });

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (okBtn) okBtn.addEventListener('click', closeModal);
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
