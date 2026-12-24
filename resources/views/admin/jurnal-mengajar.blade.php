@extends('layouts.admin', ['activeMenu' => 'jurnal-mengajar'])

@section('title', 'Jurnal Mengajar')
@section('breadcrumb', 'Jurnal Mengajar')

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

    /* 3 Summary Cards */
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

    .stat-card__icon--green { background: var(--color-primary-100); color: var(--color-primary-700); }
    .stat-card__icon--success { background: var(--color-success-bg); color: var(--color-success); }
    .stat-card__icon--amber { background: var(--color-warning-bg); color: var(--color-warning); }

    /* Card Header */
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

    /* Filter Toolbar (6 controls) */
    .filter-bar-6 {
        margin-top: 18px;
        display: grid;
        grid-template-columns: minmax(175px, 1.35fr) minmax(135px, 0.9fr) minmax(140px, 0.95fr) minmax(130px, 0.85fr) minmax(135px, 0.9fr) auto;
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

    /* Table */
    .table-scroll {
        width: 100%;
        overflow-x: auto;
        margin-top: 18px;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 820px;
    }

    .data-table--compact {
        min-width: 480px;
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
    .cell-muted { color: var(--color-neutral-400); }
    .cell-time { white-space: nowrap; font-variant-numeric: tabular-nums; }
    .th-right, .td-right { text-align: right !important; white-space: nowrap; }

    .empty-row td {
        text-align: center;
        padding: 28px 14px !important;
        color: var(--color-neutral-600);
        font-size: 13px;
    }

    /* Pagination Footer */
    .table-footer {
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #EDF1EE;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        font-size: 12.5px;
        color: var(--color-neutral-600);
    }

    .page-size {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .page-size__box {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 28px;
        min-width: 34px;
        padding: 0 8px;
        border: 1px solid var(--color-neutral-200);
        border-radius: 6px;
        color: var(--color-neutral-950);
        font-weight: 600;
        background: var(--color-white);
    }

    .pagination {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .page-btn {
        height: 30px;
        min-width: 30px;
        padding: 0 10px;
        border-radius: 7px;
        border: 1px solid var(--color-neutral-200);
        background: var(--color-white);
        color: var(--color-neutral-800);
        font-size: 12.5px;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 140ms ease, border-color 140ms ease;
    }

    .page-btn:hover {
        background: var(--color-neutral-100);
    }

    .page-btn--active {
        background: var(--color-primary-700);
        border-color: var(--color-primary-700);
        color: #FFFFFF;
        font-weight: 600;
    }

    .page-btn--active:hover {
        background: #135A3A;
    }

    /* Detail Jurnal Card */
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

    .detail-section {
        margin-top: 24px;
    }

    .detail-section__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .detail-section__title {
        font-family: var(--font-heading);
        font-size: 15px;
        font-weight: 700;
        color: var(--color-neutral-950);
    }

    /* A. Informasi Pembelajaran */
    .info-box {
        background: #F6F8F7;
        border: 1px solid #E5ECE7;
        border-radius: 10px;
        padding: 18px 20px;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px 20px;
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
    }

    /* B. Konten Pembelajaran */
    .content-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .content-grid-3 {
        margin-top: 14px;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .content-box {
        background: var(--color-white);
        border: 1px solid var(--color-neutral-200);
        border-radius: 10px;
        padding: 16px 18px;
    }

    .content-box--full {
        margin-top: 14px;
    }

    .content-box__label {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--color-neutral-600);
        margin-bottom: 8px;
    }

    .content-box__text {
        font-size: 13.5px;
        line-height: 1.55;
        color: var(--color-neutral-950);
    }

    .content-box__list {
        padding-left: 18px;
        display: flex;
        flex-direction: column;
        gap: 5px;
        font-size: 13.5px;
        line-height: 1.5;
        color: var(--color-neutral-950);
    }

    .tag-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .tag-pill {
        display: inline-flex;
        align-items: center;
        padding: 4px 11px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.3;
    }

    .tag-pill--green { background: var(--color-primary-100); color: var(--color-primary-700); }
    .tag-pill--blue { background: var(--color-info-bg); color: var(--color-info); }
    .tag-pill--emerald { background: var(--color-emerald-bg); color: var(--color-emerald); }

    /* C. Kehadiran Siswa */
    .att-chips {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .att-chip {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .att-chip--neutral { background: var(--color-neutral-100); color: var(--color-neutral-800); }
    .att-chip--hadir { background: var(--color-success-bg); color: var(--color-success); }
    .att-chip--sakit { background: var(--color-info-bg); color: var(--color-info); }
    .att-chip--izin { background: var(--color-warning-bg); color: var(--color-warning); }
    .att-chip--alpa { background: var(--color-error-bg); color: var(--color-error); }

    .att-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 11px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
    }

    .att-badge--Hadir { background: var(--color-success-bg); color: var(--color-success); }
    .att-badge--Sakit { background: var(--color-info-bg); color: var(--color-info); }
    .att-badge--Izin { background: var(--color-warning-bg); color: var(--color-warning); }
    .att-badge--Alpa { background: var(--color-error-bg); color: var(--color-error); }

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

    /* D. Refleksi Guru */
    .reflection-box {
        background: #F6F8F7;
        border: 1px solid #E5ECE7;
        border-radius: 10px;
        padding: 16px 18px;
        font-size: 13.5px;
        line-height: 1.6;
        color: var(--color-neutral-800);
    }

    /* Waiting state inside detail card */
    .waiting-state {
        margin-top: 22px;
        padding: 32px 24px;
        border-radius: 10px;
        background: var(--color-warning-bg);
        border: 1px dashed var(--color-warning-border);
        text-align: center;
        color: var(--color-warning);
    }

    .waiting-state__title {
        font-family: var(--font-heading);
        font-size: 15px;
        font-weight: 700;
    }

    .waiting-state__desc {
        margin-top: 4px;
        font-size: 13px;
        color: var(--color-neutral-800);
    }

    /* Catatan Evaluasi Admin */
    .eval-form {
        margin-top: 14px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .eval-textarea {
        width: 100%;
        min-height: 104px;
        padding: 12px 14px;
        border-radius: 8px;
        border: 1px solid var(--color-neutral-200);
        background: var(--color-white);
        color: var(--color-neutral-950);
        font-size: 13.5px;
        line-height: 1.5;
        resize: vertical;
        outline: none;
        transition: border-color 150ms ease, box-shadow 150ms ease;
    }

    .eval-textarea::placeholder {
        color: var(--color-neutral-400);
    }

    .eval-textarea:focus {
        border-color: var(--color-primary-600);
        box-shadow: 0 0 0 3px rgba(33, 132, 86, 0.12);
    }

    .eval-actions {
        display: flex;
        justify-content: flex-end;
    }

    .eval-list {
        margin-top: 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .eval-item {
        background: #F6F8F7;
        border: 1px solid #E5ECE7;
        border-radius: 10px;
        padding: 14px 16px;
    }

    .eval-item__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 6px;
    }

    .eval-item__author {
        font-size: 13px;
        font-weight: 700;
        color: var(--color-neutral-950);
    }

    .eval-item__time {
        font-size: 12px;
        color: var(--color-neutral-600);
    }

    .eval-item__body {
        font-size: 13.5px;
        line-height: 1.5;
        color: var(--color-neutral-800);
    }

    .hidden {
        display: none !important;
    }

    @media (max-width: 1260px) {
        .filter-bar-6 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .info-box {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 960px) {
        .stats-grid-3,
        .content-grid-2,
        .content-grid-3 {
            grid-template-columns: 1fr;
        }
    }
@endpush

@section('content')
    @php
        $statCards = $statCards ?? [
            ['label' => 'Total Jurnal', 'value' => 18, 'icon' => 'file', 'tone' => 'green'],
            ['label' => 'Jurnal Tercatat', 'value' => 14, 'icon' => 'check', 'tone' => 'success'],
            ['label' => 'Menunggu Jurnal', 'value' => 4, 'icon' => 'clock', 'tone' => 'amber'],
        ];

        $journals = $journals ?? [
            [
                'id' => 1,
                'tanggal_short' => '23 Des 2026',
                'hari_tanggal' => 'Rabu, 23 Desember 2026',
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'periode_label' => 'Ganjil 2026/2027',
                'guru' => 'Budi Santoso, S.Pd.',
                'kelas' => 'X A',
                'jam_pelajaran' => 'Jam ke 1–2 (07.00–08.30)',
                'mapel' => 'Informatika',
                'materi_ringkas' => 'Pengenalan Jaringan Komputer',
                'waktu_pengisian' => '08.35',
                'timestamp_label' => 'Tercatat pada 23 Des 2026, 08.35 WIB',
                'status' => 'Jurnal Tercatat',
                'cp' => [
                    'Memahami arsitektur dasar jaringan komputer dan protokol komunikasi data.',
                    'Menganalisis kebutuhan perangkat keras dan topologi jaringan lokal.',
                ],
                'tp' => [
                    'Siswa mampu membedakan jenis jaringan LAN, MAN, dan WAN.',
                    'Siswa mampu merancang skema pengalamatan IP sederhana.',
                ],
                'materi_pokok' => 'Pengenalan Jaringan Komputer, Topologi Bus/Star, dan Konsep IP Address.',
                'asesmen' => 'Observasi diskusi kelompok dan kuis singkat 5 soal pilihan ganda.',
                'kegiatan' => 'Pendahuluan apersepsi jaringan internet madrasah, penyampaian materi inti, praktik simulasi topologi star secara berkelompok, dan penutup kesimpulan bersama.',
                'model' => ['Problem Based Learning', 'Diskusi Kelompok'],
                'dpl' => ['Bernalar Kritis', 'Kolaborasi'],
                'panca_cinta' => ['Cinta Ilmu', 'Cinta Sesama'],
                'presensi_rekap' => ['total' => 34, 'hadir' => 31, 'sakit' => 1, 'izin' => 1, 'alpa' => 1],
                'presensi_list' => [
                    ['nama' => 'Ahmad Zaki Pratama', 'status' => 'Hadir'],
                    ['nama' => 'Aisyah Putri Rahmawati', 'status' => 'Sakit'],
                    ['nama' => 'Bagas Kurniawan', 'status' => 'Izin'],
                    ['nama' => 'Dimas Aditya', 'status' => 'Alpa'],
                ],
                'refleksi' => 'Sebagian besar siswa kelas X A antusias saat simulasi topologi jaringan. Perlu penguatan kembali mengenai pembagian subnet pada pertemuan berikutnya.',
                'evaluasi' => [
                    ['author' => 'Drs. H. M. Ridwan (Admin Sekolah)', 'time' => '23 Des 2026, 09.10 WIB', 'isi' => 'Penyampaian materi dan keterlibatan siswa sudah baik. Lanjutkan pendampingan pada sesi praktik jaringan berikutnya.'],
                ],
            ],
            [
                'id' => 2,
                'tanggal_short' => '23 Des 2026',
                'hari_tanggal' => 'Rabu, 23 Desember 2026',
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'periode_label' => 'Ganjil 2026/2027',
                'guru' => 'Siti Aminah, S.Pd.',
                'kelas' => 'X B',
                'jam_pelajaran' => 'Jam ke 1–2 (07.00–08.30)',
                'mapel' => 'Matematika',
                'materi_ringkas' => 'Persamaan Linear',
                'waktu_pengisian' => '-',
                'timestamp_label' => 'Menunggu pengisian guru',
                'status' => 'Menunggu Jurnal',
                'cp' => [], 'tp' => [], 'materi_pokok' => '', 'asesmen' => '', 'kegiatan' => '',
                'model' => [], 'dpl' => [], 'panca_cinta' => [],
                'presensi_rekap' => ['total' => 0, 'hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0],
                'presensi_list' => [],
                'refleksi' => '',
                'evaluasi' => [],
            ],
            [
                'id' => 3,
                'tanggal_short' => '23 Des 2026',
                'hari_tanggal' => 'Rabu, 23 Desember 2026',
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'periode_label' => 'Ganjil 2026/2027',
                'guru' => 'Hendra Wijaya, M.Si.',
                'kelas' => 'XII IPA 2',
                'jam_pelajaran' => 'Jam ke 1–2 (07.00–08.30)',
                'mapel' => 'Kimia',
                'materi_ringkas' => 'Reaksi Redoks dan Elektrokimia',
                'waktu_pengisian' => '08.40',
                'timestamp_label' => 'Tercatat pada 23 Des 2026, 08.40 WIB',
                'status' => 'Jurnal Tercatat',
                'cp' => [
                    'Menganalisis konsep reaksi reduksi dan oksidasi dalam kehidupan sehari-hari.',
                    'Menerapkan penyetaraan persamaan reaksi redoks secara sistematis.',
                ],
                'tp' => [
                    'Siswa mampu menentukan bilangan oksidasi unsur dalam senyawa.',
                    'Siswa mampu menyetarakan reaksi redoks menggunakan metode setengah reaksi.',
                ],
                'materi_pokok' => 'Reaksi Redoks, Bilangan Oksidasi, dan Pengantar Sel Volta.',
                'asesmen' => 'Penilaian lembar kerja praktikum dan kuis penyetaraan reaksi.',
                'kegiatan' => 'Review materi bilangan oksidasi, demonstrasi reaksi redoks sederhana di kelas, latihan terstruktur berkelompok, dan pembahasan hasil kerja siswa.',
                'model' => ['Discovery Learning', 'Praktikum'],
                'dpl' => ['Bernalar Kritis', 'Kemandirian'],
                'panca_cinta' => ['Cinta Ilmu', 'Cinta Lingkungan'],
                'presensi_rekap' => ['total' => 32, 'hadir' => 30, 'sakit' => 1, 'izin' => 1, 'alpa' => 0],
                'presensi_list' => [
                    ['nama' => 'Fajar Maulana', 'status' => 'Hadir'],
                    ['nama' => 'Nadia Safira', 'status' => 'Hadir'],
                    ['nama' => 'Rizky Pratama', 'status' => 'Sakit'],
                    ['nama' => 'Salma Aulia', 'status' => 'Izin'],
                ],
                'refleksi' => 'Siswa sudah cukup mahir menentukan biloks. Perlu latihan tambahan untuk penyetaraan reaksi dalam suasana basa.',
                'evaluasi' => [],
            ],
            [
                'id' => 4,
                'tanggal_short' => '23 Des 2026',
                'hari_tanggal' => 'Rabu, 23 Desember 2026',
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'periode_label' => 'Ganjil 2026/2027',
                'guru' => 'Rina Wulandari, M.Pd.',
                'kelas' => 'XI A',
                'jam_pelajaran' => 'Jam ke 3–4 (08.30–10.00)',
                'mapel' => 'Bahasa Indonesia',
                'materi_ringkas' => 'Teks Eksplanasi Ilmiah',
                'waktu_pengisian' => '-',
                'timestamp_label' => 'Menunggu pengisian guru',
                'status' => 'Menunggu Jurnal',
                'cp' => [], 'tp' => [], 'materi_pokok' => '', 'asesmen' => '', 'kegiatan' => '',
                'model' => [], 'dpl' => [], 'panca_cinta' => [],
                'presensi_rekap' => ['total' => 0, 'hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0],
                'presensi_list' => [],
                'refleksi' => '',
                'evaluasi' => [],
            ],
        ];

        $kelasOptions = collect($journals)->pluck('kelas')->unique()->sort()->values();
        $first = $journals[0] ?? [
            'id' => null,
            'status' => 'Menunggu Jurnal',
            'timestamp_label' => 'Belum ada jurnal',
            'semester' => '-',
            'tahun_ajaran' => '-',
            'hari_tanggal' => '-',
            'guru' => '-',
            'kelas' => '-',
            'jam_pelajaran' => '-',
            'mapel' => '-',
            'cp' => [],
            'tp' => [],
            'materi_pokok' => '',
            'asesmen' => '',
            'kegiatan' => '',
            'model' => [],
            'dpl' => [],
            'panca_cinta' => [],
            'presensi_rekap' => ['total' => 0, 'hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0],
            'presensi_list' => [],
            'refleksi' => '',
            'evaluasi' => [],
        ];
        $adminDisplayName = (auth()->user()?->nama_pengguna ?: 'Drs. H. M. Ridwan') . ' (Admin Sekolah)';
    @endphp

    {{-- Header Halaman --}}
    <section class="page-header">
        <div>
            <h1 class="page-title">Jurnal Mengajar</h1>
            <p class="page-subtitle">Lihat dan pantau jurnal kegiatan pembelajaran yang telah diisi oleh guru.</p>
        </div>

        <span class="info-chip">
            <span class="info-chip__dot" aria-hidden="true"></span>
            <span>{{ $periodeAktif ?? 'Semester Ganjil 2026/2027' }}</span>
        </span>
    </section>

    {{-- 3 Kartu Statistik --}}
    <section class="stats-grid-3" aria-label="Ringkasan jurnal mengajar">
        @foreach ($statCards as $stat)
            <article class="stat-card-inline">
                <div class="stat-card-inline__meta">
                    <span class="stat-card-inline__label">{{ $stat['label'] }}</span>
                    <span class="stat-card-inline__value">{{ $stat['value'] }}</span>
                </div>
                <span class="stat-card__icon stat-card__icon--{{ $stat['tone'] }}" aria-hidden="true">
                    @switch($stat['icon'])
                        @case('file')
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                                <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                                <path d="M10 9H8"/>
                                <path d="M16 13H8"/>
                                <path d="M16 17H8"/>
                            </svg>
                            @break
                        @case('check')
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                            @break
                        @default
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                    @endswitch
                </span>
            </article>
        @endforeach
    </section>

    {{-- Daftar Jurnal Mengajar --}}
    <section class="card" aria-labelledby="daftar-jurnal-heading">
        <div class="card-head">
            <h2 id="daftar-jurnal-heading" class="card-title">Daftar Jurnal Mengajar</h2>
            <div class="card-actions">
                <span class="count-label" id="jm-count">Menampilkan {{ count($journals) }} jurnal</span>
                <button type="button" id="jm-export" class="btn btn--outline-primary">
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

        <div class="filter-bar-6">
            <div class="control-wrap">
                <svg class="control-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input id="jm-search" type="search" class="control control--search" placeholder="Cari nama guru, kelas, mapel...">
            </div>

            <input id="jm-date" type="date" class="control" value="2026-12-23" aria-label="Pilih tanggal jurnal">

            <select id="jm-periode" class="control" aria-label="Pilih periode akademik">
                <option value="Ganjil 2026/2027">Ganjil 2026/2027</option>
                <option value="Genap 2025/2026">Genap 2025/2026</option>
            </select>

            <select id="jm-kelas" class="control" aria-label="Filter kelas">
                <option value="">Semua Kelas</option>
                @foreach ($kelasOptions as $kelas)
                    <option value="{{ $kelas }}">{{ $kelas }}</option>
                @endforeach
            </select>

            <select id="jm-status" class="control" aria-label="Filter status jurnal">
                <option value="">Semua Status</option>
                <option value="Jurnal Tercatat">Jurnal Tercatat</option>
                <option value="Menunggu Jurnal">Menunggu Jurnal</option>
            </select>

            <button type="button" id="jm-reset" class="btn btn--outline">Reset</button>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Guru</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Materi Pokok</th>
                        <th>Waktu Pengisian</th>
                        <th>Status</th>
                        <th class="th-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="jm-tbody">
                    @foreach ($journals as $idx => $j)
                        <tr
                            class="{{ $idx === 0 ? 'is-selected' : '' }}"
                            data-id="{{ $j['id'] }}"
                            data-search="{{ strtolower($j['guru'] . ' ' . $j['kelas'] . ' ' . $j['mapel'] . ' ' . $j['materi_ringkas']) }}"
                            data-periode="{{ $j['periode_label'] }}"
                            data-kelas="{{ $j['kelas'] }}"
                            data-status="{{ $j['status'] }}"
                            data-tanggal="2026-12-23"
                        >
                            <td class="cell-time">{{ $j['tanggal_short'] }}</td>
                            <td class="cell-strong">{{ $j['guru'] }}</td>
                            <td>{{ $j['kelas'] }}</td>
                            <td>{{ $j['mapel'] }}</td>
                            <td class="{{ $j['status'] === 'Menunggu Jurnal' ? 'cell-muted' : '' }}">{{ $j['materi_ringkas'] }}</td>
                            <td class="cell-time">{{ $j['waktu_pengisian'] }}</td>
                            <td><x-status-badge :status="$j['status']" /></td>
                            <td class="td-right">
                                <button
                                    type="button"
                                    class="btn btn--sm {{ $idx === 0 ? 'btn--primary' : 'btn--outline' }}"
                                    data-select-journal="{{ $j['id'] }}"
                                >
                                    Lihat Detail
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    <tr id="jm-empty" class="empty-row" style="display: none;">
                        <td colspan="8">Tidak ada jurnal mengajar yang sesuai dengan filter saat ini.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div class="page-size">
                <span>Tampilkan</span>
                <span class="page-size__box">10</span>
                <span id="jm-page-info">dari {{ count($journals) }} jurnal</span>
            </div>
            <div class="pagination" id="jm-pagination" aria-label="Navigasi halaman">
                <button type="button" class="page-btn" data-page-prev disabled aria-label="Halaman sebelumnya">Sebelumnya</button>
                <span id="jm-page-buttons" class="pagination" aria-live="polite"></span>
                <button type="button" class="page-btn" data-page-next aria-label="Halaman berikutnya">Berikutnya</button>
            </div>
        </div>
    </section>

    {{-- Detail Jurnal Mengajar --}}
    <section id="detail-jurnal-card" class="card" aria-labelledby="detail-jurnal-heading">
        <div class="detail-header">
            <div>
                <div class="detail-title-row">
                    <h2 id="detail-jurnal-heading" class="card-title">Detail Jurnal Mengajar</h2>
                    <span id="dj-status-badge"><x-status-badge :status="$first['status']" /></span>
                </div>
                <p class="card-subtitle">Konten jurnal bersifat final setelah dikirim oleh guru dan tidak memerlukan persetujuan admin.</p>
            </div>
            <span id="dj-timestamp" class="detail-timestamp">{{ $first['timestamp_label'] }}</span>
        </div>

        {{-- A. Informasi Pembelajaran --}}
        <div class="detail-section">
            <div class="detail-section__head">
                <h3 class="detail-section__title">A. Informasi Pembelajaran</h3>
            </div>
            <div class="info-box">
                <div>
                    <div class="info-field__label">Semester</div>
                    <div class="info-field__value" id="dj-semester">{{ $first['semester'] }}</div>
                </div>
                <div>
                    <div class="info-field__label">Tahun Ajaran</div>
                    <div class="info-field__value" id="dj-ta">{{ $first['tahun_ajaran'] }}</div>
                </div>
                <div>
                    <div class="info-field__label">Hari dan Tanggal</div>
                    <div class="info-field__value" id="dj-tanggal">{{ $first['hari_tanggal'] }}</div>
                </div>
                <div>
                    <div class="info-field__label">Guru Pengajar</div>
                    <div class="info-field__value" id="dj-guru">{{ $first['guru'] }}</div>
                </div>
                <div>
                    <div class="info-field__label">Kelas</div>
                    <div class="info-field__value" id="dj-kelas">{{ $first['kelas'] }}</div>
                </div>
                <div>
                    <div class="info-field__label">Jam Pelajaran</div>
                    <div class="info-field__value" id="dj-jam">{{ $first['jam_pelajaran'] }}</div>
                </div>
                <div>
                    <div class="info-field__label">Mata Pelajaran</div>
                    <div class="info-field__value" id="dj-mapel">{{ $first['mapel'] }}</div>
                </div>
            </div>
        </div>

        {{-- State Menunggu Jurnal --}}
        <div id="dj-waiting-box" class="waiting-state hidden">
            <p class="waiting-state__title">Jurnal Belum Diisi oleh Guru</p>
            <p class="waiting-state__desc">Sesi pembelajaran ini masih berstatus Menunggu Jurnal. Konten pembelajaran, kehadiran, dan refleksi akan tampil setelah guru mengirimkan jurnal.</p>
        </div>

        {{-- Konten Lengkap Saat Jurnal Tercatat --}}
        <div id="dj-recorded-content">
            {{-- B. Konten Pembelajaran --}}
            <div class="detail-section">
                <div class="detail-section__head">
                    <h3 class="detail-section__title">B. Konten Pembelajaran</h3>
                </div>

                <div class="content-grid-2">
                    <div class="content-box">
                        <div class="content-box__label">Capaian Pembelajaran (CP)</div>
                        <ul class="content-box__list" id="dj-cp">
                            @foreach ($first['cp'] as $cp)
                                <li>{{ $cp }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="content-box">
                        <div class="content-box__label">Tujuan Pembelajaran (TP)</div>
                        <ul class="content-box__list" id="dj-tp">
                            @foreach ($first['tp'] as $tp)
                                <li>{{ $tp }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="content-box">
                        <div class="content-box__label">Materi Pokok</div>
                        <p class="content-box__text" id="dj-materi">{{ $first['materi_pokok'] }}</p>
                    </div>
                    <div class="content-box">
                        <div class="content-box__label">Asesmen</div>
                        <p class="content-box__text" id="dj-asesmen">{{ $first['asesmen'] }}</p>
                    </div>
                </div>

                <div class="content-box content-box--full">
                    <div class="content-box__label">Kegiatan Pembelajaran</div>
                    <p class="content-box__text" id="dj-kegiatan">{{ $first['kegiatan'] }}</p>
                </div>

                <div class="content-grid-3">
                    <div class="content-box">
                        <div class="content-box__label">Model Pembelajaran</div>
                        <div class="tag-list" id="dj-model">
                            @foreach ($first['model'] as $tag)
                                <span class="tag-pill tag-pill--green">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="content-box">
                        <div class="content-box__label">Dimensi Profil Lulusan (DPL)</div>
                        <div class="tag-list" id="dj-dpl">
                            @foreach ($first['dpl'] as $tag)
                                <span class="tag-pill tag-pill--blue">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="content-box">
                        <div class="content-box__label">Panca Cinta</div>
                        <div class="tag-list" id="dj-panca">
                            @foreach ($first['panca_cinta'] as $tag)
                                <span class="tag-pill tag-pill--emerald">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- C. Kehadiran Siswa --}}
            <div class="detail-section">
                <div class="detail-section__head">
                    <h3 class="detail-section__title">C. Kehadiran Siswa</h3>
                    <div class="att-chips">
                        <span class="att-chip att-chip--neutral" id="dj-rekap-total">Total: {{ $first['presensi_rekap']['total'] }}</span>
                        <span class="att-chip att-chip--hadir" id="dj-rekap-hadir">Hadir: {{ $first['presensi_rekap']['hadir'] }}</span>
                        <span class="att-chip att-chip--sakit" id="dj-rekap-sakit">Sakit: {{ $first['presensi_rekap']['sakit'] }}</span>
                        <span class="att-chip att-chip--izin" id="dj-rekap-izin">Izin: {{ $first['presensi_rekap']['izin'] }}</span>
                        <span class="att-chip att-chip--alpa" id="dj-rekap-alpa">Alpa: {{ $first['presensi_rekap']['alpa'] }}</span>
                    </div>
                </div>

                <div class="table-scroll table-bordered">
                    <table class="data-table data-table--compact">
                        <thead>
                            <tr>
                                <th style="width: 64px;">No.</th>
                                <th>Nama Siswa</th>
                                <th style="width: 190px;">Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody id="dj-presensi-tbody">
                            @foreach ($first['presensi_list'] as $i => $s)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td class="cell-strong">{{ $s['nama'] }}</td>
                                    <td><span class="att-badge att-badge--{{ $s['status'] }}">{{ $s['status'] }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- D. Refleksi Guru --}}
            <div class="detail-section">
                <div class="detail-section__head">
                    <h3 class="detail-section__title">D. Refleksi Guru</h3>
                </div>
                <div class="reflection-box" id="dj-refleksi">{{ $first['refleksi'] }}</div>
            </div>
        </div>
    </section>

    {{-- Catatan Evaluasi Admin --}}
    <section id="evaluasi-card" class="card" aria-labelledby="evaluasi-heading">
        <h2 id="evaluasi-heading" class="card-title">Catatan Evaluasi Admin</h2>
        <p class="card-subtitle">Catatan evaluasi bersifat opsional, tersimpan terpisah dari jurnal asli guru, dan dapat dilihat oleh guru yang bersangkutan.</p>

        <form id="eval-form" class="eval-form">
            <textarea id="eval-input" class="eval-textarea" placeholder="Tuliskan catatan evaluasi untuk guru..."></textarea>
            <div class="eval-actions">
                <button type="submit" class="btn btn--primary">Simpan Catatan</button>
            </div>
        </form>

        <div class="eval-list" id="eval-list">
            @foreach ($first['evaluasi'] as $note)
                <article class="eval-item">
                    <div class="eval-item__head">
                        <span class="eval-item__author">{{ $note['author'] }}</span>
                        <span class="eval-item__time">{{ $note['time'] }}</span>
                    </div>
                    <p class="eval-item__body">{{ $note['isi'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const journals = @json($journals);
            const adminName = @json($adminDisplayName);
            let selectedId = journals.length ? journals[0].id : null;

            const searchInput = document.getElementById('jm-search');
            const dateInput = document.getElementById('jm-date');
            const periodeSelect = document.getElementById('jm-periode');
            const kelasSelect = document.getElementById('jm-kelas');
            const statusSelect = document.getElementById('jm-status');
            const resetBtn = document.getElementById('jm-reset');
            const tbody = document.getElementById('jm-tbody');
            const emptyRow = document.getElementById('jm-empty');
            const countLabel = document.getElementById('jm-count');
            const defaultDate = dateInput ? dateInput.value : '';

            const pageSize = 10;
            let currentPage = 1;
            let filteredRows = [];

            const pageInfo = document.getElementById('jm-page-info');
            const pageButtons = document.getElementById('jm-page-buttons');
            const prevButton = document.querySelector('[data-page-prev]');
            const nextButton = document.querySelector('[data-page-next]');

            function renderPagination() {
                const totalPages = Math.max(1, Math.ceil(filteredRows.length / pageSize));
                if (currentPage > totalPages) currentPage = totalPages;

                const startIndex = (currentPage - 1) * pageSize;
                const endIndex = Math.min(startIndex + pageSize, filteredRows.length);

                tbody.querySelectorAll('tr[data-id]').forEach(function (row) {
                    row.style.display = 'none';
                });

                filteredRows.slice(startIndex, endIndex).forEach(function (row) {
                    row.style.display = '';
                });

                if (pageInfo) {
                    pageInfo.textContent = filteredRows.length
                        ? 'Menampilkan ' + (startIndex + 1) + '–' + endIndex + ' dari ' + filteredRows.length + ' jurnal'
                        : '0 jurnal';
                }

                if (prevButton) prevButton.disabled = currentPage <= 1 || filteredRows.length === 0;
                if (nextButton) nextButton.disabled = currentPage >= totalPages || filteredRows.length === 0;

                if (pageButtons) {
                    pageButtons.innerHTML = '';
                    for (let page = 1; page <= totalPages; page++) {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'page-btn' + (page === currentPage ? ' page-btn--active' : '');
                        button.textContent = String(page);
                        button.setAttribute('aria-label', 'Halaman ' + page);
                        if (page === currentPage) button.setAttribute('aria-current', 'page');
                        button.addEventListener('click', function () {
                            currentPage = page;
                            renderPagination();
                        });
                        pageButtons.appendChild(button);
                    }
                }
            }

            function applyFilter(resetPage) {
                if (!tbody) return;

                const q = (searchInput?.value || '').trim().toLowerCase();
                const tanggal = dateInput?.value || '';
                const periode = periodeSelect?.value || '';
                const kelas = kelasSelect?.value || '';
                const status = statusSelect?.value || '';
                const rows = Array.from(tbody.querySelectorAll('tr[data-id]'));

                filteredRows = rows.filter(function (row) {
                    const matchQ = !q || (row.dataset.search || '').includes(q);
                    const matchTanggal = !tanggal || row.dataset.tanggal === tanggal;
                    const matchPeriode = !periode || row.dataset.periode === periode;
                    const matchKelas = !kelas || row.dataset.kelas === kelas;
                    const matchStatus = !status || row.dataset.status === status;
                    return matchQ && matchTanggal && matchPeriode && matchKelas && matchStatus;
                });

                if (resetPage !== false) currentPage = 1;
                if (emptyRow) emptyRow.style.display = filteredRows.length === 0 ? '' : 'none';
                if (countLabel) countLabel.textContent = 'Menampilkan ' + filteredRows.length + ' jurnal';
                renderPagination();
            }

            if (prevButton) {
                prevButton.addEventListener('click', function () {
                    if (currentPage > 1) {
                        currentPage--;
                        renderPagination();
                    }
                });
            }

            if (nextButton) {
                nextButton.addEventListener('click', function () {
                    const totalPages = Math.max(1, Math.ceil(filteredRows.length / pageSize));
                    if (currentPage < totalPages) {
                        currentPage++;
                        renderPagination();
                    }
                });
            }

            // Export seluruh jurnal yang sesuai dengan filter aktif (bukan hanya halaman saat ini).
            const exportButton = document.getElementById('jm-export');

            if (exportButton) {
                exportButton.addEventListener('click', function () {
                    const rows = filteredRows;

                    if (!rows.length) {
                        alert('Tidak ada jurnal mengajar yang sesuai untuk diekspor.');
                        return;
                    }

                    const headers = [
                        'Tanggal',
                        'Guru',
                        'Kelas',
                        'Mata Pelajaran',
                        'Materi Pokok',
                        'Waktu Pengisian',
                        'Status'
                    ];

                    const data = rows.map(function (row) {
                        return Array.from(row.querySelectorAll('td'))
                            .slice(0, 7)
                            .map(function (cell) {
                                return cell.innerText.trim().replace(/\s+/g, ' ');
                            });
                    });

                    function escapeCsv(value) {
                        return '"' + String(value ?? '').replace(/"/g, '""') + '"';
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
                    link.download = 'Jurnal_Mengajar.csv';
                    link.style.display = 'none';
                    document.body.appendChild(link);
                    link.click();
                    link.remove();

                    window.setTimeout(function () {
                        URL.revokeObjectURL(url);
                    }, 1000);
                });
            }

            [searchInput, dateInput, periodeSelect, kelasSelect, statusSelect].forEach(function (el) {
                if (!el) return;
                el.addEventListener('input', applyFilter);
                el.addEventListener('change', applyFilter);
            });

            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    if (searchInput) searchInput.value = '';
                    if (dateInput) dateInput.value = defaultDate;
                    if (periodeSelect) periodeSelect.value = 'Ganjil 2026/2027';
                    if (kelasSelect) kelasSelect.value = '';
                    if (statusSelect) statusSelect.value = '';
                    applyFilter();
                });
            }

            applyFilter();

            function renderList(elId, items) {
                const ul = document.getElementById(elId);
                if (!ul) return;
                ul.innerHTML = '';
                items.forEach(function (text) {
                    const li = document.createElement('li');
                    li.textContent = text;
                    ul.appendChild(li);
                });
            }

            function renderTags(elId, items, toneClass) {
                const wrap = document.getElementById(elId);
                if (!wrap) return;
                wrap.innerHTML = '';
                items.forEach(function (text) {
                    const span = document.createElement('span');
                    span.className = 'tag-pill ' + toneClass;
                    span.textContent = text;
                    wrap.appendChild(span);
                });
            }

            function renderEvaluasi(list) {
                const wrap = document.getElementById('eval-list');
                if (!wrap) return;
                wrap.innerHTML = '';
                if (!list || !list.length) {
                    const empty = document.createElement('p');
                    empty.className = 'card-subtitle';
                    empty.textContent = 'Belum ada catatan evaluasi admin untuk jurnal ini.';
                    wrap.appendChild(empty);
                    return;
                }
                list.forEach(function (note) {
                    const article = document.createElement('article');
                    article.className = 'eval-item';

                    const head = document.createElement('div');
                    head.className = 'eval-item__head';

                    const author = document.createElement('span');
                    author.className = 'eval-item__author';
                    author.textContent = note.author;

                    const time = document.createElement('span');
                    time.className = 'eval-item__time';
                    time.textContent = note.time;

                    head.append(author, time);

                    const body = document.createElement('p');
                    body.className = 'eval-item__body';
                    body.textContent = note.isi;

                    article.append(head, body);
                    wrap.appendChild(article);
                });
            }

            function selectJournal(id, shouldScroll) {
                const j = journals.find(item => item.id === id);
                if (!j) return;
                selectedId = id;

                // Update table row highlight & button state
                document.querySelectorAll('#jm-tbody tr[data-id]').forEach(function (row) {
                    const isActive = Number(row.dataset.id) === id;
                    row.classList.toggle('is-selected', isActive);
                    const btn = row.querySelector('[data-select-journal]');
                    if (btn) {
                        btn.classList.toggle('btn--primary', isActive);
                        btn.classList.toggle('btn--outline', !isActive);
                    }
                });

                // Header & Status
                const statusBadge = document.getElementById('dj-status-badge');
                const badgeClass = j.status === 'Jurnal Tercatat' ? 'badge--success' : 'badge--warning';
                statusBadge.innerHTML = '';
                const sp = document.createElement('span');
                sp.className = 'status-badge ' + badgeClass;
                sp.textContent = j.status;
                statusBadge.appendChild(sp);

                document.getElementById('dj-timestamp').textContent = j.timestamp_label;
                document.getElementById('dj-semester').textContent = j.semester;
                document.getElementById('dj-ta').textContent = j.tahun_ajaran;
                document.getElementById('dj-tanggal').textContent = j.hari_tanggal;
                document.getElementById('dj-guru').textContent = j.guru;
                document.getElementById('dj-kelas').textContent = j.kelas;
                document.getElementById('dj-jam').textContent = j.jam_pelajaran;
                document.getElementById('dj-mapel').textContent = j.mapel;

                const waitingBox = document.getElementById('dj-waiting-box');
                const recordedContent = document.getElementById('dj-recorded-content');

                if (j.status === 'Menunggu Jurnal') {
                    waitingBox.classList.remove('hidden');
                    recordedContent.classList.add('hidden');
                } else {
                    waitingBox.classList.add('hidden');
                    recordedContent.classList.remove('hidden');

                    renderList('dj-cp', j.cp);
                    renderList('dj-tp', j.tp);
                    document.getElementById('dj-materi').textContent = j.materi_pokok;
                    document.getElementById('dj-asesmen').textContent = j.asesmen;
                    document.getElementById('dj-kegiatan').textContent = j.kegiatan;
                    renderTags('dj-model', j.model, 'tag-pill--green');
                    renderTags('dj-dpl', j.dpl, 'tag-pill--blue');
                    renderTags('dj-panca', j.panca_cinta, 'tag-pill--emerald');

                    document.getElementById('dj-rekap-total').textContent = 'Total: ' + j.presensi_rekap.total;
                    document.getElementById('dj-rekap-hadir').textContent = 'Hadir: ' + j.presensi_rekap.hadir;
                    document.getElementById('dj-rekap-sakit').textContent = 'Sakit: ' + j.presensi_rekap.sakit;
                    document.getElementById('dj-rekap-izin').textContent = 'Izin: ' + j.presensi_rekap.izin;
                    document.getElementById('dj-rekap-alpa').textContent = 'Alpa: ' + j.presensi_rekap.alpa;

                    const pBody = document.getElementById('dj-presensi-tbody');
                    pBody.innerHTML = '';
                    j.presensi_list.forEach(function (s, idx) {
                        const tr = document.createElement('tr');
                        const tdNo = document.createElement('td');
                        tdNo.textContent = idx + 1;
                        const tdNama = document.createElement('td');
                        tdNama.className = 'cell-strong';
                        tdNama.textContent = s.nama;
                        const tdSt = document.createElement('td');
                        const b = document.createElement('span');
                        b.className = 'att-badge att-badge--' + s.status;
                        b.textContent = s.status;
                        tdSt.appendChild(b);
                        tr.append(tdNo, tdNama, tdSt);
                        pBody.appendChild(tr);
                    });

                    document.getElementById('dj-refleksi').textContent = j.refleksi;
                }

                renderEvaluasi(j.evaluasi);

                if (shouldScroll) {
                    document.getElementById('detail-jurnal-card')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }

            document.querySelectorAll('[data-select-journal]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const id = Number(btn.dataset.selectJournal);
                    const row = btn.closest('tr[data-id]');
                    if (row && !filteredRows.includes(row)) {
                        // If the selected row is hidden by filters, do not silently change the detail.
                        window.showToast('Jurnal ini tidak termasuk dalam hasil filter aktif.');
                        return;
                    }
                    const index = filteredRows.indexOf(row);
                    if (index >= 0) {
                        currentPage = Math.floor(index / pageSize) + 1;
                        renderPagination();
                    }
                    selectJournal(id, true);
                });
            });

            // Simulasi simpan Catatan Evaluasi Admin
            const evalForm = document.getElementById('eval-form');
            const evalInput = document.getElementById('eval-input');
            if (evalForm && evalInput) {
                evalForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const text = evalInput.value.trim();
                    if (!text) {
                        window.showToast('Tuliskan catatan evaluasi terlebih dahulu.');
                        evalInput.focus();
                        return;
                    }
                    const j = journals.find(item => item.id === selectedId);
                    if (!j) return;

                    const now = new Date();
                    const hh = String(now.getHours()).padStart(2, '0');
                    const mm = String(now.getMinutes()).padStart(2, '0');
                    j.evaluasi.unshift({
                        author: adminName,
                        time: '23 Des 2026, ' + hh + '.' + mm + ' WIB',
                        isi: text,
                    });
                    renderEvaluasi(j.evaluasi);
                    evalInput.value = '';
                    window.showToast('Simulasi: catatan evaluasi berhasil disimpan.');
                });
            }
        })();
    </script>
@endpush
