@extends('layouts.guru-piket', [
    'activeMenu' => 'jadwal-kelas-terdampak'
])

@section('content')
@php
    $jadwalTerdampak = [
        ['tanggal'=>'2026-12-23','waktu'=>'07:00–08:30','jam'=>'1–2','kelas'=>'XI A','ruang'=>'R. 12','mapel'=>'Matematika','guru'=>'Ahmad Fauzi, S.Pd.','status'=>'Izin Disetujui'],
        ['tanggal'=>'2026-12-23','waktu'=>'07:00–08:30','jam'=>'1–2','kelas'=>'X A','ruang'=>'R. 04','mapel'=>'Bahasa Indonesia','guru'=>'Siti Aminah, M.Pd.','status'=>'Izin Disetujui'],
        ['tanggal'=>'2026-12-23','waktu'=>'08:30–10:00','jam'=>'3–4','kelas'=>'XI B','ruang'=>'R. 14','mapel'=>'Matematika','guru'=>'Ahmad Fauzi, S.Pd.','status'=>'Izin Disetujui'],
        ['tanggal'=>'2026-12-23','waktu'=>'08:30–10:00','jam'=>'3–4','kelas'=>'XII A','ruang'=>'Lab Kimia','mapel'=>'Kimia','guru'=>'Drs. M. Ridwan','status'=>'Izin Disetujui'],
        ['tanggal'=>'2026-12-23','waktu'=>'10:15–11:45','jam'=>'5–6','kelas'=>'X B','ruang'=>'R. 05','mapel'=>'Bahasa Indonesia','guru'=>'Siti Aminah, M.Pd.','status'=>'Izin Disetujui'],
        ['tanggal'=>'2026-12-23','waktu'=>'10:15–11:45','jam'=>'5–6','kelas'=>'XI A','ruang'=>'R. 12','mapel'=>'Matematika','guru'=>'Ahmad Fauzi, S.Pd.','status'=>'Izin Disetujui'],
        ['tanggal'=>'2026-12-23','waktu'=>'12:30–14:00','jam'=>'7–8','kelas'=>'XII B','ruang'=>'R. 19','mapel'=>'Kimia','guru'=>'Drs. M. Ridwan','status'=>'Izin Disetujui'],
        ['tanggal'=>'2026-12-18','waktu'=>'07:00–08:30','jam'=>'1–2','kelas'=>'X B','ruang'=>'R. 05','mapel'=>'Bahasa Inggris','guru'=>'Dewi Lestari, S.Pd.','status'=>'Izin Disetujui'],
        ['tanggal'=>'2026-12-18','waktu'=>'08:30–10:00','jam'=>'3–4','kelas'=>'XI A','ruang'=>'R. 12','mapel'=>'Bahasa Inggris','guru'=>'Dewi Lestari, S.Pd.','status'=>'Izin Disetujui'],
        ['tanggal'=>'2026-12-15','waktu'=>'08:30–10:00','jam'=>'3–4','kelas'=>'XI B','ruang'=>'Lab Fisika','mapel'=>'Fisika','guru'=>'Hendra Wijaya, M.Si.','status'=>'Izin Disetujui'],
        ['tanggal'=>'2026-12-15','waktu'=>'10:15–11:45','jam'=>'5–6','kelas'=>'XII A','ruang'=>'R. 18','mapel'=>'Fisika','guru'=>'Hendra Wijaya, M.Si.','status'=>'Izin Disetujui'],
        ['tanggal'=>'2026-12-10','waktu'=>'07:00–08:30','jam'=>'1–2','kelas'=>'X A','ruang'=>'R. 04','mapel'=>'Sejarah Indonesia','guru'=>'Laila Rahmawati, S.Pd.','status'=>'Izin Disetujui'],
        ['tanggal'=>'2026-12-10','waktu'=>'12:30–14:00','jam'=>'7–8','kelas'=>'XII B','ruang'=>'R. 19','mapel'=>'Sejarah Indonesia','guru'=>'Laila Rahmawati, S.Pd.','status'=>'Izin Disetujui'],
    ];

    $jumlahJadwal = count($jadwalTerdampak);
    $tanggalHariIni = now()->toDateString();
    $jumlahHariIni = collect($jadwalTerdampak)->where('tanggal', $tanggalHariIni)->count();
    $jumlahKelas = collect($jadwalTerdampak)->pluck('kelas')->unique()->count();
    $jumlahGuru = collect($jadwalTerdampak)->pluck('guru')->unique()->count();
