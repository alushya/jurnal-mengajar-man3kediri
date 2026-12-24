@extends('layouts.guru', ['activeMenu' => 'jadwal'])

@section('title', 'Jadwal Mengajar')
@section('breadcrumb', 'Jadwal Mengajar')

@push('styles')
    .schedule-page { display: flex; flex-direction: column; gap: 22px; }
    .schedule-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
    .schedule-title { font-family: var(--font-heading); font-size: 26px; font-weight: 700; }
    .schedule-subtitle { margin-top: 5px; color: var(--color-neutral-600); font-size: 13px; font-weight: 500; }
    .header-actions { display: flex; align-items: center; gap: 12px; }
    .semester-chip { display: flex; align-items: center; gap: 8px; padding: 9px 13px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: var(--color-primary-50); color: var(--color-primary-700); font-size: 12px; font-weight: 700; white-space: nowrap; }
    .semester-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--color-success); }
    .btn-export { display: inline-flex; align-items: center; gap: 8px; padding: 9px 14px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: white; color: var(--color-neutral-800); font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap; }
    .btn-export svg { width: 16px; height: 16px; }

    .stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
    .stat-card { position: relative; display: flex; justify-content: space-between; align-items: flex-start; min-height: 120px; padding: 20px; }
    .stat-label { color: var(--color-neutral-600); font-size: 12px; font-weight: 600; }
    .stat-value { margin-top: 8px; font-family: var(--font-heading); font-size: 29px; font-weight: 700; line-height: 1; }
    .stat-note { margin-top: 7px; color: var(--color-neutral-600); font-size: 11px; font-weight: 600; }
    .stat-icon { display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 10px; }
    .stat-icon svg { width: 21px; height: 21px; }
    .tone-green { background: var(--color-primary-50); color: var(--color-primary-700); }
    .tone-gray { background: var(--color-neutral-100); color: var(--color-neutral-800); }
    .tone-blue { background: var(--color-info-bg); color: var(--color-info); }
    .tone-success { background: var(--color-success-bg); color: var(--color-success); }

    .schedule-card { padding: 0; overflow: hidden; }
    .filter-area { padding: 20px; border-bottom: 1px solid var(--color-neutral-200); }
    .filter-top { display: flex; justify-content: space-between; align-items: center; gap: 14px; margin-bottom: 12px; }
    .search-box { display: flex; align-items: center; gap: 10px; width: min(100%, 380px); height: 38px; padding: 0 12px; border: 1px solid var(--color-neutral-200); border-radius: 8px; }
    .search-box svg { width: 17px; height: 17px; color: var(--color-neutral-600); flex-shrink: 0; }
    .search-box input { width: 100%; border: none; outline: none; background: transparent; font: inherit; font-size: 12px; color: var(--color-neutral-950); }
    .filter-right { display: flex; align-items: center; gap: 10px; }
    .showing-text { color: var(--color-neutral-600); font-size: 11px; font-weight: 600; white-space: nowrap; }
    .btn-reset { display: inline-flex; align-items: center; gap: 6px; height: 34px; padding: 0 11px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: white; color: var(--color-neutral-800); font-size: 11px; font-weight: 600; cursor: pointer; white-space: nowrap; }
    .btn-reset svg { width: 14px; height: 14px; }
    .filter-selects { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 12px; }
    .filter-selects select { width: 100%; height: 36px; padding: 0 10px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: white; color: var(--color-neutral-800); font-size: 11px; font-weight: 600; outline: none; cursor: pointer; }

    .table-wrap { overflow-x: auto; }
    .schedule-table { width: 100%; border-collapse: collapse; min-width: 900px; }
    .schedule-table th { padding: 13px 12px; background: var(--color-neutral-100); color: var(--color-neutral-800); text-align: left; font-size: 14px; font-weight: 700; white-space: nowrap; }
    .schedule-table td { padding: 13px 12px; border-bottom: 1px solid var(--color-neutral-200); color: var(--color-neutral-800); font-size: 14px; font-weight: 500; vertical-align: middle; }
    .schedule-table tbody tr:hover { background: #FAFCFA; }
    .schedule-table tbody tr:last-child td { border-bottom: none; }
    .schedule-table .date-cell { min-width: 105px; max-width: 115px; }
    .schedule-table .subject-cell { color: var(--color-neutral-950); min-width: 105px; }
    .schedule-table .time-cell { white-space: nowrap; }
    .date-day { display: block; }
    .date-year { display: block; margin-top: 2px; }
    .status-pill { display: inline-flex; align-items: center; gap: 5px; padding: 5px 9px; border-radius: 20px; font-size: 12px; font-weight: 700; white-space: nowrap; }
    .status-dot { width: 7px; height: 7px; border-radius: 50%; }
    .status-done { background: var(--color-success-bg); color: var(--color-success); }
    .status-done .status-dot { background: var(--color-success); }
    .status-running { background: var(--color-info-bg); color: var(--color-info); }
    .status-running .status-dot { background: var(--color-info); }
    .status-pending { background: var(--color-neutral-100); color: var(--color-neutral-600); }
    .status-pending .status-dot { background: var(--color-neutral-400); }
    .status-approved { background: var(--color-primary-50); color: var(--color-primary-700); }
    .status-approved .status-dot { background: var(--color-success); }
    .status-journal { background: var(--color-primary-50); color: var(--color-primary-700); }
    .status-waiting { background: var(--color-warning-bg); color: #91620C; }
    .status-unavailable { background: var(--color-neutral-100); color: var(--color-neutral-600); }
    .sub-text { display: block; margin-top: 5px; color: var(--color-neutral-600); font-size: 12px; font-weight: 500; white-space: nowrap; }
    .action-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 94px; height: 29px; padding: 0 10px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: white; color: var(--color-neutral-800); font-size: 12px; font-weight: 700; text-decoration: none; cursor: pointer; white-space: nowrap; }
    .action-primary { border-color: var(--color-primary-600); background: var(--color-primary-600); color: white; }
    .action-primary:hover { background: var(--color-primary-700); }
    .action-link { border-color: transparent; background: transparent; color: var(--color-primary-700); }
    .action-btn svg { width: 13px; height: 13px; margin-right: 5px; }
    .empty-row { display: none; padding: 30px; color: var(--color-neutral-600); text-align: center; font-size: 13px; }

    @media (max-width: 1100px) {
        .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .filter-selects { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 700px) {
        .schedule-title { font-size: 22px; }
        .header-actions { width: 100%; flex-wrap: wrap; }
        .filter-top { align-items: stretch; flex-direction: column; }
        .search-box { width: 100%; }
        .filter-right { justify-content: space-between; }
        .filter-selects { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .stats-grid { gap: 10px; }
        .stat-card { padding: 14px; min-height: 105px; }
        .stat-value { font-size: 25px; }
    }
@endpush

@section('content')
@php
    // Data contoh sesuai desain referensi.
    $jadwal = [
        [
            'hari' => 'Senin, 21 Des 2026', 'jam' => 'Jam 1–2',
            'waktu' => '07.00–08.30', 'mapel' => 'Informatika',
            'kelas' => 'XI A', 'ruang' => 'Ruang 201',
            'kbm' => 'Selesai', 'mulai' => null,
            'jurnal' => 'Jurnal Tercatat', 'aksi' => 'Lihat Jurnal'
        ],
        [
            'hari' => 'Selasa, 22 Des 2026', 'jam' => 'Jam 3–4',
            'waktu' => '08.30–10.00', 'mapel' => 'Dasar Pemrograman',
            'kelas' => 'XII A', 'ruang' => 'Lab Komputer 1',
            'kbm' => 'Selesai', 'mulai' => null,
            'jurnal' => 'Jurnal Tercatat', 'aksi' => 'Lihat Jurnal'
        ],
        [
            'hari' => 'Rabu, 23 Des 2026', 'jam' => 'Jam 1–2',
            'waktu' => '07.00–08.30', 'mapel' => 'Informatika',
            'kelas' => 'X A', 'ruang' => 'Ruang 101',
            'kbm' => 'Selesai', 'mulai' => null,
            'jurnal' => 'Menunggu Jurnal', 'aksi' => 'Isi Jurnal'
        ],
        [
            'hari' => 'Rabu, 23 Des 2026', 'jam' => 'Jam 3–4',
            'waktu' => '08.30–10.00', 'mapel' => 'Informatika',
            'kelas' => 'X B', 'ruang' => 'Ruang 102',
            'kbm' => 'Berlangsung', 'mulai' => '08.32 WIB',
            'jurnal' => 'Belum Tersedia', 'aksi' => 'Lihat Presensi'
        ],
        [
            'hari' => 'Rabu, 23 Des 2026', 'jam' => 'Jam 5–6',
            'waktu' => '10.15–11.45', 'mapel' => 'Informatika',
            'kelas' => 'XI A', 'ruang' => 'Ruang 201',
            'kbm' => 'Belum Dimulai', 'mulai' => null,
            'jurnal' => 'Belum Tersedia', 'aksi' => 'Scan QR Code'
        ],
        [
            'hari' => 'Rabu, 23 Des 2026', 'jam' => 'Jam 7–8',
            'waktu' => '12.30–14.00', 'mapel' => 'Informatika',
            'kelas' => 'XI B', 'ruang' => 'Ruang 202',
            'kbm' => 'Izin Disetujui', 'mulai' => null,
            'jurnal' => 'Belum Tersedia', 'aksi' => 'Izin Disetujui'
        ],
        [
            'hari' => 'Kamis, 24 Des 2026', 'jam' => 'Jam 1–2',
            'waktu' => '07.00–08.30', 'mapel' => 'Dasar Pemrograman',
            'kelas' => 'XII A', 'ruang' => 'Lab Komputer 1',
            'kbm' => 'Belum Dimulai', 'mulai' => null,
            'jurnal' => 'Belum Tersedia', 'aksi' => 'Scan QR Code'
        ],
        [
            'hari' => 'Jumat, 25 Des 2026', 'jam' => 'Jam 3–4',
            'waktu' => '08.30–10.00', 'mapel' => 'Informatika',
            'kelas' => 'X A', 'ruang' => 'Ruang 101',
            'kbm' => 'Belum Dimulai', 'mulai' => null,
            'jurnal' => 'Belum Tersedia', 'aksi' => 'Scan QR Code'
        ],
    ];

    $total = count($jadwal);
    $selesai = collect($jadwal)->where('kbm', 'Selesai')->count();
    $berlangsung = collect($jadwal)->where('kbm', 'Berlangsung')->count();
    $belum = collect($jadwal)->where('kbm', 'Belum Dimulai')->count();
@endphp

<div class="schedule-page">
    <div class="schedule-header">
        <div>
            <h1 class="schedule-title">Jadwal Mengajar</h1>
            <p class="schedule-subtitle">Lihat jadwal mengajar dan pantau pelaksanaan kegiatan belajar mengajar Anda.</p>
        </div>

        <div class="header-actions">
            <div class="semester-chip">
                <span class="semester-dot"></span>
                Semester Ganjil 2026/2027
            </div>

            <button type="button" class="btn-export" id="exportSchedule">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3v12m0 0 4-4m-4 4-4-4"/>
                    <path d="M5 17v3h14v-3"/>
                </svg>
                Unduh Excel
            </button>
        </div>
    </div>

    <div class="stats-grid">
        <div class="card stat-card">
            <div>
                <div class="stat-label">Total Jadwal</div>
                <div class="stat-value">{{ $total }}</div>
                <div class="stat-note">Sesi mengajar Anda</div>
            </div>
            <span class="stat-icon tone-green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
            </span>
        </div>

        <div class="card stat-card">
            <div>
                <div class="stat-label">KBM Belum Dimulai</div>
                <div class="stat-value">{{ $belum }}</div>
                <div class="stat-note">Menunggu scan QR</div>
            </div>
            <span class="stat-icon tone-gray">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>
            </span>
        </div>

        <div class="card stat-card">
            <div>
                <div class="stat-label">KBM Berlangsung</div>
                <div class="stat-value">{{ $berlangsung }}</div>
                <div class="stat-note">Sedang berjalan saat ini</div>
            </div>
            <span class="stat-icon tone-blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/>
                    <path d="M4 5.5v16M8 7h8"/>
                </svg>
            </span>
        </div>

        <div class="card stat-card">
            <div>
                <div class="stat-label">KBM Selesai</div>
                <div class="stat-value">{{ $selesai }}</div>
                <div class="stat-note">Sesi telah terlaksana</div>
            </div>
            <span class="stat-icon tone-success">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="m8 12 3 3 5-6"/>
                </svg>
            </span>
        </div>
    </div>

    <div class="card schedule-card">
        <div class="filter-area">
            <div class="filter-top">
                <label class="search-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>
                    </svg>
                    <input type="search" id="scheduleSearch" placeholder="Cari mata pelajaran atau kelas...">
                </label>

                <div class="filter-right">
                    <span class="showing-text" id="showingText">Menampilkan {{ $total }} dari {{ $total }} jadwal</span>
                    <button type="button" class="btn-reset" id="resetFilters">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                            <path d="M3 3v5h5"/>
                        </svg>
                        Reset Filter
                    </button>
                </div>
            </div>

            <div class="filter-selects">
                <select id="weekFilter">
                    <option value="">Semua Minggu</option>
                    <option value="21-26">Minggu Ini (21–26 Des)</option>
                </select>

                <select id="dayFilter">
                    <option value="">Semua Hari</option>
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                </select>

                <select id="classFilter">
                    <option value="">Semua Kelas</option>
                    @foreach (collect($jadwal)->pluck('kelas')->unique() as $kelas)
                        <option value="{{ $kelas }}">{{ $kelas }}</option>
                    @endforeach
                </select>

                <select id="subjectFilter">
                    <option value="">Semua Mata Pelajaran</option>
                    @foreach (collect($jadwal)->pluck('mapel')->unique() as $mapel)
                        <option value="{{ $mapel }}">{{ $mapel }}</option>
                    @endforeach
                </select>

                <select id="statusFilter">
                    <option value="">Semua Status KBM</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Berlangsung">Berlangsung</option>
                    <option value="Belum Dimulai">Belum Dimulai</option>
                    <option value="Izin Disetujui">Izin Disetujui</option>
                </select>
            </div>
        </div>

        <div class="table-wrap">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Hari / Tanggal</th>
                        <th>Jam Ke</th>
                        <th>Waktu</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Ruang</th>
                        <th>Status KBM</th>
                        <th>Status Jurnal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="scheduleTable">
                    @foreach ($jadwal as $index => $j)
                        @php
                            $hari = explode(',', $j['hari'])[0];

                            $statusClass = match($j['kbm']) {
                                'Selesai' => 'status-done',
                                'Berlangsung' => 'status-running',
                                'Izin Disetujui' => 'status-approved',
                                default => 'status-pending'
                            };

                            $jurnalClass = match($j['jurnal']) {
                                'Jurnal Tercatat' => 'status-journal',
                                'Menunggu Jurnal' => 'status-waiting',
                                default => 'status-unavailable'
                            };

                            $actionClass = match($j['aksi']) {
                                'Isi Jurnal', 'Scan QR Code' => 'action-primary',
                                'Izin Disetujui' => 'action-link',
                                default => ''
                            };
                        @endphp

                        <tr class="schedule-row"
                            data-day="{{ $hari }}"
                            data-class="{{ $j['kelas'] }}"
                            data-subject="{{ $j['mapel'] }}"
                            data-status="{{ $j['kbm'] }}"
                            data-search="{{ strtolower($j['mapel'].' '.$j['kelas'].' '.$j['ruang'].' '.$j['hari']) }}">

                            <td>{{ $index + 1 }}</td>
                            <td class="date-cell">
                                <span class="date-day">{{ explode(' ', $j['hari'])[0] }}, {{ explode(' ', $j['hari'])[1] }} {{ explode(' ', $j['hari'])[2] }}</span>
                                <span class="date-year">{{ explode(' ', $j['hari'])[3] }}</span>
                            </td>
                            <td>{{ $j['jam'] }}</td>
                            <td class="time-cell">{{ $j['waktu'] }}</td>
                            <td class="subject-cell">{{ $j['mapel'] }}</td>
                            <td>{{ $j['kelas'] }}</td>
                            <td>{{ $j['ruang'] }}</td>
                            <td>
                                <span class="status-pill {{ $statusClass }}">
                                    <span class="status-dot"></span>
                                    {{ $j['kbm'] }}
                                </span>
                                @if ($j['mulai'])
                                    <span class="sub-text">Mulai: {{ $j['mulai'] }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="status-pill {{ $jurnalClass }}">
                                    {{ $j['jurnal'] }}
                                </span>
                            </td>
                            <td>
                                @if ($j['aksi'] === 'Lihat Presensi')
                                    <a href="{{ route('guru.presensi-siswa') }}" class="action-btn">
                                        {{ $j['aksi'] }}
                                    </a>
                                @elseif ($j['aksi'] === 'Scan QR Code')
                                    <a href="{{ route('guru.scan-qr') }}" class="action-btn action-primary">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/>
                                            <path d="M7 12h10"/>
                                        </svg>
                                        {{ $j['aksi'] }}
                                    </a>
                                @elseif ($j['aksi'] === 'Izin Disetujui')
                                    <span class="action-btn action-link">{{ $j['aksi'] }}</span>
                                @else
                                    <button type="button" class="action-btn {{ $actionClass }}" data-soon="{{ $j['aksi'] }}">
                                        {{ $j['aksi'] }}
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="empty-row" id="emptySchedule">
                Tidak ada jadwal yang sesuai dengan filter.
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = Array.from(document.querySelectorAll('.schedule-row'));

    const search = document.getElementById('scheduleSearch');
    const week = document.getElementById('weekFilter');
    const day = document.getElementById('dayFilter');
    const classFilter = document.getElementById('classFilter');
    const subject = document.getElementById('subjectFilter');
    const status = document.getElementById('statusFilter');

    function filterSchedules() {
        const keyword = search.value.toLowerCase().trim();
        let visible = 0;

        rows.forEach(row => {
            const matchesSearch = (row.dataset.search || '').includes(keyword);
            const matchesWeek = !week.value || (week.value === '21-26' && /(?:21|22|23|24|25|26)\s+Des/i.test(row.cells[1]?.innerText || ''));
            const matchesDay = !day.value || row.dataset.day === day.value;
            const matchesClass = !classFilter.value || row.dataset.class === classFilter.value;
            const matchesSubject = !subject.value || row.dataset.subject === subject.value;
            const matchesStatus = !status.value || row.dataset.status === status.value;

            const matches = matchesSearch && matchesWeek && matchesDay && matchesClass && matchesSubject && matchesStatus;

            row.style.display = matches ? '' : 'none';
            if (matches) visible++;
        });

        const showingText = document.getElementById('showingText');
        const emptySchedule = document.getElementById('emptySchedule');
        if (showingText) showingText.textContent = `Menampilkan ${visible} dari ${rows.length} jadwal`;
        if (emptySchedule) emptySchedule.style.display = visible === 0 ? 'block' : 'none';
    }

    [search, week, day, classFilter, subject, status].forEach(element => {
        if (!element) return;
        element.addEventListener('input', filterSchedules);
        element.addEventListener('change', filterSchedules);
    });

    document.getElementById('resetFilters')?.addEventListener('click', function () {
        search.value = '';
        week.value = '';
        day.value = '';
        classFilter.value = '';
        subject.value = '';
        status.value = '';
        filterSchedules();
    });

    document.getElementById('exportSchedule')?.addEventListener('click', function () {
        const headers = ['No', 'Hari/Tanggal', 'Jam', 'Waktu', 'Mata Pelajaran', 'Kelas', 'Ruang', 'Status KBM', 'Status Jurnal'];

        const visibleRows = rows.filter(row => row.style.display !== 'none');

        const data = visibleRows.map((row, index) => {
            const cells = row.querySelectorAll('td');
            return [
                index + 1,
                cells[1].innerText.replace(/\n/g, ' '),
                cells[2].innerText,
                cells[3].innerText,
                cells[4].innerText,
                cells[5].innerText,
                cells[6].innerText,
                cells[7].innerText.replace(/\n/g, ' '),
                cells[8].innerText
            ];
        });

        const escapeCsv = value => `"${String(value ?? '').replace(/"/g, '""')}"`;
        const csv = [headers, ...data].map(row => row.map(escapeCsv).join(';')).join('\n');

        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'jadwal-mengajar.csv';
        link.click();

        setTimeout(() => URL.revokeObjectURL(url), 1000);
    });

    // Tombol dengan data-soon menggunakan toast dari layout utama.
    document.querySelectorAll('[data-soon]').forEach(button => {
        button.addEventListener('click', function () {
            const message = this.dataset.soon + ' sedang dalam tahap pengembangan.';
            if (typeof window.showToast === 'function') window.showToast(message);
            else window.alert(message);
        });
    });

    filterSchedules();
});
</script>
@endpush