@extends('layouts.guru', ['activeMenu' => 'izin'])

@section('title', 'Pengajuan Izin')
@section('breadcrumb', 'Pengajuan Izin')

@push('styles')
    .izin-page { display:flex; flex-direction:column; gap:20px; padding-bottom:25px; }
    .izin-header { display:flex; justify-content:space-between; align-items:flex-start; gap:15px; flex-wrap:wrap; }
    .izin-title { font-family:var(--font-heading); font-size:26px; font-weight:700; }
    .izin-subtitle { margin-top:5px; color:var(--color-neutral-600); font-size:13px; }
    .header-actions { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
    .semester-tag { display:flex; align-items:center; gap:8px; padding:9px 13px; border:1px solid var(--color-neutral-200); border-radius:8px; background:var(--color-primary-50); color:var(--color-primary-700); font-size:12px; font-weight:600; white-space:nowrap; }
    .semester-dot { width:8px; height:8px; border-radius:50%; background:var(--color-success); }
    .btn-primary { display:inline-flex; align-items:center; justify-content:center; gap:8px; height:38px; padding:0 15px; border:1px solid var(--color-primary-600); border-radius:9px; background:var(--color-primary-600); color:white; font-size:12px; font-weight:600; cursor:pointer; }
    .btn-primary:hover { background:var(--color-primary-700); }
    .btn-primary svg { width:16px; height:16px; }

    .stats-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; }
    .stat-card { display:flex; justify-content:space-between; align-items:flex-start; min-height:108px; padding:17px; }
    .stat-label { color:var(--color-neutral-600); font-size:12px; }
    .stat-value { margin-top:8px; font-family:var(--font-heading); font-size:28px; font-weight:700; line-height:1; }
    .stat-icon { display:flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:10px; }
    .stat-icon svg { width:21px; height:21px; }
    .icon-green { background:var(--color-primary-50); color:var(--color-primary-700); }
    .icon-yellow { background:var(--color-warning-bg); color:#91620C; }
    .icon-success { background:var(--color-success-bg); color:var(--color-success); }
    .icon-red { background:var(--color-error-bg); color:var(--color-error); }

    .history-card { padding:0; overflow:hidden; min-height:600px; }
    .history-heading { display:flex; justify-content:space-between; align-items:center; gap:12px; padding:18px 20px; border-bottom:1px solid var(--color-neutral-200); }
    .history-heading h2 { font-family:var(--font-heading); font-size:17px; font-weight:700; }
    .history-heading p { margin-top:3px; color:var(--color-neutral-600); font-size:11px; }
    .btn-export { display:inline-flex; align-items:center; justify-content:center; gap:8px; height:36px; padding:0 13px; border:1px solid var(--color-neutral-200); border-radius:8px; background:white; color:var(--color-neutral-800); font-size:11px; font-weight:600; cursor:pointer; white-space:nowrap; }
    .btn-export svg { width:16px; height:16px; }

    .filter-bar { display:grid; grid-template-columns:minmax(190px,2fr) minmax(115px,1fr) minmax(115px,1fr) minmax(150px,1.5fr) auto; gap:12px; padding:13px 20px; border-bottom:1px solid var(--color-neutral-200); }
    .search-box { display:flex; align-items:center; gap:9px; height:36px; padding:0 11px; border:1px solid var(--color-neutral-200); border-radius:8px; }
    .search-box svg { width:16px; height:16px; color:var(--color-neutral-600); flex-shrink:0; }
    .search-box input { width:100%; border:0; outline:none; background:transparent; color:var(--color-neutral-900); font:inherit; font-size:13px; }
    .filter-control { width:100%; height:36px; padding:0 10px; border:1px solid var(--color-neutral-200); border-radius:8px; background:white; color:var(--color-neutral-800); font:inherit; font-size:13px; outline:none; }
    .btn-reset { height:36px; padding:0 12px; border:1px solid var(--color-neutral-200); border-radius:8px; background:white; color:var(--color-neutral-800); font-size:11px; font-weight:600; cursor:pointer; }

    .table-wrap { width:100%; overflow-x:auto; }
    .izin-table { width:100%; border-collapse:collapse; min-width:850px; }
    .izin-table th { padding:13px 12px; background:var(--color-neutral-100); color:var(--color-neutral-800); text-align:left; font-size:14px; font-weight:700; white-space:nowrap; }
    .izin-table td { padding:13px 12px; border-bottom:1px solid var(--color-neutral-200); color:var(--color-neutral-800); font-size:14px; vertical-align:middle; }
    .izin-table tbody tr:hover { background:#FAFCFA; }
    .izin-table tbody tr:last-child td { border-bottom:0; }
    .schedule-cell { min-width:190px; max-width:230px; line-height:1.5; }
    .reason-cell { min-width:170px; max-width:220px; }
    .status-pill { display:inline-flex; align-items:center; gap:6px; padding:5px 9px; border-radius:20px; font-size:12px; font-weight:700; white-space:nowrap; }
    .status-pill span { width:7px; height:7px; border-radius:50%; }
    .status-approved { background:var(--color-success-bg); color:var(--color-success); }
    .status-approved span { background:var(--color-success); }
    .status-waiting { background:var(--color-warning-bg); color:#91620C; }
    .status-waiting span { background:#C58A16; }
    .status-rejected { background:var(--color-error-bg); color:var(--color-error); }
    .status-rejected span { background:var(--color-error); }
    .btn-detail { display:inline-flex; align-items:center; justify-content:center; height:29px; padding:0 11px; border:1px solid var(--color-neutral-200); border-radius:8px; background:white; color:var(--color-neutral-800); font-size:12px; font-weight:600; cursor:pointer; white-space:nowrap; }
    .empty-state { display:none; padding:35px; color:var(--color-neutral-600); text-align:center; font-size:12px; }

    .modal-backdrop { display:none; position:fixed; inset:0; z-index:100; align-items:center; justify-content:center; padding:20px; background:rgba(10,25,20,.45); }
    .modal-backdrop.show { display:flex; }
    .modal { width:100%; max-width:540px; max-height:90vh; overflow-y:auto; padding:22px; border-radius:14px; background:white; box-shadow:0 15px 50px rgba(0,0,0,.15); }
    .modal-header { display:flex; align-items:center; justify-content:space-between; gap:12px; padding-bottom:14px; margin-bottom:17px; border-bottom:1px solid var(--color-neutral-200); }
    .modal-header h2 { font-family:var(--font-heading); font-size:18px; font-weight:700; }
    .modal-close { width:30px; height:30px; border:0; border-radius:7px; background:var(--color-neutral-100); color:var(--color-neutral-700); font-size:19px; cursor:pointer; }
    .form-stack { display:flex; flex-direction:column; gap:14px; }
    .form-field { display:flex; flex-direction:column; gap:6px; }
    .form-field label { color:var(--color-neutral-800); font-size:13px; font-weight:700; }
    .form-field input, .form-field select, .form-field textarea { width:100%; padding:10px; border:1px solid var(--color-neutral-200); border-radius:8px; background:white; color:var(--color-neutral-900); font:inherit; font-size:13px; outline:none; }
    .form-field input, .form-field select { height:38px; }
    .form-field textarea { min-height:85px; resize:vertical; }
    .form-field input:focus, .form-field select:focus, .form-field textarea:focus { border-color:var(--color-primary-500); }
    .form-help { color:var(--color-neutral-500); font-size:12px; }
    .modal-actions { display:flex; justify-content:flex-end; gap:9px; margin-top:20px; }
    .btn-secondary { height:36px; padding:0 13px; border:1px solid var(--color-neutral-200); border-radius:8px; background:white; color:var(--color-neutral-800); font-size:11px; font-weight:600; cursor:pointer; }

    @media(max-width:1000px) {
        .filter-bar { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .stats-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
    }
    @media(max-width:650px) {
        .izin-title { font-size:22px; }
        .history-heading { align-items:flex-start; flex-direction:column; }
        .filter-bar { grid-template-columns:1fr 1fr; padding:12px; }
        .search-box { grid-column:1/-1; }
        .stats-grid { gap:10px; }
        .stat-card { padding:13px; }
        .stat-value { font-size:24px; }
    }
@endpush

@section('content')
@php
    // Data contoh riwayat pengajuan izin.
    $pengajuan = [
        [
            'id' => 1,
            'tanggal_pengajuan' => '22 Des 2026',
            'tanggal_izin' => '23 Des 2026',
            'jadwal' => 'Informatika (XI B)',
            'alasan' => 'Menghadiri rapat koordinasi MGMP',
            'status' => 'Disetujui',
            'detail' => 'Menghadiri rapat koordinasi MGMP tingkat kabupaten.',
            'catatan_admin' => 'Pengajuan izin disetujui.'
        ],
        [
            'id' => 2,
            'tanggal_pengajuan' => '23 Des 2026',
            'tanggal_izin' => '26 Des 2026',
            'jadwal' => 'Informatika (XI A), Informatika (X B)',
            'alasan' => 'Keperluan keluarga (menghadiri acara keluarga)',
            'status' => 'Menunggu Persetujuan',
            'detail' => 'Izin karena keperluan keluarga yang tidak dapat ditinggalkan.',
            'catatan_admin' => 'Menunggu pemeriksaan admin.'
        ],
        [
            'id' => 3,
            'tanggal_pengajuan' => '10 Des 2026',
            'tanggal_izin' => '12 Des 2026',
            'jadwal' => 'Dasar Pemrograman (XII A)',
            'alasan' => 'Pemeriksaan kesehatan rutin di fasilitas kesehatan',
            'status' => 'Disetujui',
            'detail' => 'Melakukan pemeriksaan kesehatan rutin.',
            'catatan_admin' => 'Pengajuan izin disetujui.'
        ],
        [
            'id' => 4,
            'tanggal_pengajuan' => '03 Des 2026',
            'tanggal_izin' => '04 Des 2026',
            'jadwal' => 'Informatika (X A)',
            'alasan' => 'Mengikuti seminar daring pengembangan kompetensi',
            'status' => 'Ditolak',
            'detail' => 'Mengikuti seminar daring pengembangan kompetensi guru.',
            'catatan_admin' => 'Jadwal kegiatan berbenturan dengan agenda sekolah.'
        ],
    ];

    $total = count($pengajuan);
    $menunggu = collect($pengajuan)->where('status', 'Menunggu Persetujuan')->count();
    $disetujui = collect($pengajuan)->where('status', 'Disetujui')->count();
    $ditolak = collect($pengajuan)->where('status', 'Ditolak')->count();
@endphp

<div class="izin-page">
    <div class="izin-header">
        <div>
            <h1 class="izin-title">Pengajuan Izin</h1>
            <p class="izin-subtitle">Ajukan izin mengajar dan pantau status persetujuan dari admin sekolah.</p>
        </div>

        <div class="header-actions">
            <div class="semester-tag"><span class="semester-dot"></span> Semester Ganjil 2026/2027</div>
            <button type="button" class="btn-primary" id="openApply">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Ajukan Izin
            </button>
        </div>
    </div>

    <div class="stats-grid">
        <div class="card stat-card">
            <div>
                <div class="stat-label">Total Pengajuan</div>
                <div class="stat-value">{{ $total }}</div>
            </div>
            <span class="stat-icon icon-green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="5" y="3" width="14" height="18" rx="2"/>
                    <path d="M9 3V2h6v1M9 9h6M9 13h6M9 17h3"/>
                </svg>
            </span>
        </div>

        <div class="card stat-card">
            <div>
                <div class="stat-label">Menunggu Persetujuan</div>
                <div class="stat-value">{{ $menunggu }}</div>
            </div>
            <span class="stat-icon icon-yellow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>
            </span>
        </div>

        <div class="card stat-card">
            <div>
                <div class="stat-label">Disetujui</div>
                <div class="stat-value">{{ $disetujui }}</div>
            </div>
            <span class="stat-icon icon-success">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="m8 12 3 3 5-6"/>
                </svg>
            </span>
        </div>

        <div class="card stat-card">
            <div>
                <div class="stat-label">Ditolak</div>
                <div class="stat-value">{{ $ditolak }}</div>
            </div>
            <span class="stat-icon icon-red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="m9 9 6 6m0-6-6 6"/>
                </svg>
            </span>
        </div>
    </div>

    <section class="card history-card">
        <div class="history-heading">
            <div>
                <h2>Riwayat Pengajuan Izin</h2>
                <p>Daftar pengajuan izin mengajar Anda pada periode akademik aktif.</p>
            </div>
            <button type="button" class="btn-export" id="exportIzin">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3v12m0 0 4-4m-4 4-4-4"/>
                    <path d="M5 17v3h14v-3"/>
                </svg>
                Unduh Excel
            </button>
        </div>

        <div class="filter-bar">
            <label class="search-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-4-4"/>
                </svg>
                <input type="search" id="searchIzin" placeholder="Cari alasan izin atau mata pelajaran...">
            </label>

            <input type="date" class="filter-control" id="dateFrom" aria-label="Tanggal mulai">
            <input type="date" class="filter-control" id="dateTo" aria-label="Tanggal akhir">

            <select class="filter-control" id="statusFilter">
                <option value="">Semua Status</option>
                <option value="Disetujui">Disetujui</option>
                <option value="Menunggu Persetujuan">Menunggu Persetujuan</option>
                <option value="Ditolak">Ditolak</option>
            </select>

            <button type="button" class="btn-reset" id="resetFilter">Reset</button>
        </div>

        <div class="table-wrap">
            <table class="izin-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Tanggal Izin</th>
                        <th>Jadwal Terdampak</th>
                        <th>Alasan Izin</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="izinTable">
                    @foreach ($pengajuan as $index => $item)
                        @php
                            $statusClass = match($item['status']) {
                                'Disetujui' => 'status-approved',
                                'Ditolak' => 'status-rejected',
                                default => 'status-waiting'
                            };
                        @endphp

                        <tr class="izin-row"
                            data-status="{{ $item['status'] }}"
                            data-search="{{ strtolower($item['alasan'].' '.$item['jadwal']) }}"
                            data-date="{{ $item['tanggal_izin'] }}"
                            data-detail="{{ $item['detail'] }}"
                            data-admin="{{ $item['catatan_admin'] }}"
                            data-reason="{{ $item['alasan'] }}"
                            data-schedule="{{ $item['jadwal'] }}"
                            data-submission="{{ $item['tanggal_pengajuan'] }}">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['tanggal_pengajuan'] }}</td>
                            <td><strong>{{ $item['tanggal_izin'] }}</strong></td>
                            <td class="schedule-cell">{{ $item['jadwal'] }}</td>
                            <td class="reason-cell">{{ $item['alasan'] }}</td>
                            <td>
                                <span class="status-pill {{ $statusClass }}">
                                    <span></span>{{ $item['status'] }}
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn-detail detail-button">Lihat Detail</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="empty-state" id="emptyState">Tidak ada pengajuan izin yang sesuai dengan filter.</div>
        </div>
    </section>
</div>

{{-- Modal Ajukan Izin --}}
<div class="modal-backdrop" id="applyModal">
    <div class="modal">
        <div class="modal-header">
            <h2>Ajukan Izin Mengajar</h2>
            <button type="button" class="modal-close" data-close="applyModal">×</button>
        </div>

        <form id="applyForm">
            <div class="form-stack">
                <div class="form-field">
                    <label for="izinDate">Tanggal Izin <span style="color:var(--color-error)">*</span></label>
                    <input type="date" id="izinDate" required>
                </div>

                <div class="form-field">
                    <label for="izinSchedule">Jadwal yang Terdampak <span style="color:var(--color-error)">*</span></label>
                    <select id="izinSchedule" required>
                        <option value="">Pilih jadwal mengajar</option>
                        <option>Informatika — Kelas X A</option>
                        <option>Informatika — Kelas X B</option>
                        <option>Informatika — Kelas XI A</option>
                        <option>Informatika — Kelas XI B</option>
                        <option>Dasar Pemrograman — Kelas XII A</option>
                    </select>
                    <span class="form-help">Pilih jadwal yang tidak dapat Anda hadiri.</span>
                </div>

                <div class="form-field">
                    <label for="izinReason">Alasan Izin <span style="color:var(--color-error)">*</span></label>
                    <select id="izinReason" required>
                        <option value="">Pilih alasan izin</option>
                        <option>Keperluan keluarga</option>
                        <option>Sakit / pemeriksaan kesehatan</option>
                        <option>Tugas kedinasan</option>
                        <option>Kegiatan pengembangan kompetensi</option>
                        <option>Keperluan mendesak lainnya</option>
                    </select>
                </div>

                <div class="form-field">
                    <label for="izinDescription">Keterangan Tambahan <span style="color:var(--color-error)">*</span></label>
                    <textarea id="izinDescription" placeholder="Jelaskan alasan pengajuan izin secara lengkap..." required></textarea>
                </div>

                <div class="form-field">
                    <label for="izinAttachment">Dokumen Pendukung (Opsional)</label>
                    <input type="file" id="izinAttachment" accept=".pdf,.jpg,.jpeg,.png">
                    <span class="form-help">Format PDF, JPG, atau PNG.</span>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-secondary" data-close="applyModal">Batal</button>
                <button type="submit" class="btn-primary">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Detail --}}
<div class="modal-backdrop" id="detailModal">
    <div class="modal">
        <div class="modal-header">
            <h2>Detail Pengajuan Izin</h2>
            <button type="button" class="modal-close" data-close="detailModal">×</button>
        </div>

        <div class="form-stack">
            <div class="form-field">
                <label>Tanggal Pengajuan</label>
                <div id="detailSubmission">-</div>
            </div>
            <div class="form-field">
                <label>Tanggal Izin</label>
                <div id="detailDate">-</div>
            </div>
            <div class="form-field">
                <label>Jadwal Terdampak</label>
                <div id="detailSchedule">-</div>
            </div>
            <div class="form-field">
                <label>Alasan Izin</label>
                <div id="detailReason">-</div>
            </div>
            <div class="form-field">
                <label>Keterangan</label>
                <div id="detailDescription">-</div>
            </div>
            <div class="form-field">
                <label>Status Pengajuan</label>
                <div id="detailStatus">-</div>
            </div>
            <div class="form-field">
                <label>Catatan Admin</label>
                <div id="detailAdmin">-</div>
            </div>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn-secondary" data-close="detailModal">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = Array.from(document.querySelectorAll('.izin-row'));
    const search = document.getElementById('searchIzin');
    const dateFrom = document.getElementById('dateFrom');
    const dateTo = document.getElementById('dateTo');
    const status = document.getElementById('statusFilter');
    const emptyState = document.getElementById('emptyState');

    function parseDate(value) {
        const months = {
            Jan: '01', Feb: '02', Mar: '03', Apr: '04', Mei: '05', Jun: '06',
            Jul: '07', Agu: '08', Sep: '09', Okt: '10', Nov: '11', Des: '12'
        };
        const parts = String(value || '').trim().split(' ');
        if (parts.length !== 3 || !months[parts[1]] || !/^\d{4}$/.test(parts[2]) || !/^\d{1,2}$/.test(parts[0])) return '';
        return `${parts[2]}-${months[parts[1]]}-${parts[0].padStart(2, '0')}`;
    }

    function filterRows() {
        const keyword = search ? search.value.toLowerCase().trim() : '';
        const from = dateFrom ? dateFrom.value : '';
        const to = dateTo ? dateTo.value : '';
        const selectedStatus = status ? status.value : '';
        const invalidRange = Boolean(from && to && from > to);
        let visible = 0;

        rows.forEach(row => {
            const date = parseDate(row.dataset.date);
            const matchesSearch = (row.dataset.search || '').includes(keyword);
            const matchesStatus = !selectedStatus || row.dataset.status === selectedStatus;
            const matchesFrom = !from || (date && date >= from);
            const matchesTo = !to || (date && date <= to);
            const matches = !invalidRange && matchesSearch && matchesStatus && matchesFrom && matchesTo;
            row.style.display = matches ? '' : 'none';
            if (matches) visible++;
        });
        if (emptyState) emptyState.style.display = visible ? 'none' : 'block';
    }

    [search, dateFrom, dateTo, status].filter(Boolean).forEach(input => {
        input.addEventListener('input', filterRows);
        input.addEventListener('change', filterRows);
    });

    const resetButton = document.getElementById('resetFilter');
    if (resetButton) resetButton.addEventListener('click', function () {
        [search, dateFrom, dateTo, status].filter(Boolean).forEach(input => { input.value = ''; });
        filterRows();
    });

    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) modal.classList.add('show');
    }
    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) modal.classList.remove('show');
    }

    const openApply = document.getElementById('openApply');
    if (openApply) openApply.addEventListener('click', () => openModal('applyModal'));

    document.querySelectorAll('[data-close]').forEach(button => {
        button.addEventListener('click', () => closeModal(button.dataset.close));
    });
    document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
        backdrop.addEventListener('click', function (event) {
            if (event.target === backdrop) closeModal(backdrop.id);
        });
    });

    document.querySelectorAll('.detail-button').forEach(button => {
        button.addEventListener('click', function () {
            const row = this.closest('tr');
            if (!row) return;
            const values = {
                detailSubmission: row.dataset.submission,
                detailDate: row.dataset.date,
                detailSchedule: row.dataset.schedule,
                detailReason: row.dataset.reason,
                detailDescription: row.dataset.detail,
                detailAdmin: row.dataset.admin
            };
            Object.entries(values).forEach(([id, value]) => {
                const element = document.getElementById(id);
                if (element) element.textContent = value || '-';
            });
            const detailStatus = document.getElementById('detailStatus');
            if (detailStatus) {
                const statusLabel = document.createElement('span');
                statusLabel.textContent = row.dataset.status || '-';
                statusLabel.className = 'status-pill ' + (
                    row.dataset.status === 'Disetujui' ? 'status-approved' :
                    row.dataset.status === 'Ditolak' ? 'status-rejected' : 'status-waiting'
                );
                detailStatus.replaceChildren(statusLabel);
            }
            openModal('detailModal');
        });
    });

    const applyForm = document.getElementById('applyForm');
    if (applyForm) applyForm.addEventListener('submit', function (event) {
        event.preventDefault();
        if (!this.reportValidity()) return;
        alert('Form pengajuan sudah terisi. Pengiriman permanen perlu dihubungkan ke controller dan database Laravel.');
        closeModal('applyModal');
        this.reset();
    });

    const exportButton = document.getElementById('exportIzin');
    if (exportButton) exportButton.addEventListener('click', function () {
        const headers = ['No', 'Tanggal Pengajuan', 'Tanggal Izin', 'Jadwal Terdampak', 'Alasan Izin', 'Status'];
        const visibleRows = rows.filter(row => row.style.display !== 'none');
        const data = visibleRows.map((row, index) => [
            index + 1, row.dataset.submission, row.dataset.date,
            row.dataset.schedule, row.dataset.reason, row.dataset.status
        ]);
        const escapeCsv = value => `"${String(value ?? '').replace(/"/g, '""')}"`;
        const csv = [headers, ...data].map(row => row.map(escapeCsv).join(';')).join('\n');
        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'riwayat-pengajuan-izin.csv';
        document.body.appendChild(link);
        link.click();
        link.remove();
        window.setTimeout(() => URL.revokeObjectURL(url), 1000);
    });

    filterRows();
});
</script>
@endpush