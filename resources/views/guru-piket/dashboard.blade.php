@extends('layouts.guru-piket', ['activeMenu' => 'dashboard'])

@section('title', 'Dashboard Guru Piket')
@section('breadcrumb', 'Dashboard Guru Piket')

@push('styles')
    .dashboard-page { display:flex; flex-direction:column; gap:19px; }

    .page-header {
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:15px;
        flex-wrap:wrap;
    }

    .welcome-text { color:var(--primary); font-size:12px; font-weight:600; }
    .page-title { margin-top:5px; font-family:var(--font-heading); font-size:25px; font-weight:700; }
    .page-subtitle { margin-top:5px; color:var(--muted); font-size:12px; }

    .header-tags { display:flex; gap:10px; flex-wrap:wrap; }
    .date-tag, .semester-tag {
        display:flex;
        align-items:center;
        gap:8px;
        min-height:34px;
        padding:0 12px;
        border:1px solid var(--border);
        border-radius:8px;
        background:white;
        color:var(--text);
        font-size:12px;
        font-weight:500;
        white-space:nowrap;
    }

    .date-tag svg { width:15px; height:15px; color:var(--muted); }
    .semester-tag { background:#F1F8F3; color:var(--primary); font-weight:600; }
    .semester-dot { width:8px; height:8px; border-radius:50%; background:var(--success); }

    .stats-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:15px; }
    .stat-card {
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        min-height:105px;
        padding:16px;
    }

    .stat-label { color:var(--muted); font-size:12px; }
    .stat-number { margin-top:8px; font-family:var(--font-heading); font-size:27px; font-weight:700; }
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

    .section-card { overflow:hidden; }
    .section-heading {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:12px;
        padding:17px 19px;
        border-bottom:1px solid var(--border);
    }

    .section-heading h2 { font-family:var(--font-heading); font-size:17px; font-weight:700; }
    .section-heading p { margin-top:4px; color:var(--muted); font-size:12px; line-height:1.5; }

    .section-heading .badge { flex-shrink:0; }

    .table-wrap { width:100%; overflow-x:auto; }
    .dashboard-table { width:100%; border-collapse:collapse; min-width:780px; }

    .dashboard-table th {
        padding:12px 13px;
        background:#F7F9F8;
        color:#69746E;
        font-size:13px;
        font-weight:600;
        text-align:left;
        line-height:1.5;
    }

    .dashboard-table td {
        padding:12px 13px;
        border-bottom:1px solid var(--border);
        color:#38433E;
        font-size:13px;
        line-height:1.5;
        vertical-align:middle;
    }

    .dashboard-table tbody tr:last-child td { border-bottom:0; }
    .dashboard-table tbody tr:hover { background:#FAFCFA; }
    .teacher-name { color:var(--text); font-weight:600; }
    .schedule-count {
        display:inline-flex;
        padding:5px 9px;
        border-radius:20px;
        background:#F0F4F1;
        color:#53615A;
        font-size:12px;
        font-weight:600;
        white-space:nowrap;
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

    .btn-detail svg { width:13px; height:13px; }
    .btn-detail:hover { background:#F4F8F5; }

    .filter-bar {
        display:flex;
        align-items:center;
        gap:10px;
        flex-wrap:wrap;
        padding:11px 18px;
        border-bottom:1px solid var(--border);
    }

    .filter-control {
        min-width:145px;
        height:34px;
        padding:0 10px;
        border:1px solid var(--border);
        border-radius:8px;
        background:white;
        color:var(--text);
        font-size:12px;
        outline:none;
    }

    .filter-control:focus { border-color:var(--primary); }
    .filter-date { min-width:170px; }
    .filter-spacer { flex:1; }
    .showing-text { color:var(--muted); font-size:12px; white-space:nowrap; }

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

    .btn-reset svg, .btn-export svg { width:14px; height:14px; }

    .btn-export {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:7px;
        min-height:34px;
        padding:0 12px;
        border:1px solid var(--border);
        border-radius:8px;
        background:white;
        color:var(--text);
        font-size:12px;
        font-weight:600;
        cursor:pointer;
        white-space:nowrap;
    }

    .status-approved {
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:5px 9px;
        border-radius:20px;
        background:#EDF4FA;
        color:#2876AD;
        font-size:12px;
        font-weight:600;
        white-space:nowrap;
    }

    .status-approved::before {
        content:'';
        width:7px;
        height:7px;
        border-radius:50%;
        background:#2876AD;
    }

    .empty-state {
        display:none;
        padding:30px;
        color:var(--muted);
        text-align:center;
        font-size:12px;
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
        max-width:550px;
        max-height:90vh;
        overflow-y:auto;
        padding:21px;
        border-radius:13px;
        background:white;
        box-shadow:0 15px 50px rgba(0,0,0,.15);
    }

    .modal-header {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:10px;
        padding-bottom:13px;
        margin-bottom:16px;
        border-bottom:1px solid var(--border);
    }

    .modal-header h3 { font-family:var(--font-heading); font-size:17px; }
    .modal-close {
        width:30px;
        height:30px;
        border:0;
        border-radius:7px;
        background:#F1F4F2;
        font-size:19px;
        cursor:pointer;
    }

    .detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:15px; }
    .detail-item { display:flex; flex-direction:column; gap:5px; }
    .detail-item.full { grid-column:1/-1; }
    .detail-label { color:var(--muted); font-size:12px; }
    .detail-value { color:var(--text); font-size:12px; font-weight:600; line-height:1.6; }

    .task-box {
        padding:12px;
        border:1px solid var(--border);
        border-radius:8px;
        background:#F8FAF8;
        color:#4D5952;
        font-size:12px;
        line-height:1.7;
    }

    .detail-task-list { display:flex; flex-direction:column; gap:10px; }
    .detail-task-card {
        padding:12px;
        border:1px solid var(--border);
        border-radius:8px;
        background:#F8FAF8;
    }
    .detail-task-title { color:var(--text); font-size:12px; font-weight:700; margin-bottom:6px; }
    .detail-task-meta { color:var(--muted); font-size:12px; margin-bottom:6px; }
    .detail-task-description { color:#4D5952; font-size:12px; line-height:1.7; }

    .modal-footer { display:flex; justify-content:flex-end; margin-top:18px; }

    @media(max-width:1050px) {
        .stats-grid { grid-template-columns:repeat(3,minmax(0,1fr)); }
        .filter-control { flex:1 1 140px; }
    }

    @media(max-width:700px) {
        .page-title { font-size:21px; }
        .stats-grid { grid-template-columns:1fr; }
        .stat-card { min-height:85px; }
        .section-heading { align-items:flex-start; flex-direction:column; }
        .filter-bar { align-items:stretch; }
        .filter-control { flex:1 1 100%; width:100%; }
        .filter-spacer { display:none; }
        .showing-text { flex:1; }
        .detail-grid { grid-template-columns:1fr; }
        .detail-item.full { grid-column:auto; }
    }
@endpush

@section('content')
@php
    $guruIzin = [
        [
            'nama' => 'Ahmad Fauzi, S.Pd.',
            'nip' => '198405122010011014',
            'pengajuan' => '2026-12-22',
            'izin_mulai' => '2026-12-23',
            'izin_selesai' => '2026-12-23',
            'status' => 'Disetujui',
            'mapel' => 'Matematika',
            'tanggal' => '23 Des 2026',
            'alasan' => 'Sakit (Demam & Istirahat Medis)',
            'jumlah' => 3,
            'jadwal' => '07:00 – 08:30',
            'kelas' => 'XI A, XI B, XII A',
            'keterangan' => 'Guru sedang sakit dan memerlukan waktu istirahat sesuai keterangan medis.'
        ],
        [
            'nama' => 'Siti Aminah, M.Pd.',
            'nip' => '198811032014022003',
            'pengajuan' => '2026-12-21',
            'izin_mulai' => '2026-12-23',
            'izin_selesai' => '2026-12-24',
            'status' => 'Disetujui',
            'mapel' => 'Bahasa Indonesia',
            'tanggal' => '23–24 Des 2026',
            'alasan' => 'Tugas Kedinasan (Rapat MGMP Provinsi)',
            'jumlah' => 2,
            'jadwal' => '07:00 – 08:30',
            'kelas' => 'X A, X B',
            'keterangan' => 'Mengikuti rapat koordinasi MGMP tingkat provinsi.'
        ],
        [
            'nama' => 'Drs. M. Ridwan',
            'nip' => '196903181998031005',
            'pengajuan' => '2026-12-22',
            'izin_mulai' => '2026-12-23',
            'izin_selesai' => '2026-12-23',
            'status' => 'Disetujui',
            'mapel' => 'Kimia',
            'tanggal' => '23 Des 2026',
            'alasan' => 'Keperluan Keluarga (Acara Pernikahan Saudara)',
            'jumlah' => 2,
            'jadwal' => '08:30 – 10:00',
            'kelas' => 'XII A, XII B',
            'keterangan' => 'Izin menghadiri acara keluarga yang tidak dapat ditinggalkan.'
        ],
    ];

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
    $totalJadwal = count($jadwalTerdampak);
    $totalKelas = collect($jadwalTerdampak)->pluck('kelas')->unique()->count();
    $tanggalHariIni = now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y');
@endphp

<div class="dashboard-page">

    <div class="page-header">
        <div>
            <div class="welcome-text">Selamat Datang, Guru Piket</div>
            <h1 class="page-title">Dashboard Guru Piket</h1>
            <p class="page-subtitle">Pantau informasi izin guru dan jadwal kelas yang terdampak pada hari ini.</p>
        </div>

        <div class="header-tags">
            <div class="date-tag">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
                {{ $tanggalHariIni }}
            </div>
            <div class="semester-tag">
                <span class="semester-dot"></span>
                Semester Ganjil 2026/2027
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="card stat-card">
            <div>
                <div class="stat-label">Guru Izin Hari Ini</div>
                <div class="stat-number">{{ $totalGuru }}</div>
                <div class="stat-description">Hanya izin yang disetujui admin</div>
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
                <div class="stat-label">Jadwal Terdampak</div>
                <div class="stat-number">{{ $totalJadwal }}</div>
                <div class="stat-description">Total jam pelajaran hari ini</div>
            </div>
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18M12 14v3m-2-2h4"/>
                </svg>
            </div>
        </div>

        <div class="card stat-card">
            <div>
                <div class="stat-label">Kelas Perlu Perhatian</div>
                <div class="stat-number">{{ $totalKelas }}</div>
                <div class="stat-description">Kelas terdampak izin disetujui</div>
            </div>
            <div class="stat-icon gold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 9h.01M15 9h.01"/>
                </svg>
            </div>
        </div>
    </div>

    <section class="card section-card">
        <div class="section-heading">
            <div>
                <h2>Informasi Guru Izin Hari Ini</h2>
                <p>Menampilkan pengajuan izin guru yang telah disetujui dan berlaku pada tanggal hari ini.</p>
            </div>
            <span class="badge"><span class="badge-dot"></span> Izin Disetujui</span>
        </div>

        <div class="table-wrap">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Tanggal Izin</th>
                        <th>Alasan Izin</th>
                        <th>Jumlah Jadwal Terdampak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($guruIzin as $index => $guru)
                        <tr class="teacher-row"
                            data-name="{{ $guru['nama'] }}"
                            data-nip="{{ $guru['nip'] }}"
                            data-subject="{{ $guru['mapel'] }}"
                            data-submission="{{ $guru['pengajuan'] }}"
                            data-leave-start="{{ $guru['izin_mulai'] }}"
                            data-leave-end="{{ $guru['izin_selesai'] }}"
                            data-status="{{ $guru['status'] }}"
                            data-date="{{ $guru['tanggal'] }}"
                            data-reason="{{ $guru['alasan'] }}"
                            data-classes="{{ $guru['kelas'] }}"
                            data-count="{{ $guru['jumlah'] }}"
                            data-schedule="{{ $guru['jadwal'] }}"
                            data-description="{{ $guru['keterangan'] }}">
                            <td>{{ $index + 1 }}</td>
                            <td><span class="teacher-name">{{ $guru['nama'] }}</span></td>
                            <td>{{ $guru['mapel'] }}</td>
                            <td>{{ $guru['tanggal'] }}</td>
                            <td>{{ $guru['alasan'] }}</td>
                            <td><span class="schedule-count">{{ $guru['jumlah'] }} Jadwal</span></td>
                            <td>
                                <button type="button" class="btn-detail teacher-detail">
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
        </div>
    </section>

    <section class="card section-card">
        <div class="section-heading">
            <div>
                <h2>Jadwal Kelas Terdampak Hari Ini</h2>
                <p>Daftar kelas beserta informasi penyerahan tugas dari guru yang izin.</p>
            </div>
            <button type="button" class="btn-export" id="exportSchedule">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <path d="M12 3v12m0 0 4-4m-4 4-4-4"/>
                    <path d="M5 17v3h14v-3"/>
                </svg>
                Unduh Excel
            </button>
        </div>

        <div class="filter-bar">
            <input type="date" id="dateFilter" class="filter-control filter-date" value="{{ now('Asia/Jakarta')->format('Y-m-d') }}">

            <select id="classFilter" class="filter-control">
                <option value="">Semua Kelas</option>
                @foreach(collect($jadwalTerdampak)->pluck('kelas')->unique() as $kelas)
                    <option value="{{ $kelas }}">{{ $kelas }}</option>
                @endforeach
            </select>

            <select id="teacherFilter" class="filter-control">
                <option value="">Semua Guru</option>
                @foreach(collect($jadwalTerdampak)->pluck('guru')->unique() as $guru)
                    <option value="{{ $guru }}">{{ $guru }}</option>
                @endforeach
            </select>

            <span class="filter-spacer"></span>
            <span class="showing-text" id="showingText">Menampilkan {{ $totalJadwal }} dari {{ $totalJadwal }} jadwal</span>

            <button type="button" class="btn-reset" id="resetFilter">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                    <path d="M3 3v5h5"/>
                </svg>
                Reset Filter
            </button>
        </div>

        <div class="table-wrap">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Jam Ke</th>
                        <th>Kelas</th>
                        <th>Ruang</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru yang Izin</th>
                        <th>Informasi Tugas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="scheduleTable">
                    @foreach($jadwalTerdampak as $jadwal)
                        <tr class="schedule-row"
                            data-class="{{ $jadwal['kelas'] }}"
                            data-teacher="{{ $jadwal['guru'] }}"
                            data-time="{{ $jadwal['waktu'] }}"
                            data-period="{{ $jadwal['jam'] }}"
                            data-room="{{ $jadwal['ruang'] }}"
                            data-subject="{{ $jadwal['mapel'] }}"
                            data-task="{{ $jadwal['tugas'] }}">
                            <td><strong>{{ $jadwal['waktu'] }}</strong></td>
                            <td>{{ $jadwal['jam'] }}</td>
                            <td><strong>{{ $jadwal['kelas'] }}</strong></td>
                            <td>{{ $jadwal['ruang'] }}</td>
                            <td>{{ $jadwal['mapel'] }}</td>
                            <td><span class="teacher-name">{{ $jadwal['guru'] }}</span></td>
                            <td>{{ $jadwal['tugas'] }}</td>
                            <td><span class="status-approved">Izin Disetujui</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="empty-state" id="emptySchedule">
                Tidak ada jadwal yang sesuai dengan filter.
            </div>
        </div>
    </section>
</div>

{{-- Modal detail guru izin --}}
<div class="modal-backdrop" id="teacherModal">
    <div class="detail-modal">
        <div class="modal-header">
            <h3>Detail Informasi Guru Izin</h3>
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
                <span class="status-approved" id="detailStatus">Disetujui</span>
            </div>
            <div class="detail-item full">
                <span class="detail-label">Kelas Terdampak</span>
                <span class="detail-value" id="detailClasses">-</span>
            </div>
            <div class="detail-item full">
                <span class="detail-label">Alasan Izin</span>
                <span class="detail-value" id="detailReason">-</span>
            </div>
            <div class="detail-item full">
                <span class="detail-label">Keterangan Pengajuan</span>
                <div class="task-box" id="detailDescription">-</div>
            </div>
            <div class="detail-item full">
                <span class="detail-label">Tugas yang Diberikan kepada Siswa</span>
                <div id="detailTasks" class="detail-task-list">
                    <div class="task-box">Tidak ada informasi tugas.</div>
                </div>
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
    const scheduleRows = Array.from(document.querySelectorAll('.schedule-row'));
    const teacherRows = Array.from(document.querySelectorAll('.teacher-row'));
    const dateFilter = document.getElementById('dateFilter');
    const classFilter = document.getElementById('classFilter');
    const teacherFilter = document.getElementById('teacherFilter');
    const showingText = document.getElementById('showingText');
    const emptySchedule = document.getElementById('emptySchedule');
    const resetButton = document.getElementById('resetFilter');
    const exportButton = document.getElementById('exportSchedule');
    const modal = document.getElementById('teacherModal');

    function teacherIsOnLeave(name, selectedDate) {
        const teacher = teacherRows.find(row => row.dataset.name === name);
        if (!teacher || !selectedDate) return false;
        return selectedDate >= teacher.dataset.leaveStart &&
            selectedDate <= teacher.dataset.leaveEnd &&
            teacher.dataset.status === 'Disetujui';
    }

    function filterSchedule() {
        const selectedDate = dateFilter ? dateFilter.value : '';
        const selectedClass = classFilter ? classFilter.value : '';
        const selectedTeacher = teacherFilter ? teacherFilter.value : '';
        let visible = 0;

        scheduleRows.forEach(row => {
            const matchesDate = teacherIsOnLeave(row.dataset.teacher, selectedDate);
            const matchesClass = !selectedClass || row.dataset.class === selectedClass;
            const matchesTeacher = !selectedTeacher || row.dataset.teacher === selectedTeacher;
            const show = matchesDate && matchesClass && matchesTeacher;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        teacherRows.forEach(row => {
            row.style.display = teacherIsOnLeave(row.dataset.name, selectedDate) ? '' : 'none';
        });

        if (showingText) {
            showingText.textContent = `Menampilkan ${visible} dari ${scheduleRows.length} jadwal`;
        }
        if (emptySchedule) emptySchedule.style.display = visible ? 'none' : 'block';
    }

    [dateFilter, classFilter, teacherFilter].filter(Boolean).forEach(input => {
        input.addEventListener('change', filterSchedule);
    });

    if (resetButton) {
        resetButton.addEventListener('click', function () {
            if (dateFilter) dateFilter.value = '{{ now("Asia/Jakarta")->format("Y-m-d") }}';
            if (classFilter) classFilter.value = '';
            if (teacherFilter) teacherFilter.value = '';
            filterSchedule();
        });
    }

    document.querySelectorAll('.teacher-detail').forEach(button => {
        button.addEventListener('click', function () {
            const row = this.closest('.teacher-row');
            if (!row || !modal) return;

            const fields = {
                detailName: row.dataset.name,
                detailNip: row.dataset.nip,
                detailSubject: row.dataset.subject,
                detailSubmission: row.dataset.submission,
                detailStart: row.dataset.leaveStart,
                detailEnd: row.dataset.leaveEnd,
                detailCount: `${row.dataset.count || '0'} Jadwal`,
                detailClasses: row.dataset.classes,
                detailReason: row.dataset.reason,
                detailDescription: row.dataset.description,
                detailStatus: row.dataset.status
            };
            Object.entries(fields).forEach(([id, value]) => {
                const element = document.getElementById(id);
                if (element) element.textContent = value || '-';
            });

            const taskContainer = document.getElementById('detailTasks');
            if (taskContainer) {
                taskContainer.replaceChildren();
                const relatedSchedules = scheduleRows.filter(schedule =>
                    schedule.dataset.teacher === row.dataset.name &&
                    schedule.dataset.teacher &&
                    teacherIsOnLeave(row.dataset.name, dateFilter ? dateFilter.value : '')
                );

                if (relatedSchedules.length) {
                    relatedSchedules.forEach(schedule => {
                        const card = document.createElement('div');
                        card.className = 'detail-task-card';
                        const title = document.createElement('div');
                        title.className = 'detail-task-title';
                        title.textContent = `${schedule.dataset.class} — ${schedule.dataset.subject}`;
                        const meta = document.createElement('div');
                        meta.className = 'detail-task-meta';
                        meta.textContent = `${schedule.dataset.time} | ${schedule.dataset.period} | ${schedule.dataset.room}`;
                        const description = document.createElement('div');
                        description.className = 'detail-task-description';
                        description.textContent = schedule.dataset.task;
                        card.append(title, meta, description);
                        taskContainer.appendChild(card);
                    });
                } else {
                    const empty = document.createElement('div');
                    empty.className = 'task-box';
                    empty.textContent = 'Belum ada informasi tugas untuk tanggal yang dipilih.';
                    taskContainer.appendChild(empty);
                }
            }
            modal.classList.add('show');
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach(button => {
        button.addEventListener('click', () => modal && modal.classList.remove('show'));
    });

    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) modal.classList.remove('show');
        });
    }

    if (exportButton) {
        exportButton.addEventListener('click', function () {
            const headers = [
                'Waktu', 'Jam Ke', 'Kelas', 'Ruang',
                'Mata Pelajaran', 'Guru yang Izin', 'Informasi Tugas', 'Status'
            ];
            const visibleRows = scheduleRows.filter(row => row.style.display !== 'none');
            if (!visibleRows.length) {
                window.alert('Tidak ada jadwal untuk diekspor berdasarkan filter yang dipilih.');
                return;
            }
            const data = visibleRows.map(row => [
                row.dataset.time, row.dataset.period, row.dataset.class, row.dataset.room,
                row.dataset.subject, row.dataset.teacher, row.dataset.task, 'Izin Disetujui'
            ]);
            const escapeCsv = value => `"${String(value ?? '').replace(/"/g, '""')}"`;
            const csv = [headers, ...data].map(row => row.map(escapeCsv).join(';')).join('\n');
            const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'jadwal-kelas-terdampak.csv';
            document.body.appendChild(link);
            link.click();
            link.remove();
            window.setTimeout(() => URL.revokeObjectURL(url), 1000);
        });
    }

    filterSchedule();
});
</script>
@endpush