@extends('layouts.admin', ['activeMenu' => 'periode-akademik'])

@section('title', 'Periode Akademik')
@section('breadcrumb_parent', 'Data Master')
@section('breadcrumb', 'Periode Akademik')

@push('styles')
    .page-header { display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
    .page-title { font-family: var(--font-heading); font-size: 28px; font-weight: 700; line-height: 1.2; letter-spacing: -0.02em; color: var(--color-neutral-950); }
    .page-subtitle { margin-top: 4px; font-size: 13.5px; color: var(--color-neutral-600); line-height: 1.45; }

    .info-chip { display: inline-flex; align-items: center; gap: 8px; height: 38px; padding: 0 15px; border-radius: 8px; font-size: 13px; font-weight: 600; white-space: nowrap; background: var(--color-primary-50); border: 1px solid var(--color-primary-600); color: var(--color-primary-700); }
    .info-chip__dot { width: 7px; height: 7px; border-radius: 9999px; background: var(--color-success); flex-shrink: 0; }

    .card-head { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .card-title-group { display: flex; align-items: baseline; gap: 12px; flex-wrap: wrap; }
    .card-title { font-family: var(--font-heading); font-size: 20px; font-weight: 700; line-height: 1.25; letter-spacing: -0.015em; color: var(--color-neutral-950); }
    .count-label { font-size: 13px; color: var(--color-neutral-600); white-space: nowrap; }
    .card-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

    .filter-bar-4 { margin-top: 18px; display: grid; grid-template-columns: minmax(220px, 1.9fr) minmax(160px, 0.95fr) minmax(145px, 0.85fr) auto; gap: 12px; align-items: center; }
    .control-wrap { position: relative; display: flex; align-items: center; }
    .control-icon { position: absolute; left: 12px; width: 15px; height: 15px; color: var(--color-neutral-400); pointer-events: none; }
    .control { width: 100%; height: 40px; padding: 0 12px; border-radius: var(--radius-control); border: 1px solid var(--color-neutral-200); background: var(--color-white); color: var(--color-neutral-950); font-size: 13.5px; outline: none; transition: border-color 150ms ease, box-shadow 150ms ease; }
    .control--search { padding-left: 36px; }
    .control::placeholder { color: var(--color-neutral-400); }
    .control:hover { border-color: #CBD5CE; }
    .control:focus { border-color: var(--color-primary-600); box-shadow: 0 0 0 3px rgba(33, 132, 86, 0.12); }

    .table-scroll { width: 100%; overflow-x: auto; margin-top: 20px; }
    .data-table { width: 100%; border-collapse: collapse; min-width: 820px; }
    .data-table thead th { padding: 12px 14px; text-align: left; font-size: 12.5px; font-weight: 600; color: var(--color-neutral-600); background: #F6F8F7; border-top: 1px solid var(--color-neutral-200); border-bottom: 1px solid var(--color-neutral-200); white-space: nowrap; }
    .data-table thead th:first-child { border-top-left-radius: 8px; }
    .data-table thead th:last-child { border-top-right-radius: 8px; }
    .data-table tbody td { padding: 15px 14px; border-bottom: 1px solid #EDF1EE; font-size: 13.5px; color: var(--color-neutral-800); vertical-align: middle; }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .data-table tbody tr:hover td { background: #FAFBFB; }

    .cell-strong { font-weight: 600; color: var(--color-neutral-950); }
    .th-right, .td-right { text-align: right !important; white-space: nowrap; }
    .row-actions { display: inline-flex; align-items: center; gap: 7px; justify-content: flex-end; }
    .empty-row td { text-align: center; padding: 32px 14px !important; color: var(--color-neutral-600); font-size: 13px; }

    .table-footer { margin-top: 16px; padding-top: 14px; border-top: 1px solid #EDF1EE; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; font-size: 12.5px; color: var(--color-neutral-600); }
    .page-size { display: inline-flex; align-items: center; gap: 8px; }
    .page-size__box { display: inline-flex; align-items: center; justify-content: center; height: 28px; min-width: 34px; padding: 0 8px; border: 1px solid var(--color-neutral-200); border-radius: 6px; color: var(--color-neutral-950); font-weight: 600; background: var(--color-white); }
    .pagination { display: flex; align-items: center; gap: 6px; }
    .page-btn { height: 30px; min-width: 30px; padding: 0 10px; border-radius: 7px; border: 1px solid var(--color-neutral-200); background: var(--color-white); color: var(--color-neutral-800); font-size: 12.5px; font-weight: 500; cursor: pointer; }
    .page-btn:hover { background: var(--color-neutral-100); }
    .page-btn--active { background: var(--color-primary-700); border-color: var(--color-primary-700); color: #FFFFFF; font-weight: 600; }
    .page-btn--active:hover { background: #135A3A; }

    .modal-wide { max-width: 520px; }
    .detail-list { display: grid; grid-template-columns: 140px 1fr; gap: 10px 14px; font-size: 13.5px; }
    .detail-list dt { color: var(--color-neutral-600); font-weight: 500; }
    .detail-list dd { color: var(--color-neutral-950); font-weight: 500; }

    .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .form-field { display: flex; flex-direction: column; gap: 6px; }
    .form-field--full { grid-column: 1 / -1; }
    .form-label { font-size: 12.5px; font-weight: 600; color: var(--color-neutral-800); }

    @media (max-width: 1100px) { .filter-bar-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 720px) { .form-grid { grid-template-columns: 1fr; } }
@endpush

@section('content')
    @php
        $periodeList = $periodeList ?? [
            ['id' => 1, 'tahun_ajaran' => '2025/2026', 'semester' => 'Ganjil', 'mulai_iso' => '2025-07-14', 'selesai_iso' => '2025-12-20', 'mulai_label' => '14 Juli 2025', 'selesai_label' => '20 Desember 2025', 'status' => 'Tidak Aktif'],
            ['id' => 2, 'tahun_ajaran' => '2025/2026', 'semester' => 'Genap', 'mulai_iso' => '2026-01-05', 'selesai_iso' => '2026-06-20', 'mulai_label' => '5 Januari 2026', 'selesai_label' => '20 Juni 2026', 'status' => 'Tidak Aktif'],
            ['id' => 3, 'tahun_ajaran' => '2026/2027', 'semester' => 'Ganjil', 'mulai_iso' => '2026-07-13', 'selesai_iso' => '2026-12-19', 'mulai_label' => '13 Juli 2026', 'selesai_label' => '19 Desember 2026', 'status' => 'Aktif'],
            ['id' => 4, 'tahun_ajaran' => '2026/2027', 'semester' => 'Genap', 'mulai_iso' => '2027-01-04', 'selesai_iso' => '2027-06-19', 'mulai_label' => '4 Januari 2027', 'selesai_label' => '19 Juni 2027', 'status' => 'Tidak Aktif'],
        ];
        $aktif = collect($periodeList)->firstWhere('status', 'Aktif');
    @endphp

    <section class="page-header">
        <div>
            <h1 class="page-title">Periode Akademik</h1>
            <p class="page-subtitle">Kelola tahun ajaran dan semester yang digunakan dalam sistem Jurnal Mengajar.</p>
        </div>

        <span class="info-chip">
            <span class="info-chip__dot" aria-hidden="true"></span>
            <span id="active-periode-chip">Periode Aktif: {{ $aktif ? $aktif['tahun_ajaran'] . ' — ' . $aktif['semester'] : 'Belum diatur' }}</span>
        </span>
    </section>

    <section class="card" aria-labelledby="daftar-periode-heading">
        <div class="card-head">
            <div class="card-title-group">
                <h2 id="daftar-periode-heading" class="card-title">Daftar Periode Akademik</h2>
                <span class="count-label" id="pa-count">Menampilkan {{ count($periodeList) }} periode</span>
            </div>

            <div class="card-actions">
                <button type="button" class="btn btn--outline-primary" id="pa-export">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                        <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                        <path d="M8 13h2"/><path d="M14 13h2"/><path d="M8 17h2"/><path d="M14 17h2"/>
                    </svg>
                    <span>Unduh Excel</span>
                </button>
                <button type="button" class="btn btn--primary" id="btn-tambah-periode">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/><path d="M12 5v14"/>
                    </svg>
                    <span>Tambah Periode</span>
                </button>
            </div>
        </div>

        <div class="filter-bar-4">
            <div class="control-wrap">
                <svg class="control-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input id="pa-search" type="search" class="control control--search" placeholder="Cari tahun ajaran atau semester">
            </div>

            <select id="pa-semester" class="control" aria-label="Filter semester">
                <option value="">Semua Semester</option>
                <option value="Ganjil">Ganjil</option>
                <option value="Genap">Genap</option>
            </select>

            <select id="pa-status" class="control" aria-label="Filter status periode">
                <option value="">Semua Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
            </select>

            <button type="button" id="pa-reset" class="btn btn--outline" style="height: 40px;">Reset Filter</button>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 52px;">No.</th>
                        <th>Tahun Ajaran</th>
                        <th>Semester</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Status</th>
                        <th class="th-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="pa-tbody">
                    @foreach ($periodeList as $idx => $p)
                        <tr data-id="{{ $p['id'] }}">
                            <td>{{ $idx + 1 }}</td>
                            <td class="cell-strong">{{ $p['tahun_ajaran'] }}</td>
                            <td class="{{ $p['status'] === 'Aktif' ? 'cell-strong' : '' }}">{{ $p['semester'] }}</td>
                            <td>{{ $p['mulai_label'] }}</td>
                            <td>{{ $p['selesai_label'] }}</td>
                            <td><x-status-badge :status="$p['status']" :dot="true" /></td>
                            <td class="td-right">
                                <div class="row-actions">
                                    <button type="button" class="btn btn--outline btn--sm" data-detail="{{ $p['id'] }}">Lihat Detail</button>
                                    <button type="button" class="btn btn--soft btn--sm" data-edit="{{ $p['id'] }}">Edit</button>
                                    @if ($p['status'] !== 'Aktif')
                                        <button type="button" class="btn btn--primary btn--sm" data-activate="{{ $p['id'] }}">Aktifkan</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div class="page-size">
                <span>Tampilkan</span>
                <span class="page-size__box">10</span>
                <span id="pa-footer-total">dari {{ count($periodeList) }} periode</span>
            </div>
            <div class="pagination" aria-label="Navigasi halaman">
                <button type="button" class="page-btn" data-soon="Halaman sebelumnya">Sebelumnya</button>
                <button type="button" class="page-btn page-btn--active">1</button>
                <button type="button" class="page-btn" data-soon="Halaman berikutnya">Berikutnya</button>
            </div>
        </div>
    </section>

    {{-- Modal Detail --}}
    <div id="detail-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="detail-title">
        <div class="modal modal-wide">
            <div class="modal__head">
                <h3 id="detail-title" class="modal__title">Detail Periode Akademik</h3>
                <button type="button" class="modal__close" data-close-modal="detail-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="modal__body">
                <dl class="detail-list">
                    <dt>Tahun Ajaran</dt><dd id="md-ta">-</dd>
                    <dt>Semester</dt><dd id="md-sem">-</dd>
                    <dt>Tanggal Mulai</dt><dd id="md-mulai">-</dd>
                    <dt>Tanggal Selesai</dt><dd id="md-selesai">-</dd>
                    <dt>Status</dt><dd id="md-status">-</dd>
                </dl>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" data-close-modal="detail-modal">Tutup</button>
                <button type="button" class="btn btn--primary" id="md-edit-btn">Edit Data</button>
            </div>
        </div>
    </div>

    {{-- Modal Tambah / Edit --}}
    <div id="form-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="form-modal-title">
        <div class="modal modal-wide">
            <div class="modal__head">
                <h3 id="form-modal-title" class="modal__title">Tambah Periode Akademik</h3>
                <button type="button" class="modal__close" data-close-modal="form-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <form id="periode-form">
                <div class="modal__body">
                    <input type="hidden" id="f-id" value="">
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="f-ta" class="form-label">Tahun Ajaran</label>
                            <input id="f-ta" type="text" class="control" placeholder="Contoh: 2027/2028" required>
                        </div>
                        <div class="form-field">
                            <label for="f-sem" class="form-label">Semester</label>
                            <select id="f-sem" class="control">
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="f-mulai" class="form-label">Tanggal Mulai</label>
                            <input id="f-mulai" type="date" class="control" required>
                        </div>
                        <div class="form-field">
                            <label for="f-selesai" class="form-label">Tanggal Selesai</label>
                            <input id="f-selesai" type="date" class="control" required>
                        </div>
                    </div>
                </div>
                <div class="modal__foot">
                    <button type="button" class="btn btn--outline" data-close-modal="form-modal">Batal</button>
                    <button type="submit" class="btn btn--primary" id="f-submit-btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Konfirmasi Aktifkan --}}
    <div id="activate-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="act-title">
        <div class="modal">
            <div class="modal__head">
                <h3 id="act-title" class="modal__title">Aktifkan Periode Akademik?</h3>
                <button type="button" class="modal__close" data-close-modal="activate-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="modal__body">
                <p id="act-desc" style="font-size: 13.5px; line-height: 1.55; color: var(--color-neutral-800);"></p>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" data-close-modal="activate-modal">Batal</button>
                <button type="button" class="btn btn--primary" id="act-confirm">Ya, Aktifkan</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const periodeList = @json($periodeList);
            let nextId = periodeList.reduce((max, item) => Math.max(max, Number(item.id) || 0), 0) + 1;
            let activeDetailId = null;
            let pendingActivateId = null;
            const pageSize = 10;
            let currentPage = 1;

            const bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            function formatIndoDate(iso) {
                if (!/^\d{4}-\d{2}-\d{2}$/.test(iso || '')) return '';
                const [year, month, day] = iso.split('-').map(Number);
                if (month < 1 || month > 12 || day < 1 || day > 31) return '';
                const date = new Date(year, month - 1, day);
                if (date.getFullYear() !== year || date.getMonth() !== month - 1 || date.getDate() !== day) return '';
                return day + ' ' + bulan[month - 1] + ' ' + year;
            }

            function notify(message) {
                if (typeof window.showToast === 'function') window.showToast(message);
                else window.alert(message);
            }

            const searchInput = document.getElementById('pa-search');
            const semSelect = document.getElementById('pa-semester');
            const statusSelect = document.getElementById('pa-status');
            const resetBtn = document.getElementById('pa-reset');
            const tbody = document.getElementById('pa-tbody');
            const countLabel = document.getElementById('pa-count');
            const activeChip = document.getElementById('active-periode-chip');
            const footerTotal = document.getElementById('pa-footer-total');
            const pagination = document.querySelector('.pagination');

            function makeBadge(status) {
                const span = document.createElement('span');
                span.className = 'status-badge ' + (status === 'Aktif' ? 'badge--success' : 'badge--neutral');
                const dot = document.createElement('span'); dot.className = 'status-badge__dot';
                const text = document.createElement('span'); text.textContent = status;
                span.append(dot, text);
                return span;
            }

            function renderTable() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const sem = semSelect?.value || '';
                const status = statusSelect?.value || '';
                const filtered = periodeList.filter(p => {
                    const hay = (String(p.tahun_ajaran || '') + ' ' + String(p.semester || '')).toLowerCase();
                    return (!q || hay.includes(q)) && (!sem || p.semester === sem) && (!status || p.status === status);
                });

                const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
                currentPage = Math.min(Math.max(1, currentPage), totalPages);
                const pageItems = filtered.slice((currentPage - 1) * pageSize, currentPage * pageSize);

                if (tbody) {
                    tbody.innerHTML = '';
                    if (!pageItems.length) {
                        const tr = document.createElement('tr'); tr.className = 'empty-row';
                        const td = document.createElement('td'); td.colSpan = 7;
                        td.textContent = 'Tidak ada periode akademik yang sesuai dengan pencarian atau filter.';
                        tr.appendChild(td); tbody.appendChild(tr);
                    } else {
                        pageItems.forEach((p, idx) => {
                            const tr = document.createElement('tr'); tr.dataset.id = p.id;
                            const tdNo = document.createElement('td'); tdNo.textContent = (currentPage - 1) * pageSize + idx + 1;
                            const tdTa = document.createElement('td'); tdTa.className = 'cell-strong'; tdTa.textContent = p.tahun_ajaran;
                            const tdSem = document.createElement('td'); tdSem.className = p.status === 'Aktif' ? 'cell-strong' : ''; tdSem.textContent = p.semester;
                            const tdM = document.createElement('td'); tdM.textContent = p.mulai_label;
                            const tdS = document.createElement('td'); tdS.textContent = p.selesai_label;
                            const tdSt = document.createElement('td'); tdSt.appendChild(makeBadge(p.status));
                            const tdAksi = document.createElement('td'); tdAksi.className = 'td-right';
                            const wrap = document.createElement('div'); wrap.className = 'row-actions';
                            const bDet = document.createElement('button'); bDet.type = 'button'; bDet.className = 'btn btn--outline btn--sm'; bDet.textContent = 'Lihat Detail';
                            bDet.addEventListener('click', () => openDetail(p.id));
                            const bEdit = document.createElement('button'); bEdit.type = 'button'; bEdit.className = 'btn btn--soft btn--sm'; bEdit.textContent = 'Edit';
                            bEdit.addEventListener('click', () => openForm(p.id));
                            wrap.append(bDet, bEdit);
                            if (p.status !== 'Aktif') {
                                const bAct = document.createElement('button'); bAct.type = 'button'; bAct.className = 'btn btn--primary btn--sm'; bAct.textContent = 'Aktifkan';
                                bAct.addEventListener('click', () => openActivate(p.id));
                                wrap.appendChild(bAct);
                            }
                            tdAksi.appendChild(wrap);
                            tr.append(tdNo, tdTa, tdSem, tdM, tdS, tdSt, tdAksi);
                            tbody.appendChild(tr);
                        });
                    }
                }

                const aktif = periodeList.find(p => p.status === 'Aktif');
                if (activeChip) activeChip.textContent = aktif ? 'Periode Aktif: ' + aktif.tahun_ajaran + ' — ' + aktif.semester : 'Periode Aktif: Belum diatur';
                if (countLabel) countLabel.textContent = 'Menampilkan ' + filtered.length + ' periode';
                if (footerTotal) footerTotal.textContent = 'dari ' + filtered.length + ' periode';
                if (pagination) {
                    pagination.innerHTML = '';
                    const addPageButton = (label, page, disabled, active = false) => {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'page-btn' + (active ? ' page-btn--active' : '');
                        button.textContent = label;
                        button.disabled = disabled;
                        if (disabled) button.setAttribute('aria-disabled', 'true');
                        button.addEventListener('click', () => { currentPage = page; renderTable(); });
                        pagination.appendChild(button);
                    };
                    addPageButton('Sebelumnya', currentPage - 1, currentPage === 1);
                    for (let page = 1; page <= totalPages; page++) addPageButton(String(page), page, false, page === currentPage);
                    addPageButton('Berikutnya', currentPage + 1, currentPage === totalPages);
                }
            }

            function closeModal(id) { document.getElementById(id)?.classList.remove('is-open'); }

            function openDetail(id) {
                const p = periodeList.find(i => Number(i.id) === Number(id)); if (!p) return;
                activeDetailId = id;
                document.getElementById('md-ta').textContent = p.tahun_ajaran;
                document.getElementById('md-sem').textContent = p.semester;
                document.getElementById('md-mulai').textContent = p.mulai_label;
                document.getElementById('md-selesai').textContent = p.selesai_label;
                const st = document.getElementById('md-status'); st.innerHTML = ''; st.appendChild(makeBadge(p.status));
                document.getElementById('detail-modal').classList.add('is-open');
            }

            function openForm(id) {
                const isEdit = Boolean(id);
                document.getElementById('form-modal-title').textContent = isEdit ? 'Edit Periode Akademik' : 'Tambah Periode Akademik';
                document.getElementById('f-submit-btn').textContent = isEdit ? 'Simpan Perubahan' : 'Simpan';
                if (isEdit) {
                    const p = periodeList.find(i => Number(i.id) === Number(id)); if (!p) return;
                    document.getElementById('f-id').value = p.id;
                    document.getElementById('f-ta').value = p.tahun_ajaran;
                    document.getElementById('f-sem').value = p.semester;
                    document.getElementById('f-mulai').value = p.mulai_iso;
                    document.getElementById('f-selesai').value = p.selesai_iso;
                } else {
                    document.getElementById('periode-form').reset();
                    document.getElementById('f-id').value = '';
                }
                document.getElementById('form-modal').classList.add('is-open');
            }

            function openActivate(id) {
                const p = periodeList.find(i => Number(i.id) === Number(id)); if (!p) return;
                pendingActivateId = id;
                document.getElementById('act-desc').textContent = 'Periode ' + p.tahun_ajaran + ' — ' + p.semester + ' akan dijadikan periode aktif. Periode yang sedang aktif sebelumnya akan otomatis menjadi Tidak Aktif.';
                document.getElementById('activate-modal').classList.add('is-open');
            }

            document.querySelectorAll('[data-detail]').forEach(btn => btn.addEventListener('click', () => openDetail(Number(btn.dataset.detail))));
            document.querySelectorAll('[data-edit]').forEach(btn => btn.addEventListener('click', () => openForm(Number(btn.dataset.edit))));
            document.querySelectorAll('[data-activate]').forEach(btn => btn.addEventListener('click', () => openActivate(Number(btn.dataset.activate))));
            document.getElementById('btn-tambah-periode')?.addEventListener('click', () => openForm(null));
            document.getElementById('md-edit-btn')?.addEventListener('click', () => { closeModal('detail-modal'); if (activeDetailId) openForm(activeDetailId); });

            document.getElementById('act-confirm')?.addEventListener('click', () => {
                if (pendingActivateId === null) return;
                const chosen = periodeList.find(p => Number(p.id) === Number(pendingActivateId));
                if (!chosen) { pendingActivateId = null; closeModal('activate-modal'); return; }
                periodeList.forEach(p => { p.status = (Number(p.id) === Number(pendingActivateId)) ? 'Aktif' : 'Tidak Aktif'; });
                pendingActivateId = null;
                closeModal('activate-modal');
                currentPage = 1;
                renderTable();
                notify('Periode ' + chosen.tahun_ajaran + ' — ' + chosen.semester + ' diaktifkan pada tampilan.');
            });

            document.getElementById('periode-form')?.addEventListener('submit', function (e) {
                e.preventDefault();
                const idVal = document.getElementById('f-id').value;
                const tahunAjaran = document.getElementById('f-ta').value.trim();
                const semester = document.getElementById('f-sem').value;
                const mulaiIso = document.getElementById('f-mulai').value;
                const selesaiIso = document.getElementById('f-selesai').value;

                if (!/^\d{4}\/\d{4}$/.test(tahunAjaran)) {
                    notify('Format tahun ajaran harus YYYY/YYYY, contoh 2027/2028.');
                    return;
                }
                const [tahunAwal, tahunAkhir] = tahunAjaran.split('/').map(Number);
                if (tahunAkhir !== tahunAwal + 1) {
                    notify('Tahun ajaran harus berurutan, contoh 2027/2028.');
                    return;
                }
                if (!mulaiIso || !selesaiIso || !formatIndoDate(mulaiIso) || !formatIndoDate(selesaiIso)) {
                    notify('Tanggal mulai dan tanggal selesai harus valid.');
                    return;
                }
                if (selesaiIso < mulaiIso) {
                    notify('Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');
                    return;
                }

                const duplicate = periodeList.some(p =>
                    p.id !== Number(idVal) &&
                    p.tahun_ajaran.toLowerCase() === tahunAjaran.toLowerCase() &&
                    p.semester === semester
                );
                if (duplicate) {
                    notify('Periode untuk tahun ajaran dan semester tersebut sudah tersedia.');
                    return;
                }

                const payload = {
                    tahun_ajaran: tahunAjaran,
                    semester,
                    mulai_iso: mulaiIso,
                    selesai_iso: selesaiIso,
                    mulai_label: formatIndoDate(mulaiIso),
                    selesai_label: formatIndoDate(selesaiIso),
                };
                if (idVal) {
                    const idx = periodeList.findIndex(i => Number(i.id) === Number(idVal));
                    if (idx === -1) { notify('Data periode tidak ditemukan.'); return; }
                    periodeList[idx] = { ...periodeList[idx], ...payload };
                    notify('Periode akademik berhasil diperbarui pada tampilan.');
                } else {
                    periodeList.push({ id: nextId++, ...payload, status: 'Tidak Aktif' });
                    notify('Periode akademik baru berhasil ditambahkan pada tampilan.');
                }
                currentPage = 1;
                renderTable();
                closeModal('form-modal');
            });


            document.getElementById('pa-export')?.addEventListener('click', function () {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const sem = semSelect?.value || '';
                const status = statusSelect?.value || '';
                const filtered = periodeList.filter(p => {
                    const hay = (p.tahun_ajaran + ' ' + p.semester).toLowerCase();
                    return (!q || hay.includes(q)) &&
                        (!sem || p.semester === sem) &&
                        (!status || p.status === status);
                });

                if (!filtered.length) {
                    notify('Tidak ada data periode untuk diekspor.');
                    return;
                }
                const rows = [
                    ['Tahun Ajaran', 'Semester', 'Tanggal Mulai', 'Tanggal Selesai', 'Status'],
                    ...filtered.map(p => [
                        p.tahun_ajaran,
                        p.semester,
                        p.mulai_label,
                        p.selesai_label,
                        p.status
                    ])
                ];
                const csv = '\uFEFF' + rows.map(row =>
                    row.map(value => '"' + String(value ?? '').replace(/"/g, '""') + '"').join(',')
                ).join('\r\n');
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = 'Data_Periode_Akademik.csv';
                document.body.appendChild(link);
                link.click();
                link.remove();
                window.setTimeout(() => URL.revokeObjectURL(url), 1000);
                notify('Data periode akademik berhasil diekspor.');
            });

            [searchInput, semSelect, statusSelect].forEach(el => { if (!el) return; el.addEventListener('input', () => { currentPage = 1; renderTable(); }); el.addEventListener('change', () => { currentPage = 1; renderTable(); }); });
            resetBtn?.addEventListener('click', () => { if (searchInput) searchInput.value = ''; if (semSelect) semSelect.value = ''; if (statusSelect) statusSelect.value = ''; currentPage = 1; renderTable(); });
            document.querySelectorAll('[data-close-modal]').forEach(btn => btn.addEventListener('click', () => closeModal(btn.dataset.closeModal)));
            ['detail-modal', 'form-modal', 'activate-modal'].forEach(id => { const m = document.getElementById(id); m?.addEventListener('click', e => { if (e.target === m) closeModal(id); }); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeModal('detail-modal'); closeModal('form-modal'); closeModal('activate-modal'); } });
            renderTable();
        })();
    </script>
@endpush
