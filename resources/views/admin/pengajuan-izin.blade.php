@extends('layouts.admin', ['activeMenu' => 'pengajuan-izin'])

@section('title', 'Pengajuan Izin')
@section('breadcrumb', 'Pengajuan Izin')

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

    .info-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 36px;
        padding: 0 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        background: var(--color-primary-100);
        border: 1px solid #C9E2D2;
        color: var(--color-primary-700);
    }

    .info-chip__dot {
        width: 7px;
        height: 7px;
        border-radius: 9999px;
        background: var(--color-success);
    }

    /* 3 Summary Stat Cards */
    .stats-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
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
    }

    .stat-card-inline__label {
        font-size: 13px;
        font-weight: 500;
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

    .stat-card__icon--amber { background: var(--color-warning-bg); color: var(--color-warning); }
    .stat-card__icon--success { background: var(--color-success-bg); color: var(--color-success); }
    .stat-card__icon--error { background: var(--color-error-bg); color: var(--color-error); }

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

    .card-subtitle {
        margin-top: 4px;
        font-size: 13px;
        color: var(--color-neutral-600);
        line-height: 1.45;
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
        grid-template-columns: minmax(200px, 1.45fr) minmax(135px, 0.85fr) minmax(135px, 0.85fr) minmax(150px, 0.95fr) auto;
        gap: 10px;
        align-items: center;
    }

    .control-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .control-icon {
        position: absolute;
        left: 11px;
        width: 15px;
        height: 15px;
        color: var(--color-neutral-400);
        pointer-events: none;
    }

    .control {
        width: 100%;
        height: 38px;
        padding: 0 11px;
        border-radius: var(--radius-control);
        border: 1px solid var(--color-neutral-200);
        background: var(--color-white);
        color: var(--color-neutral-950);
        font-size: 13px;
        outline: none;
        transition: border-color 150ms ease, box-shadow 150ms ease;
    }

    .control--search {
        padding-left: 34px;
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
        min-width: 860px;
    }

    .data-table--compact {
        min-width: 560px;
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

    .data-table thead th:first-child { border-top-left-radius: 8px; }
    .data-table thead th:last-child { border-top-right-radius: 8px; }

    .data-table tbody td {
        padding: 14px;
        border-bottom: 1px solid #EDF1EE;
        font-size: 13.5px;
        color: var(--color-neutral-800);
        vertical-align: middle;
    }

    .data-table tbody tr:last-child td { border-bottom: none; }
    .data-table tbody tr:hover td { background: #FAFBFB; }
    .data-table tbody tr.is-selected td { background: #F6FBF8; }

    .cell-strong { font-weight: 600; color: var(--color-neutral-950); }
    .cell-time { font-variant-numeric: tabular-nums; }
    .th-right, .td-right { text-align: right !important; white-space: nowrap; }

    .empty-row td {
        text-align: center;
        padding: 32px 14px !important;
        color: var(--color-neutral-600);
        font-size: 13px;
    }

    /* Detail Card */
    .detail-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--color-neutral-200);
        flex-wrap: wrap;
    }

    .detail-title-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .detail-timestamp {
        font-size: 12.5px;
        color: var(--color-neutral-600);
        white-space: nowrap;
        margin-top: 4px;
    }

    .detail-grid-2 {
        margin-top: 22px;
        display: grid;
        grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.3fr);
        gap: 20px;
        align-items: stretch;
    }

    .detail-block {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .detail-section {
        margin-top: 22px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .detail-section__title {
        font-family: var(--font-heading);
        font-size: 15px;
        font-weight: 700;
        color: var(--color-neutral-950);
    }

    .info-surface {
        flex: 1;
        background: #F6F8F7;
        border: 1px solid #E5ECE7;
        border-radius: 10px;
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .info-row-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .info-field__label {
        font-size: 12px;
        color: var(--color-neutral-600);
        margin-bottom: 3px;
    }

    .info-field__value {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--color-neutral-950);
        line-height: 1.45;
    }

    .info-field__value--regular {
        font-weight: 500;
        color: var(--color-neutral-800);
    }

    .attachment-box {
        background: var(--color-white);
        border: 1px solid var(--color-neutral-200);
        border-radius: 8px;
        padding: 10px 12px 10px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .attachment-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--color-neutral-950);
        word-break: break-word;
    }

    .table-bordered {
        border: 1px solid var(--color-neutral-200);
        border-radius: 10px;
        overflow: hidden;
        margin-top: 0;
    }

    .table-bordered .data-table thead th {
        border-top: none;
        border-radius: 0;
    }

    .task-helper {
        font-size: 12.5px;
        color: var(--color-neutral-600);
        line-height: 1.45;
    }

    /* Decision Footer */
    .decision-footer {
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid var(--color-neutral-200);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .decision-note {
        max-width: 560px;
        font-size: 12.5px;
        line-height: 1.5;
        color: var(--color-neutral-600);
    }

    .decision-note strong {
        color: var(--color-neutral-950);
        font-weight: 600;
    }

    .decision-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn--danger-outline {
        background: var(--color-white);
        border: 1px solid #E9B0B0;
        color: #C73A3A;
    }

    .btn--danger-outline:hover {
        background: var(--color-error-bg);
        border-color: #DC8E8E;
    }

    .btn--danger {
        background: var(--color-error);
        color: #FFFFFF;
    }

    .btn--danger:hover {
        background: #C13E3E;
    }

    .decision-recorded {
        font-size: 13px;
        font-weight: 600;
        color: var(--color-neutral-600);
    }

    .hidden {
        display: none !important;
    }

    /* Document preview box in modal */
    .doc-preview {
        background: #F6F8F7;
        border: 1px dashed #CBD5CE;
        border-radius: 10px;
        padding: 28px 20px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .doc-preview svg {
        width: 34px;
        height: 34px;
        color: var(--color-primary-700);
    }

    .doc-preview__name {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--color-neutral-950);
    }

    .doc-preview__hint {
        font-size: 12.5px;
        color: var(--color-neutral-600);
    }

    @media (max-width: 1200px) {
        .filter-bar-5 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .detail-grid-2 {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 900px) {
        .stats-grid-3,
        .info-row-2 {
            grid-template-columns: 1fr;
        }
    }
@endpush

@section('content')
    @php
        $izinList = $izinList ?? [
            [
                'id' => 1,
                'guru' => 'Budi Santoso, S.Pd.',
                'nip' => '19870412 201402 1 003',
                'mapel' => 'Informatika',
                'tgl_pengajuan' => '22 Desember 2026',
                'tgl_izin' => '23 Desember 2026',
                'tgl_izin_iso' => '2026-12-23',
                'jadwal_ringkas' => 'X A, Informatika, Jam 1–2',
                'jam_pelajaran' => 'Jam ke 1–2',
                'kelas' => 'X A',
                'waktu' => '07.00 – 08.30',
                'alasan_ringkas' => 'Keperluan keluarga',
                'alasan_detail' => 'Keperluan keluarga — menghadiri acara wisuda keluarga di luar kota.',
                'dokumen' => 'Surat_Keterangan_Keluarga_BudiSantoso.pdf',
                'tugas' => 'Siswa kelas X A mengerjakan LKS Bab 4 mengenai Topologi Jaringan secara berkelompok (4 siswa per kelompok) dan mengumpulkan lembar jawaban ke Guru Piket pada akhir jam ke-2.',
                'status' => 'Menunggu Persetujuan',
                'waktu_keputusan' => null,
            ],
            [
                'id' => 2,
                'guru' => 'Siti Aminah, S.Pd.',
                'nip' => '19840915 201001 2 018',
                'mapel' => 'Matematika',
                'tgl_pengajuan' => '21 Desember 2026',
                'tgl_izin' => '23 Desember 2026',
                'tgl_izin_iso' => '2026-12-23',
                'jadwal_ringkas' => 'X B, Matematika, Jam 3–4',
                'jam_pelajaran' => 'Jam ke 3–4',
                'kelas' => 'X B',
                'waktu' => '08.30 – 10.00',
                'alasan_ringkas' => 'Kondisi kesehatan',
                'alasan_detail' => 'Kondisi kesehatan — istirahat berdasarkan surat keterangan dokter selama 1 hari.',
                'dokumen' => 'Surat_Dokter_SitiAminah.pdf',
                'tugas' => 'Siswa mengerjakan latihan soal Sistem Persamaan Linear halaman 62–64 secara mandiri di buku tugas.',
                'status' => 'Disetujui',
                'waktu_keputusan' => 'Disetujui pada 22 Desember 2026',
            ],
            [
                'id' => 3,
                'guru' => 'Ahmad Fauzi, S.Si.',
                'nip' => '19900208 201903 1 007',
                'mapel' => 'IPA',
                'tgl_pengajuan' => '20 Desember 2026',
                'tgl_izin' => '22 Desember 2026',
                'tgl_izin_iso' => '2026-12-22',
                'jadwal_ringkas' => 'XI A, IPA, Jam 5–6',
                'jam_pelajaran' => 'Jam ke 5–6',
                'kelas' => 'XI A',
                'waktu' => '10.15 – 11.45',
                'alasan_ringkas' => 'Keperluan mendesak',
                'alasan_detail' => 'Keperluan mendesak pribadi tanpa lampiran dokumen pendukung yang memadai.',
                'dokumen' => '-',
                'tugas' => 'Tidak ada tugas pengganti yang dilampirkan.',
                'status' => 'Ditolak',
                'waktu_keputusan' => 'Ditolak pada 21 Desember 2026',
            ],
            [
                'id' => 4,
                'guru' => 'Nurul Hidayah, M.Ag.',
                'nip' => '19820719 200801 2 012',
                'mapel' => 'Fikih',
                'tgl_pengajuan' => '21 Desember 2026',
                'tgl_izin' => '23 Desember 2026',
                'tgl_izin_iso' => '2026-12-23',
                'jadwal_ringkas' => 'X Agama 1, Fikih, Jam 3–4',
                'jam_pelajaran' => 'Jam ke 3–4',
                'kelas' => 'X Agama 1',
                'waktu' => '08.30 – 10.00',
                'alasan_ringkas' => 'Tugas dinas MGMP',
                'alasan_detail' => 'Tugas dinas — mengikuti rapat koordinasi MGMP Fikih tingkat Kota Kediri.',
                'dokumen' => 'Surat_Tugas_MGMP_NurulHidayah.pdf',
                'tugas' => 'Merangkum bab Munakahat pada buku paket halaman 90–96 dan membuat 5 pertanyaan diskusi.',
                'status' => 'Disetujui',
                'waktu_keputusan' => 'Disetujui pada 22 Desember 2026',
            ],
            [
                'id' => 5,
                'guru' => 'Hendra Wijaya, M.Si.',
                'nip' => '19861103 201212 1 004',
                'mapel' => 'Kimia',
                'tgl_pengajuan' => '22 Desember 2026',
                'tgl_izin' => '24 Desember 2026',
                'tgl_izin_iso' => '2026-12-24',
                'jadwal_ringkas' => 'XII IPA 2, Kimia, Jam 1–2',
                'jam_pelajaran' => 'Jam ke 1–2',
                'kelas' => 'XII IPA 2',
                'waktu' => '07.00 – 08.30',
                'alasan_ringkas' => 'Pemeriksaan kesehatan rutin',
                'alasan_detail' => 'Pemeriksaan kesehatan rutin terjadwal di rumah sakit pada pagi hari.',
                'dokumen' => 'Jadwal_Kontrol_HendraWijaya.pdf',
                'tugas' => 'Mengerjakan paket latihan soal reaksi redoks pada modul halaman 41–44.',
                'status' => 'Menunggu Persetujuan',
                'waktu_keputusan' => null,
            ],
        ];

        $countMenunggu = collect($izinList)->where('status', 'Menunggu Persetujuan')->count();
        $countDisetujui = collect($izinList)->where('status', 'Disetujui')->count();
        $countDitolak = collect($izinList)->where('status', 'Ditolak')->count();
        $first = $izinList[0] ?? [
            'id' => null, 'guru' => '-', 'nip' => '-', 'mapel' => '-',
            'tgl_pengajuan' => '-', 'tgl_izin' => '-', 'tgl_izin_iso' => '',
            'jadwal_ringkas' => '-', 'jam_pelajaran' => '-', 'kelas' => '-',
            'waktu' => '-', 'alasan_ringkas' => '-', 'alasan_detail' => '-',
            'dokumen' => '-', 'tugas' => '-', 'status' => 'Menunggu Persetujuan',
            'waktu_keputusan' => null,
        ];
    @endphp

    {{-- Header Halaman --}}
    <section class="page-header">
        <div>
            <h1 class="page-title">Pengajuan Izin</h1>
            <p class="page-subtitle">Kelola dan tinjau pengajuan izin guru untuk kegiatan mengajar.</p>
        </div>

        <span class="info-chip">
            <span class="info-chip__dot" aria-hidden="true"></span>
            <span>{{ $periodeAktif ?? 'Semester Ganjil 2026/2027' }}</span>
        </span>
    </section>

    {{-- 3 Kartu Statistik --}}
    <section class="stats-grid-3" aria-label="Ringkasan pengajuan izin">
        <article class="stat-card-inline">
            <div class="stat-card-inline__meta">
                <span class="stat-card-inline__label">Menunggu Persetujuan</span>
                <span class="stat-card-inline__value" id="stat-menunggu">{{ $countMenunggu }}</span>
            </div>
            <span class="stat-card__icon stat-card__icon--amber" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </span>
        </article>

        <article class="stat-card-inline">
            <div class="stat-card-inline__meta">
                <span class="stat-card-inline__label">Disetujui</span>
                <span class="stat-card-inline__value" id="stat-disetujui">{{ $countDisetujui }}</span>
            </div>
            <span class="stat-card__icon stat-card__icon--success" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </span>
        </article>

        <article class="stat-card-inline">
            <div class="stat-card-inline__meta">
                <span class="stat-card-inline__label">Ditolak</span>
                <span class="stat-card-inline__value" id="stat-ditolak">{{ $countDitolak }}</span>
            </div>
            <span class="stat-card__icon stat-card__icon--error" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
            </span>
        </article>
    </section>

    {{-- Daftar Pengajuan Izin --}}
    <section class="card" aria-labelledby="daftar-izin-heading">
        <div class="card-head">
            <h2 id="daftar-izin-heading" class="card-title">Daftar Pengajuan Izin</h2>
            <div class="card-actions">
                <span class="count-label" id="pi-count">Menampilkan {{ count($izinList) }} pengajuan</span>
                <button type="button" id="pi-export" class="btn btn--outline-primary">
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
            <div class="control-wrap">
                <svg class="control-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input id="pi-search" type="search" class="control control--search" placeholder="Cari nama guru atau alasan izin">
            </div>

            <input id="pi-start" type="date" class="control" value="2026-12-20" aria-label="Tanggal izin mulai">
            <input id="pi-end" type="date" class="control" value="2026-12-26" aria-label="Tanggal izin akhir">

            <select id="pi-status" class="control" aria-label="Filter status pengajuan">
                <option value="">Semua Status</option>
                <option value="Menunggu Persetujuan">Menunggu Persetujuan</option>
                <option value="Disetujui">Disetujui</option>
                <option value="Ditolak">Ditolak</option>
            </select>

            <button type="button" id="pi-reset" class="btn btn--outline">Reset Filter</button>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 52px;">No.</th>
                        <th>Nama Guru</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Tanggal Izin</th>
                        <th>Jadwal Terdampak</th>
                        <th>Alasan Izin</th>
                        <th>Status</th>
                        <th class="th-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="pi-tbody">
                    @foreach ($izinList as $idx => $item)
                        <tr
                            class="{{ $idx === 0 ? 'is-selected' : '' }}"
                            data-id="{{ $item['id'] }}"
                            data-search="{{ strtolower($item['guru'] . ' ' . $item['alasan_ringkas'] . ' ' . $item['alasan_detail'] . ' ' . $item['jadwal_ringkas']) }}"
                            data-date="{{ $item['tgl_izin_iso'] }}"
                            data-status="{{ $item['status'] }}"
                        >
                            <td>{{ $idx + 1 }}</td>
                            <td class="cell-strong">{{ $item['guru'] }}</td>
                            <td class="cell-time">{{ $item['tgl_pengajuan'] }}</td>
                            <td class="cell-time">{{ $item['tgl_izin'] }}</td>
                            <td>{{ $item['jadwal_ringkas'] }}</td>
                            <td>{{ $item['alasan_ringkas'] }}</td>
                            <td data-row-status><x-status-badge :status="$item['status']" /></td>
                            <td class="td-right">
                                <button
                                    type="button"
                                    class="btn btn--sm {{ $idx === 0 ? 'btn--primary' : 'btn--outline' }}"
                                    data-select-izin="{{ $item['id'] }}"
                                >
                                    Lihat Detail
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    <tr id="pi-empty" class="empty-row" style="display: none;">
                        <td colspan="8">Tidak ada pengajuan izin yang sesuai dengan filter saat ini.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- Detail Pengajuan Izin --}}
    <section id="detail-izin-card" class="card" aria-labelledby="detail-izin-heading">
        <div class="detail-header">
            <div>
                <div class="detail-title-row">
                    <h2 id="detail-izin-heading" class="card-title">Detail Pengajuan Izin</h2>
                    <span id="di-status-badge"><x-status-badge :status="$first['status']" /></span>
                </div>
                <p class="card-subtitle">Pengajuan izin wajib dilakukan minimal H-1 sebelum tanggal izin. Persetujuan hanya dilakukan oleh Admin Sekolah.</p>
            </div>
            <span id="di-diajukan" class="detail-timestamp">Diajukan {{ $first['tgl_pengajuan'] }}</span>
        </div>

        <div class="detail-grid-2">
            {{-- A. Informasi Guru --}}
            <div class="detail-block">
                <h3 class="detail-section__title">A. Informasi Guru</h3>
                <div class="info-surface">
                    <div>
                        <div class="info-field__label">Nama Guru</div>
                        <div class="info-field__value" id="di-guru">{{ $first['guru'] }}</div>
                    </div>
                    <div>
                        <div class="info-field__label">NIP / Nomor Identitas Guru</div>
                        <div class="info-field__value" id="di-nip">{{ $first['nip'] }}</div>
                    </div>
                    <div>
                        <div class="info-field__label">Mata Pelajaran</div>
                        <div class="info-field__value" id="di-mapel">{{ $first['mapel'] }}</div>
                    </div>
                </div>
            </div>

            {{-- B. Informasi Pengajuan --}}
            <div class="detail-block">
                <h3 class="detail-section__title">B. Informasi Pengajuan</h3>
                <div class="info-surface">
                    <div class="info-row-2">
                        <div>
                            <div class="info-field__label">Tanggal Pengajuan</div>
                            <div class="info-field__value" id="di-tgl-pengajuan">{{ $first['tgl_pengajuan'] }}</div>
                        </div>
                        <div>
                            <div class="info-field__label">Tanggal Izin</div>
                            <div class="info-field__value" id="di-tgl-izin">{{ $first['tgl_izin'] }}</div>
                        </div>
                    </div>

                    <div>
                        <div class="info-field__label">Alasan Izin</div>
                        <div class="info-field__value info-field__value--regular" id="di-alasan">{{ $first['alasan_detail'] }}</div>
                    </div>

                    <div>
                        <div class="info-field__label" style="margin-bottom: 6px;">Lampiran Dokumen Pendukung</div>
                        <div class="attachment-box">
                            <span class="attachment-name" id="di-dokumen">{{ $first['dokumen'] }}</span>
                            <button type="button" class="btn btn--outline btn--sm" id="btn-lihat-dokumen">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                                    <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                                    <path d="M10 9H8"/>
                                    <path d="M16 13H8"/>
                                    <path d="M16 17H8"/>
                                </svg>
                                <span>Lihat Dokumen</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- C. Jadwal Mengajar Terdampak --}}
        <div class="detail-section">
            <h3 class="detail-section__title">C. Jadwal Mengajar Terdampak</h3>
            <div class="table-scroll table-bordered">
                <table class="data-table data-table--compact">
                    <thead>
                        <tr>
                            <th>Jam Pelajaran</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Waktu</th>
                            <th>Guru</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td id="di-jam">{{ $first['jam_pelajaran'] }}</td>
                            <td class="cell-strong" id="di-kelas">{{ $first['kelas'] }}</td>
                            <td id="di-jadwal-mapel">{{ $first['mapel'] }}</td>
                            <td class="cell-time" id="di-waktu">{{ $first['waktu'] }}</td>
                            <td id="di-jadwal-guru">{{ $first['guru'] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- D. Informasi Tugas Pengganti --}}
        <div class="detail-section">
            <h3 class="detail-section__title">D. Informasi Tugas Pengganti</h3>
            <div class="info-surface">
                <p class="info-field__value info-field__value--regular" id="di-tugas">{{ $first['tugas'] }}</p>
                <p class="task-helper">Informasi tugas pengganti ini juga dapat dilihat oleh Guru Piket untuk pendampingan kelas.</p>
            </div>
        </div>

        {{-- Footer Keputusan Admin --}}
        <div class="decision-footer">
            <p class="decision-note">
                Jika disetujui, jadwal terdampak otomatis berstatus <strong>Izin Disetujui</strong> pada Monitoring KBM dan guru tidak perlu scan QR atau mengisi jurnal.
            </p>

            <div class="decision-actions" id="di-actions">
                <button type="button" class="btn btn--danger-outline" data-decision="Ditolak">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                    <span>Tolak</span>
                </button>
                <button type="button" class="btn btn--primary" data-decision="Disetujui">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                    <span>Setujui</span>
                </button>
            </div>

            <span class="decision-recorded hidden" id="di-recorded-label"></span>
        </div>
    </section>

    {{-- Modal Konfirmasi Keputusan --}}
    <div id="decision-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="dm-title">
        <div class="modal">
            <div class="modal__head">
                <h3 id="dm-title" class="modal__title">Konfirmasi Keputusan</h3>
                <button type="button" class="modal__close" id="dm-close" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal__body">
                <p id="dm-desc" style="font-size: 13.5px; line-height: 1.55; color: var(--color-neutral-800);"></p>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" id="dm-cancel">Batal</button>
                <button type="button" class="btn btn--primary" id="dm-confirm">Konfirmasi</button>
            </div>
        </div>
    </div>

    {{-- Modal Pratinjau Dokumen --}}
    <div id="doc-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="doc-title">
        <div class="modal">
            <div class="modal__head">
                <h3 id="doc-title" class="modal__title">Dokumen Pendukung</h3>
                <button type="button" class="modal__close" id="doc-close" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal__body">
                <div class="doc-preview">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                        <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                        <path d="M10 9H8"/>
                        <path d="M16 13H8"/>
                        <path d="M16 17H8"/>
                    </svg>
                    <p class="doc-preview__name" id="doc-preview-name">-</p>
                    <p class="doc-preview__hint">Pratinjau file akan tampil otomatis setelah penyimpanan dokumen terhubung ke backend.</p>
                </div>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" id="doc-ok">Tutup</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const izinList = @json($izinList);
            const showToast = function (message) {
                if (typeof window.showToast === 'function') {
                    window.showToast(message);
                } else {
                    window.alert(message);
                }
            };
            let selectedId = izinList.length ? izinList[0].id : null;
            let pendingDecision = null;

            const searchInput = document.getElementById('pi-search');
            const startInput = document.getElementById('pi-start');
            const endInput = document.getElementById('pi-end');
            const statusSelect = document.getElementById('pi-status');
            const resetBtn = document.getElementById('pi-reset');
            const tbody = document.getElementById('pi-tbody');
            const emptyRow = document.getElementById('pi-empty');
            const countLabel = document.getElementById('pi-count');
            const defaultStart = startInput ? startInput.value : '';
            const defaultEnd = endInput ? endInput.value : '';

            function badgeClass(status) {
                if (status === 'Disetujui') return 'badge--success';
                if (status === 'Ditolak') return 'badge--error';
                return 'badge--warning';
            }

            function createBadge(status) {
                const span = document.createElement('span');
                span.className = 'status-badge ' + badgeClass(status);
                span.textContent = status;
                return span;
            }

            function updateStats() {
                const menunggu = izinList.filter(i => i.status === 'Menunggu Persetujuan').length;
                const disetujui = izinList.filter(i => i.status === 'Disetujui').length;
                const ditolak = izinList.filter(i => i.status === 'Ditolak').length;
                const elMenunggu = document.getElementById('stat-menunggu');
                const elDisetujui = document.getElementById('stat-disetujui');
                const elDitolak = document.getElementById('stat-ditolak');
                if (elMenunggu) elMenunggu.textContent = menunggu;
                if (elDisetujui) elDisetujui.textContent = disetujui;
                if (elDitolak) elDitolak.textContent = ditolak;
            }

            function applyFilter() {
                if (!tbody) return;
                const q = (searchInput?.value || '').trim().toLowerCase();
                const start = startInput?.value || '';
                const end = endInput?.value || '';
                const status = statusSelect?.value || '';
                const invalidRange = !!(start && end && start > end);
                const rows = tbody.querySelectorAll('tr[data-id]');
                let visible = 0;

                rows.forEach(function (row) {
                    const matchQ = !q || row.dataset.search.includes(q);
                    const matchStart = !start || row.dataset.date >= start;
                    const matchEnd = !end || row.dataset.date <= end;
                    const matchStatus = !status || row.dataset.status === status;
                    const show = !invalidRange && matchQ && matchStart && matchEnd && matchStatus;
                    row.style.display = show ? '' : 'none';
                    if (show) visible++;
                });

                if (emptyRow) emptyRow.style.display = visible === 0 ? '' : 'none';
                if (countLabel) countLabel.textContent = 'Menampilkan ' + visible + ' pengajuan';
            }

            // Export data pengajuan sesuai filter yang sedang digunakan.
            function getFilteredIzin() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const start = startInput?.value || '';
                const end = endInput?.value || '';
                const status = statusSelect?.value || '';

                if (start && end && start > end) return [];
                return izinList.filter(function (item) {
                    const searchable = [item.guru, item.alasan_ringkas, item.alasan_detail, item.jadwal_ringkas]
                        .join(' ').toLowerCase();
                    const date = item.tgl_izin_iso || '';
                    return (!q || searchable.includes(q))
                        && (!start || date >= start)
                        && (!end || date <= end)
                        && (!status || item.status === status);
                });
            }

            function csvCell(value) {
                let text = String(value ?? '').replace(/"/g, '""');
                // Mencegah isi CSV dibaca sebagai formula oleh aplikasi spreadsheet.
                if (/^[=+@\-\t\r]/.test(text)) text = "'" + text;
                return '"' + text + '"';
            }

            const exportBtn = document.getElementById('pi-export');
            if (exportBtn) {
                exportBtn.addEventListener('click', function () {
                    const data = getFilteredIzin();
                    if (!data.length) {
                        showToast('Tidak ada pengajuan izin yang dapat diekspor.');
                        return;
                    }

                    const headers = [
                        'No.', 'Nama Guru', 'NIP', 'Tanggal Pengajuan', 'Tanggal Izin',
                        'Jadwal Terdampak', 'Jam Pelajaran', 'Kelas', 'Mata Pelajaran',
                        'Waktu', 'Alasan Izin', 'Detail Alasan', 'Dokumen Pendukung',
                        'Tugas Pengganti', 'Status', 'Waktu Keputusan'
                    ];
                    const rows = data.map(function (item, index) {
                        return [
                            index + 1, item.guru, item.nip, item.tgl_pengajuan, item.tgl_izin,
                            item.jadwal_ringkas, item.jam_pelajaran, item.kelas, item.mapel,
                            item.waktu, item.alasan_ringkas, item.alasan_detail, item.dokumen,
                            item.tugas, item.status, item.waktu_keputusan || '-'
                        ];
                    });

                    const csv = [headers, ...rows]
                        .map(row => row.map(csvCell).join(';'))
                        .join('\r\n');
                    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = 'Pengajuan_Izin_Guru.csv';
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    window.setTimeout(function () { URL.revokeObjectURL(url); }, 10000);
                    showToast(data.length + ' pengajuan izin berhasil diekspor.');
                });
            }

            [searchInput, startInput, endInput, statusSelect].forEach(function (el) {
                if (!el) return;
                el.addEventListener('input', applyFilter);
                el.addEventListener('change', applyFilter);
            });

            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    if (searchInput) searchInput.value = '';
                    if (startInput) startInput.value = defaultStart;
                    if (endInput) endInput.value = defaultEnd;
                    if (statusSelect) statusSelect.value = '';
                    applyFilter();
                });
            }

            function selectIzin(id, shouldScroll) {
                const item = izinList.find(i => Number(i.id) === Number(id));
                if (!item) return;
                selectedId = item.id;

                document.querySelectorAll('#pi-tbody tr[data-id]').forEach(function (row) {
                    const active = Number(row.dataset.id) === id;
                    row.classList.toggle('is-selected', active);
                    const btn = row.querySelector('[data-select-izin]');
                    if (btn) {
                        btn.classList.toggle('btn--primary', active);
                        btn.classList.toggle('btn--outline', !active);
                    }
                });

                const statusWrap = document.getElementById('di-status-badge');
                statusWrap.innerHTML = '';
                statusWrap.appendChild(createBadge(item.status));

                document.getElementById('di-diajukan').textContent = 'Diajukan ' + item.tgl_pengajuan;
                document.getElementById('di-guru').textContent = item.guru;
                document.getElementById('di-nip').textContent = item.nip;
                document.getElementById('di-mapel').textContent = item.mapel;
                document.getElementById('di-tgl-pengajuan').textContent = item.tgl_pengajuan;
                document.getElementById('di-tgl-izin').textContent = item.tgl_izin;
                document.getElementById('di-alasan').textContent = item.alasan_detail;
                document.getElementById('di-dokumen').textContent = item.dokumen === '-' ? 'Tidak ada lampiran dokumen' : item.dokumen;

                const docBtn = document.getElementById('btn-lihat-dokumen');
                if (docBtn) docBtn.classList.toggle('hidden', item.dokumen === '-');

                document.getElementById('di-jam').textContent = item.jam_pelajaran;
                document.getElementById('di-kelas').textContent = item.kelas;
                document.getElementById('di-jadwal-mapel').textContent = item.mapel;
                document.getElementById('di-waktu').textContent = item.waktu;
                document.getElementById('di-jadwal-guru').textContent = item.guru;
                document.getElementById('di-tugas').textContent = item.tugas;

                const actionsWrap = document.getElementById('di-actions');
                const recordedLabel = document.getElementById('di-recorded-label');
                if (item.status === 'Menunggu Persetujuan') {
                    actionsWrap?.classList.remove('hidden');
                    recordedLabel?.classList.add('hidden');
                } else {
                    actionsWrap?.classList.add('hidden');
                    recordedLabel?.classList.remove('hidden');
                    if (recordedLabel) recordedLabel.textContent = item.waktu_keputusan || ('Keputusan tercatat: ' + item.status);
                }

                if (shouldScroll) {
                    document.getElementById('detail-izin-card')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }

            document.querySelectorAll('[data-select-izin]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    selectIzin(Number(btn.dataset.selectIzin), true);
                });
            });

            // Modal Keputusan (Setujui / Tolak)
            const dModal = document.getElementById('decision-modal');
            const dmTitle = document.getElementById('dm-title');
            const dmDesc = document.getElementById('dm-desc');
            const dmConfirm = document.getElementById('dm-confirm');

            function closeDecisionModal() {
                if (dModal) dModal.classList.remove('is-open');
                pendingDecision = null;
            }

            document.querySelectorAll('[data-decision]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const item = izinList.find(i => i.id === selectedId);
                    if (!item) return;
                    pendingDecision = btn.dataset.decision;

                    if (pendingDecision === 'Disetujui') {
                        dmTitle.textContent = 'Setujui Pengajuan Izin?';
                        dmDesc.textContent = 'Anda akan menyetujui pengajuan izin ' + item.guru + ' untuk jadwal ' + item.kelas + ' (' + item.jam_pelajaran + '). Status KBM akan otomatis berubah menjadi Izin Disetujui.';
                        dmConfirm.className = 'btn btn--primary';
                        dmConfirm.textContent = 'Ya, Setujui';
                    } else {
                        dmTitle.textContent = 'Tolak Pengajuan Izin?';
                        dmDesc.textContent = 'Anda akan menolak pengajuan izin ' + item.guru + ' untuk jadwal ' + item.kelas + ' (' + item.jam_pelajaran + '). Guru tetap dijadwalkan melaksanakan KBM.';
                        dmConfirm.className = 'btn btn--danger';
                        dmConfirm.textContent = 'Ya, Tolak';
                    }

                    dModal.classList.add('is-open');
                });
            });

            if (dmConfirm) {
                dmConfirm.addEventListener('click', function () {
                    const item = izinList.find(i => i.id === selectedId);
                    if (!item || !pendingDecision) return;
                    const decision = pendingDecision;

                    item.status = decision;
                    const decisionDate = new Date().toLocaleString('id-ID', {
                        day: '2-digit', month: 'long', year: 'numeric',
                        hour: '2-digit', minute: '2-digit'
                    });
                    item.waktu_keputusan = decision + ' pada ' + decisionDate;

                    const row = document.querySelector('#pi-tbody tr[data-id="' + item.id + '"]');
                    if (row) {
                        row.dataset.status = decision;
                        const statusCell = row.querySelector('[data-row-status]');
                        if (statusCell) {
                            statusCell.innerHTML = '';
                            statusCell.appendChild(createBadge(decision));
                        }
                    }

                    updateStats();
                    selectIzin(item.id, false);
                    applyFilter();
                    closeDecisionModal();
                    showToast('Simulasi: pengajuan izin ' + item.guru + ' berhasil ' + decision.toLowerCase() + '.');
                });
            }

            document.getElementById('dm-close')?.addEventListener('click', closeDecisionModal);
            document.getElementById('dm-cancel')?.addEventListener('click', closeDecisionModal);
            dModal?.addEventListener('click', function (e) {
                if (e.target === dModal) closeDecisionModal();
            });

            // Modal Dokumen Pendukung
            const docModal = document.getElementById('doc-modal');
            function closeDocModal() {
                if (docModal) docModal.classList.remove('is-open');
            }

            document.getElementById('btn-lihat-dokumen')?.addEventListener('click', function () {
                const item = izinList.find(i => i.id === selectedId);
                if (!item || item.dokumen === '-') return;
                document.getElementById('doc-preview-name').textContent = item.dokumen;
                if (docModal) docModal.classList.add('is-open');
            });

            document.getElementById('doc-close')?.addEventListener('click', closeDocModal);
            document.getElementById('doc-ok')?.addEventListener('click', closeDocModal);
            docModal?.addEventListener('click', function (e) {
                if (e.target === docModal) closeDocModal();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeDecisionModal();
                    closeDocModal();
                }
            });
        })();
    </script>
@endpush
