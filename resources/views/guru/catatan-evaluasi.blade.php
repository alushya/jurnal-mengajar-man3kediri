@extends('layouts.guru', ['activeMenu' => 'evaluasi'])

@section('title', 'Catatan Evaluasi')
@section('breadcrumb', 'Catatan Evaluasi')

@push('styles')
    .evaluation-page { display:flex; flex-direction:column; gap:20px; padding-bottom:25px; }
    .evaluation-header { display:flex; justify-content:space-between; align-items:flex-start; gap:15px; flex-wrap:wrap; }
    .evaluation-title { font-family:var(--font-heading); font-size:26px; font-weight:700; }
    .evaluation-subtitle { margin-top:5px; color:var(--color-neutral-600); font-size:13px; }
    .semester-tag { display:flex; align-items:center; gap:8px; padding:9px 13px; border:1px solid var(--color-neutral-200); border-radius:8px; background:var(--color-primary-50); color:var(--color-primary-700); font-size:12px; font-weight:600; white-space:nowrap; }
    .semester-dot { width:8px; height:8px; border-radius:50%; background:var(--color-success); }

    .stats-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; }
    .stat-card { display:flex; justify-content:space-between; align-items:flex-start; min-height:92px; padding:17px; }
    .stat-label { color:var(--color-neutral-600); font-size:12px; }
    .stat-value { margin-top:8px; font-family:var(--font-heading); font-size:28px; font-weight:700; line-height:1; }
    .stat-icon { display:flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:10px; }
    .stat-icon svg { width:21px; height:21px; }
    .icon-green { background:var(--color-primary-50); color:var(--color-primary-700); }
    .icon-blue { background:var(--color-info-bg); color:var(--color-info); }
    .icon-yellow { background:var(--color-warning-bg); color:#91620C; }

    .history-card { padding:0; overflow:hidden; min-height:600px; }
    .history-heading { display:flex; justify-content:space-between; align-items:center; gap:12px; padding:18px 20px; border-bottom:1px solid var(--color-neutral-200); }
    .history-heading h2 { font-family:var(--font-heading); font-size:18px; font-weight:700; }
    .history-heading p { margin-top:3px; color:var(--color-neutral-600); font-size:11px; }
    .btn-export { display:inline-flex; align-items:center; justify-content:center; gap:8px; height:36px; padding:0 13px; border:1px solid var(--color-neutral-200); border-radius:8px; background:white; color:var(--color-neutral-800); font-size:11px; font-weight:600; cursor:pointer; white-space:nowrap; }
    .btn-export svg { width:16px; height:16px; }

    .filter-area { padding:12px 20px; border-bottom:1px solid var(--color-neutral-200); }
    .filter-top { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:12px; }
    .search-box { display:flex; align-items:center; gap:9px; width:min(100%,450px); height:36px; padding:0 11px; border:1px solid var(--color-neutral-200); border-radius:8px; }
    .search-box svg { width:16px; height:16px; color:var(--color-neutral-600); flex-shrink:0; }
    .search-box input { width:100%; border:0; outline:none; background:transparent; color:var(--color-neutral-900); font:inherit; font-size:13px; }
    .filter-right { display:flex; align-items:center; gap:10px; }
    .showing-text { color:var(--color-neutral-600); font-size:12px; white-space:nowrap; }
    .btn-reset { display:inline-flex; align-items:center; gap:6px; height:34px; padding:0 11px; border:1px solid var(--color-neutral-200); border-radius:8px; background:white; color:var(--color-neutral-800); font-size:11px; font-weight:600; cursor:pointer; white-space:nowrap; }
    .btn-reset svg { width:14px; height:14px; }
    .filter-selects { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:12px; }
    .filter-selects input, .filter-selects select { width:100%; height:35px; padding:0 10px; border:1px solid var(--color-neutral-200); border-radius:8px; background:white; color:var(--color-neutral-800); font:inherit; font-size:13px; outline:none; }

    .table-wrap { width:100%; overflow-x:auto; }
    .evaluation-table { width:100%; border-collapse:collapse; min-width:950px; }
    .evaluation-table th { padding:13px 12px; background:var(--color-neutral-100); color:var(--color-neutral-800); text-align:left; font-size:14px; font-weight:700; white-space:nowrap; }
    .evaluation-table td { padding:14px 12px; border-bottom:1px solid var(--color-neutral-200); color:var(--color-neutral-800); font-size:14px; vertical-align:middle; }
    .evaluation-table tbody tr:hover { background:#FAFCFA; }
    .evaluation-table tbody tr:last-child td { border-bottom:0; }
    .material-cell { min-width:210px; max-width:240px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .status-pill { display:inline-flex; align-items:center; gap:6px; padding:5px 9px; border-radius:20px; font-size:12px; font-weight:700; white-space:nowrap; }
    .status-pill span { width:7px; height:7px; border-radius:50%; }
    .status-unread { background:var(--color-warning-bg); color:#91620C; }
    .status-unread span { background:#C58A16; }
    .status-read { background:var(--color-success-bg); color:var(--color-success); }
    .status-read span { background:var(--color-success); }
    .btn-detail { display:inline-flex; align-items:center; justify-content:center; height:32px; padding:0 11px; border:1px solid var(--color-neutral-200); border-radius:8px; background:white; color:var(--color-neutral-800); font-size:12px; font-weight:600; cursor:pointer; white-space:nowrap; }
    .empty-state { display:none; padding:35px; color:var(--color-neutral-600); text-align:center; font-size:12px; }

    .modal-backdrop { display:none; position:fixed; inset:0; z-index:100; align-items:center; justify-content:center; padding:20px; background:rgba(10,25,20,.45); }
    .modal-backdrop.show { display:flex; }
    .modal { width:100%; max-width:560px; max-height:90vh; overflow-y:auto; padding:22px; border-radius:14px; background:white; box-shadow:0 15px 50px rgba(0,0,0,.15); }
    .modal-header { display:flex; align-items:center; justify-content:space-between; gap:12px; padding-bottom:14px; margin-bottom:17px; border-bottom:1px solid var(--color-neutral-200); }
    .modal-header h2 { font-family:var(--font-heading); font-size:18px; font-weight:700; }
    .modal-close { width:30px; height:30px; border:0; border-radius:7px; background:var(--color-neutral-100); color:var(--color-neutral-700); font-size:19px; cursor:pointer; }
    .detail-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; }
    .detail-item { display:flex; flex-direction:column; gap:5px; min-width:0; }
    .detail-item.full { grid-column:1/-1; }
    .detail-label { color:var(--color-neutral-500); font-size:12px; }
    .detail-value { color:var(--color-neutral-900); font-size:12px; font-weight:600; line-height:1.6; }
    .feedback-box { padding:13px; border:1px solid var(--color-neutral-200); border-radius:8px; background:#FAFBFA; color:var(--color-neutral-800); font-size:14px; line-height:1.7; }
    .modal-footer { display:flex; justify-content:flex-end; margin-top:20px; }
    .btn-close { height:36px; padding:0 14px; border:1px solid var(--color-neutral-200); border-radius:8px; background:white; color:var(--color-neutral-800); font-size:11px; font-weight:600; cursor:pointer; }

    @media(max-width:1000px) {
        .filter-selects { grid-template-columns:repeat(3,minmax(0,1fr)); }
    }
    @media(max-width:700px) {
        .evaluation-title { font-size:22px; }
        .stats-grid { gap:10px; }
        .stat-card { padding:13px; }
        .stat-value { font-size:24px; }
        .filter-top { align-items:stretch; flex-direction:column; }
        .search-box { width:100%; }
        .filter-right { justify-content:space-between; }
        .filter-selects { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .detail-grid { grid-template-columns:1fr; }
        .detail-item.full { grid-column:auto; }
    }
@endpush

@section('content')
@php
    // Data contoh catatan evaluasi dari admin.
    $evaluasi = [
        [
            'tanggal_jurnal' => '22 Des 2026',
            'tanggal_evaluasi' => '22 Des 2026',
            'mapel' => 'Dasar Pemrograman',
            'kelas' => 'XII A',
            'materi' => 'Implementasi Array & Pengolahan Data',
            'status' => 'Belum Dibaca',
            'catatan' => 'Materi sudah sesuai dengan tujuan pembelajaran. Ke depannya, tambahkan latihan praktik agar siswa lebih memahami penerapan array.',
            'admin' => 'Admin Akademik'
        ],
        [
            'tanggal_jurnal' => '21 Des 2026',
            'tanggal_evaluasi' => '21 Des 2026',
            'mapel' => 'Informatika',
            'kelas' => 'XI A',
            'materi' => 'Algoritma Pemrograman & Struktur Percabangan',
            'status' => 'Belum Dibaca',
            'catatan' => 'Kegiatan pembelajaran sudah berjalan dengan baik. Dokumentasi aktivitas siswa dapat dilengkapi untuk evaluasi berikutnya.',
            'admin' => 'Admin Akademik'
        ],
        [
            'tanggal_jurnal' => '16 Des 2026',
            'tanggal_evaluasi' => '17 Des 2026',
            'mapel' => 'Informatika',
            'kelas' => 'X B',
            'materi' => 'Sistem Bilangan Biner & Desimal',
            'status' => 'Sudah Dibaca',
            'catatan' => 'Penjelasan materi sudah baik. Pertahankan metode diskusi dan latihan soal agar pemahaman siswa semakin kuat.',
            'admin' => 'Admin Akademik'
        ],
        [
            'tanggal_jurnal' => '14 Des 2026',
            'tanggal_evaluasi' => '15 Des 2026',
            'mapel' => 'Informatika',
            'kelas' => 'XI A',
            'materi' => 'Pengenalan Flowchart & Pseudocode',
            'status' => 'Sudah Dibaca',
            'catatan' => 'Alur pembelajaran telah tersusun secara sistematis. Contoh kasus nyata dapat ditambahkan agar materi lebih kontekstual.',
            'admin' => 'Admin Akademik'
        ],
        [
            'tanggal_jurnal' => '09 Des 2026',
            'tanggal_evaluasi' => '10 Des 2026',
            'mapel' => 'Informatika',
            'kelas' => 'X A',
            'materi' => 'Dampak Sosial Informatika & Etika Digital',
            'status' => 'Sudah Dibaca',
            'catatan' => 'Diskusi berjalan interaktif. Berikan kesempatan kepada lebih banyak siswa untuk menyampaikan pendapat.',
            'admin' => 'Admin Akademik'
        ],
    ];

    $total = count($evaluasi);
    $belumDibaca = collect($evaluasi)->where('status', 'Belum Dibaca')->count();
    $sudahDibaca = collect($evaluasi)->where('status', 'Sudah Dibaca')->count();
@endphp

<div class="evaluation-page">
    <div class="evaluation-header">
        <div>
            <h1 class="evaluation-title">Catatan Evaluasi</h1>
            <p class="evaluation-subtitle">Lihat masukan dan evaluasi dari admin terhadap jurnal mengajar Anda.</p>
        </div>
        <div class="semester-tag">
            <span class="semester-dot"></span>
            Semester Ganjil 2026/2027
        </div>
    </div>

    <div class="stats-grid">
        <div class="card stat-card">
            <div>
                <div class="stat-label">Total Jurnal Dievaluasi</div>
                <div class="stat-value">{{ $total }}</div>
            </div>
            <span class="stat-icon icon-green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6M8 15l2 2 5-5"/>
                </svg>
            </span>
        </div>

        <div class="card stat-card">
            <div>
                <div class="stat-label">Catatan Evaluasi</div>
                <div class="stat-value">{{ $total }}</div>
            </div>
            <span class="stat-icon icon-blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 9 9 0 0 1-4-.9L3 21l1.9-5.5a9 9 0 0 1-.9-4A8.5 8.5 0 0 1 12.5 3H13a8.5 8.5 0 0 1 8 8z"/>
                </svg>
            </span>
        </div>

        <div class="card stat-card">
            <div>
                <div class="stat-label">Belum Dibaca</div>
                <div class="stat-value">{{ $belumDibaca }}</div>
            </div>
            <span class="stat-icon icon-yellow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="m3 7 9 6 9-6"/>
                </svg>
            </span>
        </div>
    </div>

    <section class="card history-card">
        <div class="history-heading">
            <div>
                <h2>Riwayat Catatan Evaluasi</h2>
                <p>Hanya menampilkan jurnal Anda yang memiliki catatan evaluasi resmi dari admin.</p>
            </div>
            <button type="button" class="btn-export" id="exportEvaluation">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3v12m0 0 4-4m-4 4-4-4"/>
                    <path d="M5 17v3h14v-3"/>
                </svg>
                Unduh Excel
            </button>
        </div>

        <div class="filter-area">
            <div class="filter-top">
                <label class="search-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>
                    </svg>
                    <input type="search" id="searchEvaluation" placeholder="Cari mata pelajaran, kelas, atau isi catatan...">
                </label>

                <div class="filter-right">
                    <span class="showing-text" id="showingText">Menampilkan {{ $total }} dari {{ $total }} catatan</span>
                    <button type="button" class="btn-reset" id="resetEvaluation">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                            <path d="M3 3v5h5"/>
                        </svg>
                        Reset Filter
                    </button>
                </div>
            </div>

            <div class="filter-selects">
                <input type="date" id="dateFrom" aria-label="Tanggal mulai">
                <input type="date" id="dateTo" aria-label="Tanggal akhir">

                <select id="classFilter">
                    <option value="">Semua Kelas</option>
                    @foreach (collect($evaluasi)->pluck('kelas')->unique() as $kelas)
                        <option value="{{ $kelas }}">{{ $kelas }}</option>
                    @endforeach
                </select>

                <select id="subjectFilter">
                    <option value="">Semua Mata Pelajaran</option>
                    @foreach (collect($evaluasi)->pluck('mapel')->unique() as $mapel)
                        <option value="{{ $mapel }}">{{ $mapel }}</option>
                    @endforeach
                </select>

                <select id="statusFilter">
                    <option value="">Semua Status</option>
                    <option value="Belum Dibaca">Belum Dibaca</option>
                    <option value="Sudah Dibaca">Sudah Dibaca</option>
                </select>
            </div>
        </div>

        <div class="table-wrap">
            <table class="evaluation-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal Jurnal</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Materi Pokok</th>
                        <th>Tanggal Evaluasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="evaluationTable">
                    @foreach ($evaluasi as $index => $item)
                        @php
                            $statusClass = $item['status'] === 'Sudah Dibaca' ? 'status-read' : 'status-unread';
                            $searchText = strtolower($item['mapel'].' '.$item['kelas'].' '.$item['materi'].' '.$item['catatan']);
                        @endphp

                        <tr class="evaluation-row"
                            data-search="{{ $searchText }}"
                            data-class="{{ $item['kelas'] }}"
                            data-subject="{{ $item['mapel'] }}"
                            data-status="{{ $item['status'] }}"
                            data-date="{{ $item['tanggal_evaluasi'] }}"
                            data-journal-date="{{ $item['tanggal_jurnal'] }}"
                            data-material="{{ $item['materi'] }}"
                            data-note="{{ $item['catatan'] }}"
                            data-admin="{{ $item['admin'] }}">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['tanggal_jurnal'] }}</td>
                            <td>{{ $item['mapel'] }}</td>
                            <td>{{ $item['kelas'] }}</td>
                            <td class="material-cell" title="{{ $item['materi'] }}">{{ $item['materi'] }}</td>
                            <td>{{ $item['tanggal_evaluasi'] }}</td>
                            <td>
                                <span class="status-pill {{ $statusClass }}">
                                    <span></span>{{ $item['status'] }}
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn-detail detail-button">Lihat Catatan</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="empty-state" id="emptyEvaluation">
                Tidak ada catatan evaluasi yang sesuai dengan filter.
            </div>
        </div>
    </section>
</div>

{{-- Modal detail evaluasi --}}
<div class="modal-backdrop" id="evaluationModal">
    <div class="modal">
        <div class="modal-header">
            <h2>Detail Catatan Evaluasi</h2>
            <button type="button" class="modal-close" data-close-modal>×</button>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">Tanggal Jurnal</span>
                <span class="detail-value" id="detailJournalDate">-</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Tanggal Evaluasi</span>
                <span class="detail-value" id="detailEvaluationDate">-</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Mata Pelajaran</span>
                <span class="detail-value" id="detailSubject">-</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Kelas</span>
                <span class="detail-value" id="detailClass">-</span>
            </div>
            <div class="detail-item full">
                <span class="detail-label">Materi Pokok</span>
                <span class="detail-value" id="detailMaterial">-</span>
            </div>
            <div class="detail-item full">
                <span class="detail-label">Evaluator</span>
                <span class="detail-value" id="detailAdmin">-</span>
            </div>
            <div class="detail-item full">
                <span class="detail-label">Catatan dari Admin</span>
                <div class="feedback-box" id="detailNote">-</div>
            </div>
            <div class="detail-item">
                <span class="detail-label">Status</span>
                <span class="detail-value" id="detailStatus">-</span>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-close" data-close-modal>Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = Array.from(document.querySelectorAll('.evaluation-row'));
    const search = document.getElementById('searchEvaluation');
    const dateFrom = document.getElementById('dateFrom');
    const dateTo = document.getElementById('dateTo');
    const classFilter = document.getElementById('classFilter');
    const subjectFilter = document.getElementById('subjectFilter');
    const statusFilter = document.getElementById('statusFilter');
    const showingText = document.getElementById('showingText');
    const emptyState = document.getElementById('emptyEvaluation');
    const modal = document.getElementById('evaluationModal');

    function parseDate(value) {
        const months = { Jan:'01', Feb:'02', Mar:'03', Apr:'04', Mei:'05', Jun:'06', Jul:'07', Agu:'08', Sep:'09', Okt:'10', Nov:'11', Des:'12' };
        const parts = String(value || '').trim().split(/\s+/);
        if (parts.length !== 3 || !months[parts[1]]) return '';
        return `${parts[2]}-${months[parts[1]]}-${parts[0].padStart(2, '0')}`;
    }

    function filterRows() {
        const keyword = (search?.value || '').toLowerCase().trim();
        const invalidRange = Boolean(dateFrom?.value && dateTo?.value && dateFrom.value > dateTo.value);
        let visible = 0;
        rows.forEach(row => {
            const date = parseDate(row.dataset.date);
            const matches = !invalidRange &&
                (row.dataset.search || '').includes(keyword) &&
                (!classFilter?.value || row.dataset.class === classFilter.value) &&
                (!subjectFilter?.value || row.dataset.subject === subjectFilter.value) &&
                (!statusFilter?.value || row.dataset.status === statusFilter.value) &&
                (!dateFrom?.value || (date && date >= dateFrom.value)) &&
                (!dateTo?.value || (date && date <= dateTo.value));
            row.style.display = matches ? '' : 'none';
            if (matches) visible++;
        });
        if (showingText) showingText.textContent = `Menampilkan ${visible} dari ${rows.length} catatan`;
        if (emptyState) emptyState.style.display = visible ? 'none' : 'block';
    }

    [search, dateFrom, dateTo, classFilter, subjectFilter, statusFilter].filter(Boolean).forEach(input => {
        input.addEventListener('input', filterRows);
        input.addEventListener('change', filterRows);
    });

    document.getElementById('resetEvaluation')?.addEventListener('click', function () {
        [search, dateFrom, dateTo, classFilter, subjectFilter, statusFilter].filter(Boolean).forEach(input => input.value = '');
        filterRows();
    });

    function closeModal() { modal?.classList.remove('show'); }
    document.querySelectorAll('[data-close-modal]').forEach(button => button.addEventListener('click', closeModal));
    modal?.addEventListener('click', event => { if (event.target === modal) closeModal(); });

    document.querySelectorAll('.detail-button').forEach(button => {
        button.addEventListener('click', function () {
            const row = this.closest('tr');
            if (!row || !modal) return;
            const values = {
                detailJournalDate: row.dataset.journalDate,
                detailEvaluationDate: row.dataset.date,
                detailSubject: row.dataset.subject,
                detailClass: row.dataset.class,
                detailMaterial: row.dataset.material,
                detailAdmin: row.dataset.admin,
                detailNote: row.dataset.note
            };
            Object.entries(values).forEach(([id, value]) => {
                const element = document.getElementById(id);
                if (element) element.textContent = value || '-';
            });
            const statusElement = document.getElementById('detailStatus');
            if (statusElement) {
                const statusBadge = document.createElement('span');
                statusBadge.textContent = row.dataset.status || '-';
                statusBadge.className = 'status-pill ' + (row.dataset.status === 'Sudah Dibaca' ? 'status-read' : 'status-unread');
                statusElement.replaceChildren(statusBadge);
            }
            modal.classList.add('show');

            // Status dibaca diperbarui pada tampilan halaman ini.
            if (row.dataset.status === 'Belum Dibaca') {
                row.dataset.status = 'Sudah Dibaca';
                const badge = row.querySelector('.status-pill');
                if (badge) {
                    badge.className = 'status-pill status-read';
                    badge.replaceChildren(Object.assign(document.createElement('span'), {}), document.createTextNode('Sudah Dibaca'));
                }
                const detailBadge = statusElement?.querySelector('.status-pill');
                if (detailBadge) detailBadge.className = 'status-pill status-read';
                const remaining = rows.filter(item => item.dataset.status === 'Belum Dibaca').length;
                const unreadValue = document.querySelector('.stats-grid .stat-card:last-child .stat-value');
                if (unreadValue) unreadValue.textContent = remaining;
                filterRows();
            }
        });
    });

    document.getElementById('exportEvaluation')?.addEventListener('click', function () {
        const headers = ['No', 'Tanggal Jurnal', 'Mata Pelajaran', 'Kelas', 'Materi Pokok', 'Tanggal Evaluasi', 'Status', 'Catatan Evaluasi'];
        const visibleRows = rows.filter(row => row.style.display !== 'none');
        const data = visibleRows.map((row, index) => [index + 1, row.dataset.journalDate, row.dataset.subject, row.dataset.class, row.dataset.material, row.dataset.date, row.dataset.status, row.dataset.note]);
        const escapeCsv = value => `"${String(value ?? '').replace(/"/g, '""')}"`;
        const csv = [headers, ...data].map(row => row.map(escapeCsv).join(';')).join('\n');
        const blob = new Blob(['\uFEFF' + csv], { type:'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'catatan-evaluasi.csv';
        document.body.appendChild(link);
        link.click();
        link.remove();
        window.setTimeout(() => URL.revokeObjectURL(url), 1000);
    });

    filterRows();
});
</script>
@endpush