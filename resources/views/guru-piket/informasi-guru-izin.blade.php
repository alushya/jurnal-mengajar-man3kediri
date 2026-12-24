@extends('layouts.guru-piket', ['activeMenu' => 'informasi-guru-izin'])

@section('title', 'Informasi Guru Izin')
@section('breadcrumb', 'Informasi Guru Izin')

@push('styles')
    .izin-page {
        --text: var(--color-neutral-950);
        --muted: var(--color-neutral-600);
        --border: var(--color-neutral-200);
        --primary: var(--color-primary-700);
        --success: var(--color-success);
        --info: var(--color-info);
        --warning: var(--color-warning);
    }
    .izin-page { display:flex; flex-direction:column; gap:19px; }

    .page-header {
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:15px;
        flex-wrap:wrap;
    }

    .page-title {
        font-family:var(--font-heading);
        font-size:26px;
        font-weight:700;
    }

    .page-subtitle {
        margin-top:5px;
        color:var(--muted);
        font-size:13px;
    }

    .semester-tag {
        display:flex;
        align-items:center;
        gap:8px;
        min-height:35px;
        padding:0 12px;
        border:1px solid var(--border);
        border-radius:8px;
        background:#F1F8F3;
        color:var(--primary);
        font-size:13px;
        font-weight:600;
        white-space:nowrap;
    }

    .semester-dot {
        width:8px;
        height:8px;
        border-radius:50%;
        background:var(--success);
    }

    .stats-grid {
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:15px;
    }

    .stat-card {
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        min-height:105px;
        padding:16px;
    }

    .stat-label { color:var(--muted); font-size:13px; }
    .stat-number {
        margin-top:8px;
        font-family:var(--font-heading);
        font-size:27px;
        font-weight:700;
    }
    .stat-description { margin-top:5px; color:var(--muted); font-size:12px; }

    .stat-icon {
        display:flex;
        align-items:center;
        justify-content:center;
        width:39px;
        height:39px;
        border-radius:10px;
    }

    .stat-icon svg { width:20px; height:20px; }
    .stat-icon.green { background:#EDF6F0; color:var(--success); }
    .stat-icon.blue { background:#EDF4FA; color:var(--info); }
    .stat-icon.gold { background:#FCF6E8; color:var(--warning); }

    .history-card { min-height:600px; overflow:hidden; }

    .history-heading {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:12px;
        padding:17px 20px;
        border-bottom:1px solid var(--border);
    }

    .history-heading h2 {
        font-family:var(--font-heading);
        font-size:18px;
        font-weight:700;
    }

    .history-heading p {
        margin-top:4px;
        color:var(--muted);
        font-size:12px;
    }

    .btn-export {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:7px;
        min-height:35px;
        padding:0 12px;
        border:1px solid var(--border);
        border-radius:8px;
        background:white;
        color:var(--text);
        font-size:13px;
        font-weight:600;
        cursor:pointer;
        white-space:nowrap;
    }

    .btn-export svg { width:15px; height:15px; }

    .filter-area {
        padding:12px 20px;
        border-bottom:1px solid var(--border);
    }

    .filter-top {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        margin-bottom:12px;
    }

    .search-box {
        display:flex;
        align-items:center;
        gap:9px;
        width:min(100%,450px);
        height:35px;
        padding:0 11px;
        border:1px solid var(--border);
        border-radius:8px;
    }

    .search-box svg {
        width:16px;
        height:16px;
        flex-shrink:0;
        color:var(--muted);
    }

    .search-box input {
        width:100%;
        border:0;
        outline:none;
        background:transparent;
        color:var(--text);
        font-size:13px;
    }

    .filter-right {
        display:flex;
        align-items:center;
        gap:10px;
    }

    .showing-text {
        color:var(--muted);
        font-size:12px;
        white-space:nowrap;
    }

    .btn-reset {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:6px;
        min-height:34px;
        padding:0 10px;
        border:1px solid var(--border);
        border-radius:8px;
        background:white;
        color:var(--text);
        font-size:12px;
        font-weight:600;
        cursor:pointer;
        white-space:nowrap;
    }

    .btn-reset svg { width:14px; height:14px; }

    .filter-grid {
        display:grid;
        grid-template-columns:repeat(5,minmax(0,1fr));
        gap:12px;
    }

    .filter-control {
        width:100%;
        min-width:0;
        height:35px;
        padding:0 10px;
        border:1px solid var(--border);
        border-radius:8px;
        background:white;
        color:var(--text);
        font-size:12px;
        outline:none;
    }

    .filter-control:focus { border-color:var(--primary); }

    .table-wrap { width:100%; overflow-x:auto; }

    .izin-table {
        width:100%;
        border-collapse:collapse;
        min-width:1000px;
    }

    .izin-table th {
        padding:13px 12px;
        font-size:14px;
        background:#F7F9F8;
        color:#69746E;
        font-size:13px;
        font-weight:600;
        text-align:left;
        line-height:1.5;
        white-space:nowrap;
    }

    .izin-table td {
        padding:13px 12px;
        font-size:14px;
        border-bottom:1px solid var(--border);
        color:#38433E;
        font-size:13px;
        line-height:1.5;
        vertical-align:middle;
    }

    .izin-table tbody tr:last-child td { border-bottom:0; }
    .izin-table tbody tr:hover { background:#FAFCFA; }

    .teacher-name {
        color:var(--text);
        font-size:13px;
        font-weight:600;
    }

    .teacher-nip { color:var(--muted); white-space:nowrap; }

    .schedule-count {
        display:inline-flex;
        padding:5px 9px;
        border-radius:20px;
        background:#F0F4F1;
        color:#53615A;
        font-size:13px;
        font-weight:600;
        white-space:nowrap;
    }

    .status-approved {
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:5px 9px;
        border-radius:20px;
        background:#EAF5EF;
        color:#18764F;
        font-size:13px;
        font-weight:600;
        white-space:nowrap;
    }

    .status-approved::before {
        content:'';
        width:7px;
        height:7px;
        border-radius:50%;
        background:#18845C;
    }

    .btn-detail {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:6px;
        min-height:29px;
        padding:0 10px;
        border:1px solid var(--border);
        border-radius:7px;
        background:white;
        color:var(--text);
        font-size:13px;
        font-weight:600;
        cursor:pointer;
        white-space:nowrap;
    }

    .btn-detail:hover { background:#F4F8F5; }
    .btn-detail svg { width:13px; height:13px; }

    .empty-state {
        display:none;
        padding:35px;
        color:var(--muted);
        text-align:center;
        font-size:13px;
    }

    .modal-backdrop {
        display:none;
        position:fixed;
        inset:0;
        z-index:100;
        align-items:center;
        justify-content:center;
        padding:20px;
        background:rgba(5,25,18,.48);
    }

    .modal-backdrop.show { display:flex; }

    .detail-modal {
        width:100%;
        max-width:560px;
        max-height:90vh;
        overflow-y:auto;
        padding:22px;
        border-radius:13px;
        background:white;
        box-shadow:0 15px 50px rgba(0,0,0,.15);
    }

    .modal-header {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:10px;
        padding-bottom:14px;
        margin-bottom:17px;
        border-bottom:1px solid var(--border);
    }

    .modal-header h3 {
        font-family:var(--font-heading);
        font-size:17px;
    }

    .modal-close {
        width:30px;
        height:30px;
        border:0;
        border-radius:7px;
        background:#F1F4F2;
        font-size:19px;
        cursor:pointer;
    }

    .detail-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:15px;
    }

    .detail-item { display:flex; flex-direction:column; gap:5px; }
    .detail-item.full { grid-column:1/-1; }
    .detail-label { color:var(--muted); font-size:12px; }
    .detail-value {
        color:var(--text);
        font-size:13px;
        font-weight:600;
        line-height:1.6;
    }

    .detail-box {
        padding:12px;
        border:1px solid var(--border);
        border-radius:8px;
        background:#F8FAF8;
        color:#4D5952;
        font-size:13px;
        line-height:1.7;
    }

    .task-list { display:flex; flex-direction:column; gap:10px; }
    .task-card {
        padding:12px;
        border:1px solid var(--border);
        border-radius:9px;
        background:#F8FAF8;
    }
    .task-card__top {
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:6px;
        margin-bottom:7px;
    }
    .task-card__class {
        color:var(--primary);
        font-size:13px;
        font-weight:700;
    }
    .task-card__time {
        color:var(--muted);
        font-size:12px;
    }
    .task-card__info {
        color:#4D5952;
        font-size:13px;
        line-height:1.65;
    }
    .task-card__room {
        margin-top:5px;
        color:var(--muted);
        font-size:12px;
    }

    .modal-footer {
        display:flex;
        justify-content:flex-end;
        margin-top:20px;
    }

    @media(max-width:1050px) {
        .filter-grid { grid-template-columns:repeat(3,minmax(0,1fr)); }
    }

    @media(max-width:700px) {
        .page-title { font-size:22px; }
        .stats-grid { grid-template-columns:1fr; }
        .stat-card { min-height:85px; }
        .history-heading { align-items:flex-start; flex-direction:column; }
        .filter-top { align-items:stretch; flex-direction:column; }
        .search-box { width:100%; }
        .filter-right { justify-content:space-between; }
        .filter-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .detail-grid { grid-template-columns:1fr; }
        .detail-item.full { grid-column:auto; }
    }
@endpush

@section('content')
@php
    // Data contoh guru dengan pengajuan izin yang telah disetujui.
    $guruIzin = [
        [
            'nama' => 'Ahmad Fauzi, S.Pd.',
            'nip' => '198405122010011014',
            'mapel' => 'Matematika',
            'pengajuan' => '2026-12-22',
            'izin_mulai' => '2026-12-23',
            'izin_selesai' => '2026-12-23',
            'jumlah' => 3,
            'kelas' => ['XI A', 'XI B', 'XII A'],
            'alasan' => 'Sakit (Demam & Istirahat Medis)',
            'keterangan' => 'Guru sedang sakit dan memerlukan waktu istirahat sesuai keterangan medis.',
            'kontak' => '-',
        ],
        [
            'nama' => 'Siti Aminah, M.Pd.',
            'nip' => '198811032014022003',
            'mapel' => 'Bahasa Indonesia',
            'pengajuan' => '2026-12-21',
            'izin_mulai' => '2026-12-23',
            'izin_selesai' => '2026-12-24',
            'jumlah' => 2,
            'kelas' => ['X A', 'X B'],
            'alasan' => 'Tugas Kedinasan (Rapat MGMP Provinsi)',
            'keterangan' => 'Mengikuti rapat koordinasi MGMP tingkat provinsi.',
            'kontak' => '-',
        ],
        [
            'nama' => 'Drs. M. Ridwan',
            'nip' => '196903181998031005',
            'mapel' => 'Kimia',
            'pengajuan' => '2026-12-22',
            'izin_mulai' => '2026-12-23',
            'izin_selesai' => '2026-12-23',
            'jumlah' => 2,
            'kelas' => ['XII A', 'XII B'],
            'alasan' => 'Keperluan Keluarga (Acara Pernikahan Saudara)',
            'keterangan' => 'Izin menghadiri acara keluarga yang tidak dapat ditinggalkan.',
            'kontak' => '-',
        ],
        [
            'nama' => 'Dewi Lestari, S.Pd.',
            'nip' => '199107222019032009',
            'mapel' => 'Bahasa Inggris',
            'pengajuan' => '2026-12-16',
            'izin_mulai' => '2026-12-18',
            'izin_selesai' => '2026-12-18',
            'jumlah' => 2,
            'kelas' => ['X A', 'XI B'],
            'alasan' => 'Keperluan Keluarga',
            'keterangan' => 'Mengajukan izin untuk keperluan keluarga.',
            'kontak' => '-',
        ],
        [
            'nama' => 'Hendra Wijaya, M.Si.',
            'nip' => '198002142008011011',
            'mapel' => 'Fisika',
            'pengajuan' => '2026-12-13',
            'izin_mulai' => '2026-12-15',
            'izin_selesai' => '2026-12-15',
            'jumlah' => 2,
            'kelas' => ['XI A', 'XII B'],
            'alasan' => 'Tugas Kedinasan',
            'keterangan' => 'Mengikuti kegiatan kedinasan di luar sekolah.',
            'kontak' => '-',
        ],
        [
            'nama' => 'Laila Rahmawati, S.Pd.',
            'nip' => '199304092020122015',
            'mapel' => 'Sejarah Indonesia',
            'pengajuan' => '2026-12-08',
            'izin_mulai' => '2026-12-10',
            'izin_selesai' => '2026-12-10',
            'jumlah' => 2,
            'kelas' => ['X A', 'XII A'],
            'alasan' => 'Sakit',
            'keterangan' => 'Mengajukan izin sakit.',
            'kontak' => '-',
        ],
    ];

    // Data tugas diselaraskan dengan jadwal pada Dashboard Guru Piket.
    $jadwalTerdampak = [
        ['waktu'=>'07:00 – 08:30','jam'=>'Jam ke-1–2','kelas'=>'XI A','ruang'=>'R. 12','mapel'=>'Matematika','guru'=>'Ahmad Fauzi, S.Pd.','tugas'=>'Latihan soal Bab 4: Matriks hal. 82–84 (kelompok), kumpulkan pukul 10.00 WIB.'],
        ['waktu'=>'07:00 – 08:30','jam'=>'Jam ke-1–2','kelas'=>'X A','ruang'=>'R. 04','mapel'=>'Bahasa Indonesia','guru'=>'Siti Aminah, M.Pd.','tugas'=>'Membaca teks editorial modul hal. 45 dan menyusun kerangka esai.'],
        ['waktu'=>'08:30 – 10:00','jam'=>'Jam ke-3–4','kelas'=>'XI B','ruang'=>'R. 14','mapel'=>'Matematika','guru'=>'Ahmad Fauzi, S.Pd.','tugas'=>'Latihan soal Bab 4: Matriks hal. 82–84 (kelompok), kumpulkan pukul 10.00 WIB.'],
        ['waktu'=>'08:30 – 10:00','jam'=>'Jam ke-3–4','kelas'=>'XII A','ruang'=>'Lab Kimia','mapel'=>'Kimia','guru'=>'Drs. M. Ridwan','tugas'=>'Kuis mandiri Stoikiometri (15 soal) pada LKS hal. 30–32.'],
        ['waktu'=>'10:15 – 11:45','jam'=>'Jam ke-5–6','kelas'=>'X B','ruang'=>'R. 05','mapel'=>'Bahasa Indonesia','guru'=>'Siti Aminah, M.Pd.','tugas'=>'Membaca teks editorial modul hal. 45 dan menyusun kerangka esai.'],
        ['waktu'=>'10:15 – 11:45','jam'=>'Jam ke-5–6','kelas'=>'XI A','ruang'=>'R. 12','mapel'=>'Matematika','guru'=>'Ahmad Fauzi, S.Pd.','tugas'=>'Lanjutan diskusi Matriks & pengumpulan tugas kelompok ke ruang piket.'],
        ['waktu'=>'12:30 – 14:00','jam'=>'Jam ke-7–8','kelas'=>'XII B','ruang'=>'R. 19','mapel'=>'Kimia','guru'=>'Drs. M. Ridwan','tugas'=>'Kuis mandiri Stoikiometri (15 soal) pada LKS hal. 30–32.'],
    ];

    $totalGuru = count($guruIzin);
    $tanggalHariIni = \Carbon\Carbon::today()->toDateString();

    $izinHariIni = collect($guruIzin)->filter(function ($guru) use ($tanggalHariIni) {
        return $guru['izin_mulai'] <= $tanggalHariIni
            && $guru['izin_selesai'] >= $tanggalHariIni;
    })->count();

    $totalJadwal = collect($guruIzin)
        ->filter(function ($guru) use ($tanggalHariIni) {
            return $guru['izin_mulai'] <= $tanggalHariIni
                && $guru['izin_selesai'] >= $tanggalHariIni;
        })
        ->sum('jumlah');

    $namaBulan = [
        '01'=>'Jan', '02'=>'Feb', '03'=>'Mar', '04'=>'Apr',
        '05'=>'Mei', '06'=>'Jun', '07'=>'Jul', '08'=>'Agu',
        '09'=>'Sep', '10'=>'Okt', '11'=>'Nov', '12'=>'Des'
    ];

    $formatTanggal = function ($tanggal) use ($namaBulan) {
        $date = \Carbon\Carbon::parse($tanggal);
        return $date->format('d').' '.$namaBulan[$date->format('m')].' '.$date->format('Y');
    };
@endphp

<div class="izin-page">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Informasi Guru Izin</h1>
            <p class="page-subtitle">
                Lihat daftar guru yang memiliki pengajuan izin mengajar yang telah disetujui.
            </p>
        </div>

        <div class="semester-tag">
            <span class="semester-dot"></span>
            Semester Ganjil 2026/2027
        </div>
    </div>

    {{-- Statistik --}}
    <div class="stats-grid">
        <div class="card stat-card">
            <div>
                <div class="stat-label">Total Guru Izin</div>
                <div class="stat-number">{{ $totalGuru }}</div>
                <div class="stat-description">Izin disetujui periode aktif</div>
            </div>
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M2 21v-2a7 7 0 0 1 12-4.9M19 8v6m-3-3h6"/>
                </svg>
            </div>
        </div>

        <div class="card stat-card">
            <div>
                <div class="stat-label">Izin Hari Ini</div>
                <div class="stat-number">{{ $izinHariIni }}</div>
                <div class="stat-description">Berlaku {{ $formatTanggal($tanggalHariIni) }}</div>
            </div>
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18M9 15l2 2 4-4"/>
                </svg>
            </div>
        </div>

        <div class="card stat-card">
            <div>
                <div class="stat-label">Jadwal Terdampak</div>
                <div class="stat-number">{{ $totalJadwal }}</div>
                <div class="stat-description">Total jam pelajaran terdampak hari ini</div>
            </div>
            <div class="stat-icon gold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18M12 14v3m-2-2h4"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Riwayat izin --}}
    <section class="card history-card">
        <div class="history-heading">
            <div>
                <h2>Daftar Guru Izin</h2>
                <p>
                    Menampilkan seluruh riwayat izin mengajar guru yang berstatus Disetujui pada semester aktif.
                </p>
            </div>

            <button type="button" class="btn-export" id="exportTeachers">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <path d="M12 3v12m0 0 4-4m-4 4-4-4"/>
                    <path d="M5 17v3h14v-3"/>
                </svg>
                Unduh Excel
            </button>
        </div>

        {{-- Filter --}}
        <div class="filter-area">
            <div class="filter-top">
                <label class="search-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>
                    </svg>
                    <input type="search" id="searchTeacher"
                           placeholder="Cari nama guru atau mata pelajaran...">
                </label>

                <div class="filter-right">
                    <span class="showing-text" id="showingText">
                        Menampilkan {{ $totalGuru }} dari {{ $totalGuru }} data
                    </span>

                    <button type="button" class="btn-reset" id="resetFilters">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                            <path d="M3 3v5h5"/>
                        </svg>
                        Reset Filter
                    </button>
                </div>
            </div>

            <div class="filter-grid">
                <input type="date" id="dateFrom" class="filter-control" aria-label="Tanggal pengajuan mulai">
                <input type="date" id="dateTo" class="filter-control" aria-label="Tanggal pengajuan akhir">

                <select id="subjectFilter" class="filter-control">
                    <option value="">Semua Mata Pelajaran</option>
                    @foreach(collect($guruIzin)->pluck('mapel')->unique() as $mapel)
                        <option value="{{ $mapel }}">{{ $mapel }}</option>
                    @endforeach
                </select>

                <select id="classFilter" class="filter-control">
                    <option value="">Semua Kelas</option>
                    @foreach(collect($guruIzin)->flatMap(fn($guru) => $guru['kelas'])->unique()->sort() as $kelas)
                        <option value="{{ $kelas }}">{{ $kelas }}</option>
                    @endforeach
                </select>

                <input type="date" id="leaveDateFilter" class="filter-control" aria-label="Tanggal izin">
            </div>
        </div>

        {{-- Tabel --}}
        <div class="table-wrap">
            <table class="izin-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Guru</th>
                        <th>NIP</th>
                        <th>Mata Pelajaran</th>
                        <th>Tgl. Pengajuan</th>
                        <th>Tgl. Izin</th>
                        <th>Terdampak</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="teacherTable">
                    @foreach($guruIzin as $index => $guru)
                        <tr class="teacher-row"
                            data-name="{{ $guru['nama'] }}"
                            data-nip="{{ $guru['nip'] }}"
                            data-subject="{{ $guru['mapel'] }}"
                            data-submission="{{ $guru['pengajuan'] }}"
                            data-leave-start="{{ $guru['izin_mulai'] }}"
                            data-leave-end="{{ $guru['izin_selesai'] }}"
                            data-classes="{{ implode(', ', $guru['kelas']) }}"
                            data-class-list="{{ json_encode($guru['kelas']) }}"
                            data-reason="{{ $guru['alasan'] }}"
                            data-description="{{ $guru['keterangan'] }}"
                            data-count="{{ $guru['jumlah'] }}"
                            data-tasks="{{ json_encode(collect($jadwalTerdampak)->where('guru', $guru['nama'])->where('mapel', $guru['mapel'])->values()->all(), JSON_HEX_APOS | JSON_HEX_QUOT) }}">

                            <td>{{ $index + 1 }}</td>
                            <td><span class="teacher-name">{{ $guru['nama'] }}</span></td>
                            <td><span class="teacher-nip">{{ $guru['nip'] }}</span></td>
                            <td>{{ $guru['mapel'] }}</td>
                            <td>{{ $formatTanggal($guru['pengajuan']) }}</td>
                            <td>
                                @if($guru['izin_mulai'] === $guru['izin_selesai'])
                                    {{ $formatTanggal($guru['izin_mulai']) }}
                                @else
                                    {{ $formatTanggal($guru['izin_mulai']) }} – {{ $formatTanggal($guru['izin_selesai']) }}
                                @endif
                            </td>
                            <td><span class="schedule-count">{{ $guru['jumlah'] }} Jadwal</span></td>
                            <td><span class="status-approved">Disetujui</span></td>
                            <td>
                                <button type="button" class="btn-detail detail-button">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    Lihat Detail
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="empty-state" id="emptyState">
                Tidak ada data guru izin yang sesuai dengan filter.
            </div>
        </div>
    </section>
</div>

{{-- Modal detail guru --}}
<div class="modal-backdrop" id="teacherModal">
    <div class="detail-modal">
        <div class="modal-header">
            <h3>Detail Pengajuan Izin Guru</h3>
            <button type="button" class="modal-close" data-close-modal>×</button>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">Nama Guru</span>
                <span class="detail-value" id="detailName">-</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">NIP</span>
                <span class="detail-value" id="detailNip">-</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Mata Pelajaran</span>
                <span class="detail-value" id="detailSubject">-</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tanggal Pengajuan</span>
                <span class="detail-value" id="detailSubmission">-</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tanggal Mulai Izin</span>
                <span class="detail-value" id="detailStart">-</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tanggal Selesai Izin</span>
                <span class="detail-value" id="detailEnd">-</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Jumlah Jadwal Terdampak</span>
                <span class="detail-value" id="detailCount">-</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Status</span>
                <span class="status-approved">Disetujui</span>
            </div>

            <div class="detail-item full">
                <span class="detail-label">Kelas Terdampak</span>
                <span class="detail-value" id="detailClasses">-</span>
            </div>

            <div class="detail-item full">
                <span class="detail-label">Tugas yang Diberikan kepada Siswa</span>
                <div class="task-list" id="detailTasks">
                    <div class="detail-box">Belum ada informasi tugas untuk jadwal guru ini.</div>
                </div>
            </div>

            <div class="detail-item full">
                <span class="detail-label">Alasan Izin</span>
                <span class="detail-value" id="detailReason">-</span>
            </div>

            <div class="detail-item full">
                <span class="detail-label">Keterangan Pengajuan</span>
                <div class="detail-box" id="detailDescription">-</div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn" data-close-modal>Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = Array.from(document.querySelectorAll('.teacher-row'));
    const get = (id) => document.getElementById(id);
    const search = get('searchTeacher');
    const dateFrom = get('dateFrom');
    const dateTo = get('dateTo');
    const subjectFilter = get('subjectFilter');
    const classFilter = get('classFilter');
    const leaveDateFilter = get('leaveDateFilter');
    const showingText = get('showingText');
    const emptyState = get('emptyState');
    const resetButton = get('resetFilters');
    const modal = get('teacherModal');
    const exportButton = get('exportTeachers');

    const valueOf = (element) => element ? element.value : '';
    const safeText = (id, value) => {
        const element = get(id);
        if (element) element.textContent = value ?? '-';
    };

    function filterRows() {
        const keyword = valueOf(search).toLowerCase().trim();
        const from = valueOf(dateFrom);
        const to = valueOf(dateTo);
        let visible = 0;
        const invalidRange = Boolean(from && to && from > to);

        rows.forEach(row => {
            const name = (row.dataset.name || '').toLowerCase();
            const nip = (row.dataset.nip || '').toLowerCase();
            const subject = row.dataset.subject || '';
            let classes = [];
            try { classes = JSON.parse(row.dataset.classList || '[]'); } catch (_) {}

            const matchesSearch = !keyword || name.includes(keyword) || nip.includes(keyword) || subject.toLowerCase().includes(keyword);
            const submission = row.dataset.submission || '';
            const matchesFrom = !from || submission >= from;
            const matchesTo = !to || submission <= to;
            const matchesSubject = !valueOf(subjectFilter) || subject === valueOf(subjectFilter);
            const matchesClass = !valueOf(classFilter) || classes.includes(valueOf(classFilter));
            const leaveStart = row.dataset.leaveStart || '';
            const leaveEnd = row.dataset.leaveEnd || '';
            const leaveDate = valueOf(leaveDateFilter);
            const matchesLeaveDate = !leaveDate || (leaveStart <= leaveDate && leaveEnd >= leaveDate);
            const show = !invalidRange && matchesSearch && matchesFrom && matchesTo && matchesSubject && matchesClass && matchesLeaveDate;

            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (showingText) showingText.textContent = `Menampilkan ${visible} dari ${rows.length} data`;
        if (emptyState) emptyState.style.display = visible ? 'none' : 'block';
        if (dateFrom && dateTo) {
            dateTo.setCustomValidity(invalidRange ? 'Tanggal akhir harus sama atau setelah tanggal mulai.' : '');
        }
        return rows.filter(row => row.style.display !== 'none');
    }

    [search, dateFrom, dateTo, subjectFilter, classFilter, leaveDateFilter].filter(Boolean).forEach(input => {
        input.addEventListener('input', filterRows);
        input.addEventListener('change', filterRows);
    });

    if (resetButton) resetButton.addEventListener('click', function () {
        [search, dateFrom, dateTo, subjectFilter, classFilter, leaveDateFilter].filter(Boolean).forEach(input => input.value = '');
        filterRows();
    });

    function closeModal() { if (modal) modal.classList.remove('show'); }

    document.querySelectorAll('.detail-button').forEach(button => {
        button.addEventListener('click', function () {
            const row = this.closest('.teacher-row');
            if (!row || !modal) return;
            safeText('detailName', row.dataset.name);
            safeText('detailNip', row.dataset.nip);
            safeText('detailSubject', row.dataset.subject);
            safeText('detailSubmission', row.dataset.submission);
            safeText('detailStart', row.dataset.leaveStart);
            safeText('detailEnd', row.dataset.leaveEnd);
            safeText('detailCount', (row.dataset.count || '0') + ' Jadwal');
            safeText('detailClasses', row.dataset.classes);
            safeText('detailReason', row.dataset.reason);
            safeText('detailDescription', row.dataset.description);

            const taskContainer = get('detailTasks');
            if (taskContainer) {
                let tasks = [];
                try { tasks = JSON.parse(row.dataset.tasks || '[]'); } catch (_) {}
                taskContainer.replaceChildren();
                if (tasks.length) {
                    tasks.forEach(task => {
                        const card = document.createElement('div'); card.className = 'task-card';
                        const top = document.createElement('div'); top.className = 'task-card__top';
                        const className = document.createElement('span'); className.className = 'task-card__class';
                        className.textContent = `${task.kelas || '-'} • ${task.mapel || '-'}`;
                        const time = document.createElement('span'); time.className = 'task-card__time';
                        time.textContent = `${task.waktu || '-'} (${task.jam || '-'})`;
                        const description = document.createElement('div'); description.className = 'task-card__info'; description.textContent = task.tugas || '-';
                        const room = document.createElement('div'); room.className = 'task-card__room'; room.textContent = `Ruang: ${task.ruang || '-'}`;
                        top.append(className, time); card.append(top, description, room); taskContainer.appendChild(card);
                    });
                } else {
                    const empty = document.createElement('div'); empty.className = 'detail-box';
                    empty.textContent = 'Belum ada informasi tugas untuk jadwal guru ini.'; taskContainer.appendChild(empty);
                }
            }
            modal.classList.add('show');
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach(button => button.addEventListener('click', closeModal));
    if (modal) modal.addEventListener('click', event => { if (event.target === modal) closeModal(); });
    document.addEventListener('keydown', event => { if (event.key === 'Escape') closeModal(); });

    if (exportButton) exportButton.addEventListener('click', function () {
        const headers = ['No.','Nama Guru','NIP','Mata Pelajaran','Tanggal Pengajuan','Tanggal Mulai Izin','Tanggal Selesai Izin','Kelas Terdampak','Jumlah Jadwal','Alasan Izin','Status'];
        const visibleRows = filterRows();
        const data = visibleRows.map((row, index) => [index + 1, row.dataset.name, row.dataset.nip, row.dataset.subject, row.dataset.submission, row.dataset.leaveStart, row.dataset.leaveEnd, row.dataset.classes, row.dataset.count, row.dataset.reason, 'Disetujui']);
        if (!data.length) {
            if (window.showToast) window.showToast('Tidak ada data untuk diekspor.');
            else alert('Tidak ada data untuk diekspor.');
            return;
        }
        const escapeCsv = value => `"${String(value ?? '').replace(/"/g, '""')}"`;
        const csv = [headers, ...data].map(row => row.map(escapeCsv).join(';')).join('\r\n');
        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url; link.download = 'daftar-guru-izin.csv';
        document.body.appendChild(link); link.click(); link.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    });

    filterRows();
});
</script>
@endpush