@endphp

<style>
    .jt-page { color: #202b27; }
    .jt-heading {
        display:flex; justify-content:space-between; align-items:center;
        gap:16px; margin-bottom:20px; flex-wrap:wrap;
    }
    .jt-heading h1 { font-size:27px; font-weight:700; margin:0 0 4px; }
    .jt-heading p { margin:0; color:#77817d; font-size:14px; }
    .jt-semester {
        border:1px solid #dce9e2; background:#f6faf7; color:#267653;
        padding:9px 13px; border-radius:9px; font-size:13px;
        font-weight:600; white-space:nowrap;
    }
    .jt-semester span { color:#299565; margin-right:6px; }
    .jt-stats {
        display:grid; grid-template-columns:repeat(4,minmax(0,1fr));
        gap:14px; margin-bottom:18px;
    }
    .jt-stat {
        background:#fff; border:1px solid #e4e9e6; border-radius:12px;
        padding:16px; min-height:104px; box-shadow:0 1px 2px #10251b08;
    }
    .jt-stat-top { display:flex; justify-content:space-between; gap:8px; }
    .jt-stat-label { font-size:13px; color:#77817d; }
    .jt-stat-icon {
        width:36px; height:36px; border-radius:9px; display:grid;
        place-items:center; background:#edf5f0; color:#267653; font-size:18px;
    }
    .jt-stat:nth-child(2) .jt-stat-icon { background:#edf4fb; color:#3475a9; }
    .jt-stat:nth-child(3) .jt-stat-icon { background:#fff7e8; color:#a4771d; }
    .jt-stat:nth-child(4) .jt-stat-icon { background:#edf5f0; color:#267653; }
    .jt-stat-value { font-size:27px; font-weight:700; margin-top:5px; }
    .jt-card {
        background:#fff; border:1px solid #e2e8e4; border-radius:12px;
        overflow:hidden; box-shadow:0 1px 2px #10251b08;
    }
    .jt-card-header {
        padding:17px 19px 13px; display:flex; justify-content:space-between;
        align-items:center; gap:12px; border-bottom:1px solid #e7ebe8;
    }
    .jt-card-header h2 { font-size:19px; margin:0 0 3px; font-weight:650; }
    .jt-card-header p { font-size:12px; color:#89918d; margin:0; }
    .jt-btn {
        border:1px solid #dfe5e1; background:#fff; color:#37443e;
        border-radius:8px; padding:9px 13px; font-size:12px;
        font-weight:600; cursor:pointer; display:inline-flex;
        align-items:center; justify-content:center; gap:7px;
    }
    .jt-btn:hover { background:#f6f8f6; }
    .jt-btn-primary { background:#0d4b37; color:#fff; border-color:#0d4b37; }
    .jt-btn-primary:hover { background:#093b2b; }
    .jt-toolbar { padding:12px 19px; border-bottom:1px solid #e7ebe8; }
    .jt-search-row {
        display:flex; justify-content:space-between; align-items:center;
        gap:12px; margin-bottom:10px; flex-wrap:wrap;
    }
    .jt-search {
        flex:1; min-width:220px; max-width:430px; position:relative;
    }
    .jt-search input {
        width:100%; height:36px; border:1px solid #dfe5e1;
        border-radius:8px; padding:0 12px 0 36px; font-size:12px;
        outline:none; color:#34413a;
    }
    .jt-search input:focus, .jt-filter:focus {
        border-color:#398565; box-shadow:0 0 0 2px #39856518;
    }
    .jt-search span { position:absolute; left:12px; top:8px; color:#89938e; }
    .jt-filter-row {
        display:grid; grid-template-columns:repeat(6,minmax(0,1fr)); gap:8px;
    }
    .jt-filter {
        width:100%; height:34px; border:1px solid #dfe5e1;
        border-radius:8px; padding:0 9px; background:#fff;
        color:#4d5852; font-size:12px; outline:none;
    }
    .jt-result-count { font-size:12px; color:#858e89; white-space:nowrap; }
    .jt-table-wrap { width:100%; overflow-x:auto; }
    .jt-table { width:100%; border-collapse:collapse; min-width:1000px; }
    .jt-table th {
        background:#f6f8f7; color:#66716b; font-size:13px;
        font-weight:600; text-align:left; padding:12px 10px;
        border-bottom:1px solid #e4e9e6; white-space:nowrap;
    }
    .jt-table td {
        padding:12px 10px; font-size:13px; color:#38433d;
        border-bottom:1px solid #edf0ee; vertical-align:middle;
    }
    .jt-table tbody tr:hover { background:#fafcfb; }
    .jt-table tbody tr:last-child td { border-bottom:0; }
    .jt-status {
        display:inline-flex; align-items:center; gap:5px;
        background:#edf5fc; color:#3478aa; border-radius:20px;
        padding:5px 8px; font-size:11px; white-space:nowrap;
    }
    .jt-status:before {
        content:''; width:6px; height:6px; border-radius:50%;
        background:#3987bd;
    }
    .jt-detail-btn {
        border:1px solid #e0e5e2; background:#fff; border-radius:7px;
        padding:6px 9px; color:#45514a; font-size:13px;
        white-space:nowrap; cursor:pointer;
    }
    .jt-detail-btn:hover { background:#f4f8f5; }
    .jt-empty { text-align:center; padding:35px!important; color:#89918d!important; }
    .jt-pagination {
        display:flex; justify-content:space-between; align-items:center;
        padding:12px 18px; border-top:1px solid #edf0ee;
        color:#7e8983; font-size:12px;
    }
    .jt-modal-backdrop {
        display:none; position:fixed; inset:0; background:#071b13a6;
        z-index:9999; align-items:center; justify-content:center; padding:18px;
    }
    .jt-modal-backdrop.show { display:flex; }
    .jt-modal {
        width:100%; max-width:480px; background:#fff; border-radius:14px;
        overflow:hidden; box-shadow:0 15px 50px #0002;
    }
    .jt-modal-head {
        display:flex; justify-content:space-between; align-items:center;
        padding:17px 20px; border-bottom:1px solid #e9eeeb;
    }
    .jt-modal-head h3 { margin:0; font-size:17px; }
    .jt-modal-close {
        border:0; background:transparent; font-size:22px;
        cursor:pointer; color:#77817b;
    }
    .jt-modal-body { padding:18px 20px; }
    .jt-detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .jt-detail-item small { display:block; color:#8a948e; font-size:11px; margin-bottom:5px; }
    .jt-detail-item strong { font-size:13px; color:#344139; }
    @media(max-width:1000px) {
        .jt-stats { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .jt-filter-row { grid-template-columns:repeat(3,minmax(0,1fr)); }
    }
    @media(max-width:600px) {
        .jt-heading h1 { font-size:22px; }
        .jt-stats { gap:9px; }
        .jt-stat { padding:12px; }
        .jt-stat-value { font-size:23px; }
        .jt-card-header { align-items:flex-start; flex-direction:column; }
        .jt-filter-row { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .jt-pagination { align-items:flex-start; flex-direction:column; gap:8px; }
    }
</style>

<div class="jt-page">
    <div class="jt-heading">
        <div>
            <h1>Jadwal Kelas Terdampak</h1>
            <p>Pantau jadwal kelas yang terdampak oleh izin guru yang telah disetujui.</p>
        </div>
        <div class="jt-semester"><span>●</span> Semester Ganjil 2026/2027</div>
    </div>

    <div class="jt-stats">
        <div class="jt-stat">
            <div class="jt-stat-top">
                <div class="jt-stat-label">Total Jadwal<br>Terdampak</div>
                <div class="jt-stat-icon">▦</div>
            </div>
            <div class="jt-stat-value">{{ $jumlahJadwal }}</div>
        </div>
        <div class="jt-stat">
            <div class="jt-stat-top">
                <div class="jt-stat-label">Jadwal Hari Ini</div>
                <div class="jt-stat-icon">▣</div>
            </div>
            <div class="jt-stat-value">{{ $jumlahHariIni }}</div>
        </div>
        <div class="jt-stat">
            <div class="jt-stat-top">
                <div class="jt-stat-label">Total Kelas Terdampak</div>
                <div class="jt-stat-icon">⌂</div>
            </div>
            <div class="jt-stat-value">{{ $jumlahKelas }}</div>
        </div>
        <div class="jt-stat">
            <div class="jt-stat-top">
                <div class="jt-stat-label">Total Guru Izin</div>
                <div class="jt-stat-icon">♙</div>
            </div>
            <div class="jt-stat-value">{{ $jumlahGuru }}</div>
        </div>
    </div>

    <div class="jt-card">
        <div class="jt-card-header">
            <div>
                <h2>Daftar Jadwal Kelas Terdampak</h2>
                <p>Hanya menampilkan jadwal pelajaran yang terdampak oleh pengajuan izin berstatus Disetujui.</p>
            </div>
            <button type="button" class="jt-btn" id="jtExport" aria-label="Unduh data jadwal">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:15px;height:15px;flex-shrink:0">
                    <path d="M12 3v12m0 0 4-4m-4 4-4-4"/>
                    <path d="M5 17v3h14v-3"/>
                </svg>
                Unduh Excel
            </button>
        </div>

        <div class="jt-toolbar">
            <div class="jt-search-row">
                <div class="jt-search">
                    <span>⌕</span>
                    <input type="text" id="jtSearch" placeholder="Cari nama guru, kelas, atau mata pelajaran...">
                </div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                    <span class="jt-result-count" id="jtResultCount"></span>
                    <button type="button" class="jt-btn" id="jtReset">↻ Reset Filter</button>
                </div>
            </div>

            <div class="jt-filter-row">
                <input type="date" class="jt-filter" id="jtStartDate" aria-label="Tanggal mulai">
                <input type="date" class="jt-filter" id="jtEndDate" aria-label="Tanggal akhir">

                <select class="jt-filter" id="jtClass">
                    <option value="">Semua Kelas</option>
                    @foreach(collect($jadwalTerdampak)->pluck('kelas')->unique()->sort() as $kelas)
                        <option value="{{ $kelas }}">{{ $kelas }}</option>
                    @endforeach
                </select>

                <select class="jt-filter" id="jtSubject">
                    <option value="">Semua Mapel</option>
                    @foreach(collect($jadwalTerdampak)->pluck('mapel')->unique()->sort() as $mapel)
                        <option value="{{ $mapel }}">{{ $mapel }}</option>
                    @endforeach
                </select>

                <select class="jt-filter" id="jtTeacher">
                    <option value="">Semua Guru</option>
                    @foreach(collect($jadwalTerdampak)->pluck('guru')->unique()->sort() as $guru)
                        <option value="{{ $guru }}">{{ $guru }}</option>
                    @endforeach
                </select>

                <select class="jt-filter" id="jtStatus">
                    <option value="">Semua Status</option>
                    <option value="Izin Disetujui">Izin Disetujui</option>
                </select>
            </div>
        </div>

        <div class="jt-table-wrap">
            <table class="jt-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Hari / Tanggal</th>
                        <th>Waktu</th>
                        <th>Jam Ke</th>
                        <th>Kelas</th>
                        <th>Ruang</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru yang Izin</th>
                        <th>Status</th>
                        <th style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="jtTableBody">
                    @foreach($jadwalTerdampak as $index => $jadwal)
                        <tr
                            data-date="{{ $jadwal['tanggal'] }}"
                            data-class="{{ $jadwal['kelas'] }}"
                            data-subject="{{ $jadwal['mapel'] }}"
                            data-teacher="{{ $jadwal['guru'] }}"
                            data-status="{{ $jadwal['status'] }}"
                            data-search="{{ strtolower(implode(' ', $jadwal)) }}"
                        >
                            <td>{{ $index + 1 }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($jadwal['tanggal'])->locale('id')->translatedFormat('l, d M Y') }}
                            </td>
                            <td><strong>{{ $jadwal['waktu'] }}</strong></td>
                            <td>{{ $jadwal['jam'] }}</td>
                            <td>{{ $jadwal['kelas'] }}</td>
                            <td>{{ $jadwal['ruang'] }}</td>
                            <td>{{ $jadwal['mapel'] }}</td>
                            <td><strong>{{ $jadwal['guru'] }}</strong></td>
                            <td><span class="jt-status">{{ $jadwal['status'] }}</span></td>
                            <td style="text-align:center">
                                <button
                                    type="button"
                                    class="jt-detail-btn"
                                    data-detail='@json($jadwal)'
                                    onclick="jtShowDetail(this)"
                                >◎ Lihat Detail</button>
                            </td>
                        </tr>
                    @endforeach
                    <tr id="jtEmpty" style="display:none">
                        <td colspan="10" class="jt-empty">Tidak ada jadwal yang sesuai dengan filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="jt-pagination">
            <span id="jtPaginationInfo"></span>
            <span>Data jadwal kelas terdampak</span>
        </div>
    </div>
</div>

<div class="jt-modal-backdrop" id="jtModal" onclick="if(event.target === this) jtCloseDetail()">
    <div class="jt-modal">
        <div class="jt-modal-head">
            <h3>Detail Jadwal Kelas Terdampak</h3>
            <button type="button" class="jt-modal-close" onclick="jtCloseDetail()">×</button>
        </div>
        <div class="jt-modal-body">
            <div class="jt-detail-grid" id="jtDetailContent"></div>
        </div>
        <div style="padding:0 20px 18px;text-align:right">
            <button type="button" class="jt-btn" onclick="jtCloseDetail()">Tutup</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = Array.from(document.querySelectorAll('#jtTableBody tr[data-date]'));
    const search = document.getElementById('jtSearch');
    const startDate = document.getElementById('jtStartDate');
    const endDate = document.getElementById('jtEndDate');
    const classFilter = document.getElementById('jtClass');
    const subjectFilter = document.getElementById('jtSubject');
    const teacherFilter = document.getElementById('jtTeacher');
    const statusFilter = document.getElementById('jtStatus');
    const emptyRow = document.getElementById('jtEmpty');

    function applyFilters() {
        if (!search || !startDate || !endDate || !classFilter || !subjectFilter || !teacherFilter || !statusFilter || !emptyRow) return;
        const keyword = search.value.toLowerCase().trim();
        const invalidRange = Boolean(startDate.value && endDate.value && startDate.value > endDate.value);
        let visible = 0;

        rows.forEach(row => {
            const date = row.dataset.date;
            const matches = !invalidRange &&
                (row.dataset.search || '').includes(keyword) &&
                (!startDate.value || date >= startDate.value) &&
                (!endDate.value || date <= endDate.value) &&
                (!classFilter.value || row.dataset.class === classFilter.value) &&
                (!subjectFilter.value || row.dataset.subject === subjectFilter.value) &&
                (!teacherFilter.value || row.dataset.teacher === teacherFilter.value) &&
                (!statusFilter.value || row.dataset.status === statusFilter.value);

            row.style.display = matches ? '' : 'none';

            if (matches) {
                visible++;
                row.querySelector('td:first-child').textContent = visible;
            }
        });

        emptyRow.style.display = visible ? 'none' : '';
        const resultCount = document.getElementById('jtResultCount');
        const paginationInfo = document.getElementById('jtPaginationInfo');
        if (resultCount) resultCount.textContent = invalidRange
            ? 'Rentang tanggal tidak valid' : `Menampilkan ${visible} dari ${rows.length} jadwal`;
        if (paginationInfo) paginationInfo.textContent = `Menampilkan ${visible} data jadwal`;
    }

    [search, startDate, endDate, classFilter, subjectFilter, teacherFilter, statusFilter]
        .filter(Boolean)
        .forEach(element => {
            element.addEventListener('input', applyFilters);
            element.addEventListener('change', applyFilters);
        });

    const resetButton = document.getElementById('jtReset');
    if (resetButton) resetButton.addEventListener('click', function () {
        search.value = '';
        startDate.value = '';
        endDate.value = '';
        classFilter.value = '';
        subjectFilter.value = '';
        teacherFilter.value = '';
        statusFilter.value = '';
        applyFilters();
    });

    const exportButton = document.getElementById('jtExport');
    if (exportButton) exportButton.addEventListener('click', function () {
        const visibleRows = rows.filter(row => row.style.display !== 'none');
        const headers = ['No', 'Tanggal', 'Waktu', 'Jam Ke', 'Kelas', 'Ruang', 'Mata Pelajaran', 'Guru yang Izin', 'Status'];

        const escapeCsv = value => `"${String(value).replace(/"/g, '""')}"`;
        const csvRows = [headers];

        visibleRows.forEach((row, index) => {
            const cells = row.querySelectorAll('td');
            csvRows.push([
                index + 1,
                cells[1].innerText.trim(),
                cells[2].innerText.trim(),
                cells[3].innerText.trim(),
                cells[4].innerText.trim(),
                cells[5].innerText.trim(),
                cells[6].innerText.trim(),
                cells[7].innerText.trim(),
                cells[8].innerText.trim()
            ]);
        });

        const csv = '\uFEFF' + csvRows.map(row => row.map(escapeCsv).join(';')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'jadwal-kelas-terdampak.csv';
        link.click();

        setTimeout(() => URL.revokeObjectURL(url), 1000);
    });

    applyFilters();
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') jtCloseDetail();
    });
});

function jtShowDetail(button) {
    if (!button) return;
    let data;
    try { data = JSON.parse(button.dataset.detail || '{}'); }
    catch (error) { console.error('Data detail jadwal tidak valid.', error); return; }
    const detailContent = document.getElementById('jtDetailContent');
    const modal = document.getElementById('jtModal');
    if (!detailContent || !modal) return;
    const fields = [
        ['Tanggal', new Date(data.tanggal + 'T00:00:00').toLocaleDateString('id-ID', {
            weekday:'long', day:'2-digit', month:'long', year:'numeric'
        })],
        ['Waktu', data.waktu],
        ['Jam Pelajaran', data.jam],
        ['Kelas', data.kelas],
        ['Ruang', data.ruang],
        ['Mata Pelajaran', data.mapel],
        ['Guru yang Izin', data.guru],
        ['Status Pengajuan', data.status]
    ];

    detailContent.innerHTML = fields.map(([label, value]) => `
        <div class="jt-detail-item">
            <small>${label}</small>
            <strong>${String(value).replace(/[&<>"']/g, char => ({
                '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;'
            })[char])}</strong>
        </div>
    `).join('');

    modal.classList.add('show');
}

function jtCloseDetail() {
    const modal = document.getElementById('jtModal');
    if (modal) modal.classList.remove('show');
}
</script>
@endsection