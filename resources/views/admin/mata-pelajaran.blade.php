@extends('layouts.admin', ['activeMenu' => 'mata-pelajaran'])

@section('title', 'Mata Pelajaran')
@section('breadcrumb_parent', 'Data Master')
@section('breadcrumb', 'Mata Pelajaran')

@push('styles')
    .page-header { display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
    .page-title { font-family: var(--font-heading); font-size: 28px; font-weight: 700; line-height: 1.2; letter-spacing: -0.02em; color: var(--color-neutral-950); }
    .page-subtitle { margin-top: 4px; font-size: 13.5px; color: var(--color-neutral-600); line-height: 1.45; }

    .info-chip { display: inline-flex; align-items: center; gap: 8px; height: 36px; padding: 0 14px; border-radius: 8px; font-size: 13px; font-weight: 600; white-space: nowrap; background: var(--color-primary-100); border: 1px solid #C9E2D2; color: var(--color-primary-700); }
    .info-chip svg { width: 15px; height: 15px; }

    .card-head { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .card-title-group { display: flex; align-items: baseline; gap: 12px; flex-wrap: wrap; }
    .card-title { font-family: var(--font-heading); font-size: 20px; font-weight: 700; line-height: 1.25; letter-spacing: -0.015em; color: var(--color-neutral-950); }
    .count-label { font-size: 13px; color: var(--color-neutral-600); white-space: nowrap; }
    .card-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

    .filter-bar-3 { margin-top: 18px; display: grid; grid-template-columns: minmax(240px, 2.2fr) minmax(160px, 0.85fr) auto; gap: 12px; align-items: center; }
    .control-wrap { position: relative; display: flex; align-items: center; }
    .control-icon { position: absolute; left: 12px; width: 15px; height: 15px; color: var(--color-neutral-400); pointer-events: none; }
    .control { width: 100%; height: 40px; padding: 0 12px; border-radius: var(--radius-control); border: 1px solid var(--color-neutral-200); background: var(--color-white); color: var(--color-neutral-950); font-size: 13.5px; outline: none; transition: border-color 150ms ease, box-shadow 150ms ease; }
    .control--search { padding-left: 36px; }
    .control::placeholder { color: var(--color-neutral-400); }
    .control:hover { border-color: #CBD5CE; }
    .control:focus { border-color: var(--color-primary-600); box-shadow: 0 0 0 3px rgba(33, 132, 86, 0.12); }

    .table-scroll { width: 100%; overflow-x: auto; margin-top: 20px; }
    .data-table { width: 100%; border-collapse: collapse; min-width: 720px; }
    .data-table thead th { padding: 12px 14px; text-align: left; font-size: 12.5px; font-weight: 600; color: var(--color-neutral-600); background: #F6F8F7; border-top: 1px solid var(--color-neutral-200); border-bottom: 1px solid var(--color-neutral-200); white-space: nowrap; }
    .data-table thead th:first-child { border-top-left-radius: 8px; }
    .data-table thead th:last-child { border-top-right-radius: 8px; }
    .data-table tbody td { padding: 15px 14px; border-bottom: 1px solid #EDF1EE; font-size: 13.5px; color: var(--color-neutral-800); vertical-align: middle; }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .data-table tbody tr:hover td { background: #FAFBFB; }

    .cell-strong { font-weight: 600; color: var(--color-neutral-950); }
    .th-right, .td-right { text-align: right !important; white-space: nowrap; }
    .row-actions { display: inline-flex; align-items: center; gap: 8px; justify-content: flex-end; }
    .empty-row td { text-align: center; padding: 32px 14px !important; color: var(--color-neutral-600); font-size: 13px; }

    .table-footer { margin-top: 16px; padding-top: 14px; border-top: 1px solid #EDF1EE; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; font-size: 12.5px; color: var(--color-neutral-600); }
    .page-size { display: inline-flex; align-items: center; gap: 8px; }
    .page-size__box { display: inline-flex; align-items: center; justify-content: center; height: 28px; min-width: 34px; padding: 0 8px; border: 1px solid var(--color-neutral-200); border-radius: 6px; color: var(--color-neutral-950); font-weight: 600; background: var(--color-white); }
    .pagination { display: flex; align-items: center; gap: 6px; }
    .page-btn { height: 30px; min-width: 30px; padding: 0 10px; border-radius: 7px; border: 1px solid var(--color-neutral-200); background: var(--color-white); color: var(--color-neutral-800); font-size: 12.5px; font-weight: 500; cursor: pointer; }
    .page-btn:hover { background: var(--color-neutral-100); }
    .page-btn--active { background: var(--color-primary-700); border-color: var(--color-primary-700); color: #FFFFFF; font-weight: 600; }
    .page-btn--active:hover { background: #135A3A; }

    .modal-wide { max-width: 500px; }
    .detail-list { display: grid; grid-template-columns: 150px 1fr; gap: 10px 14px; font-size: 13.5px; }
    .detail-list dt { color: var(--color-neutral-600); font-weight: 500; }
    .detail-list dd { color: var(--color-neutral-950); font-weight: 500; }

    .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .form-field { display: flex; flex-direction: column; gap: 6px; }
    .form-field--full { grid-column: 1 / -1; }
    .form-label { font-size: 12.5px; font-weight: 600; color: var(--color-neutral-800); }

    .check-group { display: flex; align-items: center; gap: 16px; padding-top: 2px; }
    .check-item { display: inline-flex; align-items: center; gap: 7px; font-size: 13.5px; color: var(--color-neutral-800); cursor: pointer; }
    .check-item input { width: 16px; height: 16px; accent-color: var(--color-primary-700); cursor: pointer; }

    @media (max-width: 900px) {
        .filter-bar-3 { grid-template-columns: 1fr 1fr; }
    }
@endpush

@section('content')
    @php
        $mapelList = $mapelList ?? [
            ['id' => 1, 'kode' => 'INF', 'nama' => 'Informatika', 'tingkat' => 'X, XI, XII', 'status' => 'Aktif'],
            ['id' => 2, 'kode' => 'MTK', 'nama' => 'Matematika', 'tingkat' => 'X, XI, XII', 'status' => 'Aktif'],
            ['id' => 3, 'kode' => 'BIN', 'nama' => 'Bahasa Indonesia', 'tingkat' => 'X, XI, XII', 'status' => 'Aktif'],
            ['id' => 4, 'kode' => 'IPA', 'nama' => 'Ilmu Pengetahuan Alam', 'tingkat' => 'X, XI', 'status' => 'Aktif'],
            ['id' => 5, 'kode' => 'SEJ', 'nama' => 'Sejarah', 'tingkat' => 'X, XI, XII', 'status' => 'Aktif'],
            ['id' => 6, 'kode' => 'SBY', 'nama' => 'Seni Budaya', 'tingkat' => 'X', 'status' => 'Tidak Aktif'],
        ];
    @endphp

    <section class="page-header">
        <div>
            <h1 class="page-title">Mata Pelajaran</h1>
            <p class="page-subtitle">Kelola daftar mata pelajaran yang digunakan dalam jadwal pelajaran dan jurnal mengajar.</p>
        </div>

        <span class="info-chip">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="14" height="20" x="5" y="2" rx="2" ry="2"/>
                <path d="M12 18h.01"/>
            </svg>
            <span id="total-mapel-chip">Total Mata Pelajaran: {{ count($mapelList) }}</span>
        </span>
    </section>

    <section class="card" aria-labelledby="daftar-mapel-heading">
        <div class="card-head">
            <div class="card-title-group">
                <h2 id="daftar-mapel-heading" class="card-title">Daftar Mata Pelajaran</h2>
                <span class="count-label" id="mp-count">Menampilkan {{ count($mapelList) }} mata pelajaran</span>
            </div>

            <div class="card-actions">
                <button type="button" class="btn btn--outline-primary" id="mp-export">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                        <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                        <path d="M8 13h2"/><path d="M14 13h2"/><path d="M8 17h2"/><path d="M14 17h2"/>
                    </svg>
                    <span>Unduh Excel</span>
                </button>
                <button type="button" class="btn btn--primary" id="btn-tambah-mapel">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/><path d="M12 5v14"/>
                    </svg>
                    <span>Tambah Mata Pelajaran</span>
                </button>
            </div>
        </div>

        <div class="filter-bar-3">
            <div class="control-wrap">
                <svg class="control-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input id="mp-search" type="search" class="control control--search" placeholder="Cari nama atau kode mata pelajaran">
            </div>

            <select id="mp-status" class="control" aria-label="Filter status mata pelajaran">
                <option value="">Semua Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
            </select>

            <button type="button" id="mp-reset" class="btn btn--outline" style="height: 40px;">Reset Filter</button>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 52px;">No.</th>
                        <th>Kode Mata Pelajaran</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Tingkat</th>
                        <th>Status</th>
                        <th class="th-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="mp-tbody">
                    @foreach ($mapelList as $idx => $m)
                        <tr data-id="{{ $m['id'] }}">
                            <td>{{ $idx + 1 }}</td>
                            <td class="cell-strong">{{ $m['kode'] }}</td>
                            <td class="cell-strong">{{ $m['nama'] }}</td>
                            <td>{{ $m['tingkat'] }}</td>
                            <td><x-status-badge :status="$m['status']" :dot="true" /></td>
                            <td class="td-right">
                                <div class="row-actions">
                                    <button type="button" class="btn btn--outline btn--sm" data-detail="{{ $m['id'] }}">Lihat Detail</button>
                                    <button type="button" class="btn btn--soft btn--sm" data-edit="{{ $m['id'] }}">Edit</button>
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
                <span id="mp-footer-total">dari {{ count($mapelList) }} mata pelajaran</span>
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
                <h3 id="detail-title" class="modal__title">Detail Mata Pelajaran</h3>
                <button type="button" class="modal__close" data-close-modal="detail-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="modal__body">
                <dl class="detail-list">
                    <dt>Kode Mapel</dt><dd id="md-kode">-</dd>
                    <dt>Nama Mapel</dt><dd id="md-nama">-</dd>
                    <dt>Tingkat</dt><dd id="md-tingkat">-</dd>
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
                <h3 id="form-modal-title" class="modal__title">Tambah Mata Pelajaran</h3>
                <button type="button" class="modal__close" data-close-modal="form-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <form id="mapel-form">
                <div class="modal__body">
                    <input type="hidden" id="f-id" value="">
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="f-kode" class="form-label">Kode Mata Pelajaran</label>
                            <input id="f-kode" type="text" class="control" placeholder="Contoh: BIO" required>
                        </div>
                        <div class="form-field">
                            <label for="f-status" class="form-label">Status</label>
                            <select id="f-status" class="control">
                                <option value="Aktif">Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="form-field form-field--full">
                            <label for="f-nama" class="form-label">Nama Mata Pelajaran</label>
                            <input id="f-nama" type="text" class="control" placeholder="Contoh: Biologi" required>
                        </div>
                        <div class="form-field form-field--full">
                            <span class="form-label">Tingkat</span>
                            <div class="check-group">
                                <label class="check-item"><input type="checkbox" name="tingkat" value="X" checked> <span>Kelas X</span></label>
                                <label class="check-item"><input type="checkbox" name="tingkat" value="XI" checked> <span>Kelas XI</span></label>
                                <label class="check-item"><input type="checkbox" name="tingkat" value="XII" checked> <span>Kelas XII</span></label>
                            </div>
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
@endsection

@push('scripts')
    <script>
        (function () {
            const mapelList = @json($mapelList);
            let nextId = Math.max(0, ...mapelList.map(item => Number(item.id) || 0)) + 1;
            let activeDetailId = null;
            let currentPage = 1;
            const pageSize = 10;

            const searchInput = document.getElementById('mp-search');
            const statusSelect = document.getElementById('mp-status');
            const resetBtn = document.getElementById('mp-reset');
            const tbody = document.getElementById('mp-tbody');
            const countLabel = document.getElementById('mp-count');
            const totalChip = document.getElementById('total-mapel-chip');
            const footerTotal = document.getElementById('mp-footer-total');
            const exportBtn = document.getElementById('mp-export');

            const pagination = document.querySelector('.pagination');

            function notify(message) {
                if (typeof window.showToast === 'function') window.showToast(message);
                else window.alert(message);
            }

            function getFilteredMapel() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const status = statusSelect?.value || '';
                return mapelList.filter(m => {
                    const hay = String(m.kode || '').toLowerCase() + ' ' + String(m.nama || '').toLowerCase();
                    return (!q || hay.includes(q)) && (!status || m.status === status);
                });
            }

            function exportCsv() {
                const rows = getFilteredMapel();

                const columns = [
                    ['No.', (m, i) => i + 1],
                    ['Kode Mata Pelajaran', m => m.kode],
                    ['Nama Mata Pelajaran', m => m.nama],
                    ['Tingkat', m => m.tingkat],
                    ['Status', m => m.status],
                ];
                const escapeCsv = value => '"' + String(value ?? '').replace(/"/g, '""') + '"';
                const csv = [
                    columns.map(([heading]) => escapeCsv(heading)).join(','),
                    ...rows.map((m, i) => columns.map(([, getValue]) => escapeCsv(getValue(m, i))).join(','))
                ].join('\r\n');

                const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = 'Data_Mata_Pelajaran.csv';
                document.body.appendChild(link);
                link.click();
                link.remove();
                window.setTimeout(() => URL.revokeObjectURL(url), 1000);
                notify('Data mata pelajaran berhasil diekspor.');
            }

            exportBtn?.addEventListener('click', exportCsv);

            function makeBadge(status) {
                const span = document.createElement('span');
                span.className = 'status-badge ' + (status === 'Aktif' ? 'badge--success' : 'badge--neutral');
                const dot = document.createElement('span'); dot.className = 'status-badge__dot';
                const text = document.createElement('span'); text.textContent = status;
                span.append(dot, text);
                return span;
            }

            function renderPagination(totalPages) {
                if (!pagination) return;
                pagination.innerHTML = '';

                const addButton = (label, page, disabled, active) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'page-btn' + (active ? ' page-btn--active' : '');
                    button.textContent = label;
                    button.disabled = Boolean(disabled);
                    if (disabled) button.setAttribute('aria-disabled', 'true');
                    if (active) button.setAttribute('aria-current', 'page');
                    button.addEventListener('click', () => {
                        currentPage = page;
                        renderTable();
                    });
                    pagination.appendChild(button);
                };

                addButton('Sebelumnya', Math.max(1, currentPage - 1), currentPage === 1, false);
                for (let page = 1; page <= totalPages; page++) {
                    addButton(String(page), page, false, page === currentPage);
                }
                addButton('Berikutnya', Math.min(totalPages, currentPage + 1), currentPage === totalPages, false);
            }

            function renderTable() {
                if (!tbody) return;
                const filtered = getFilteredMapel();
                const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
                currentPage = Math.min(Math.max(1, currentPage), totalPages);
                const startIndex = (currentPage - 1) * pageSize;
                const pageRows = filtered.slice(startIndex, startIndex + pageSize);

                tbody.innerHTML = '';
                if (!pageRows.length) {
                    const tr = document.createElement('tr'); tr.className = 'empty-row';
                    const td = document.createElement('td'); td.colSpan = 6;
                    td.textContent = 'Tidak ada mata pelajaran yang sesuai dengan pencarian atau filter.';
                    tr.appendChild(td); tbody.appendChild(tr);
                } else {
                    pageRows.forEach((m, idx) => {
                        const tr = document.createElement('tr'); tr.dataset.id = m.id;
                        const tdNo = document.createElement('td'); tdNo.textContent = startIndex + idx + 1;
                        const tdKode = document.createElement('td'); tdKode.className = 'cell-strong'; tdKode.textContent = m.kode;
                        const tdNama = document.createElement('td'); tdNama.className = 'cell-strong'; tdNama.textContent = m.nama;
                        const tdTk = document.createElement('td'); tdTk.textContent = m.tingkat;
                        const tdSt = document.createElement('td'); tdSt.appendChild(makeBadge(m.status));
                        const tdAksi = document.createElement('td'); tdAksi.className = 'td-right';
                        const wrap = document.createElement('div'); wrap.className = 'row-actions';
                        const bDet = document.createElement('button'); bDet.type = 'button'; bDet.className = 'btn btn--outline btn--sm'; bDet.textContent = 'Lihat Detail';
                        bDet.addEventListener('click', () => openDetail(m.id));
                        const bEdit = document.createElement('button'); bEdit.type = 'button'; bEdit.className = 'btn btn--soft btn--sm'; bEdit.textContent = 'Edit';
                        bEdit.addEventListener('click', () => openForm(m.id));
                        wrap.append(bDet, bEdit); tdAksi.appendChild(wrap);
                        tr.append(tdNo, tdKode, tdNama, tdTk, tdSt, tdAksi);
                        tbody.appendChild(tr);
                    });
                }

                if (countLabel) countLabel.textContent = 'Menampilkan ' + filtered.length + ' mata pelajaran';
                if (totalChip) totalChip.textContent = 'Total Mata Pelajaran: ' + mapelList.length;
                if (footerTotal) footerTotal.textContent = 'dari ' + mapelList.length + ' mata pelajaran';
                renderPagination(totalPages);
            }

            function closeModal(id) { document.getElementById(id)?.classList.remove('is-open'); }

            function openDetail(id) {
                const m = mapelList.find(i => i.id === id); if (!m) return;
                activeDetailId = id;
                document.getElementById('md-kode').textContent = m.kode;
                document.getElementById('md-nama').textContent = m.nama;
                document.getElementById('md-tingkat').textContent = m.tingkat;
                const st = document.getElementById('md-status'); st.innerHTML = ''; st.appendChild(makeBadge(m.status));
                document.getElementById('detail-modal').classList.add('is-open');
            }

            function openForm(id) {
                const isEdit = Boolean(id);
                document.getElementById('form-modal-title').textContent = isEdit ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran';
                document.getElementById('f-submit-btn').textContent = isEdit ? 'Simpan Perubahan' : 'Simpan';
                const checks = document.querySelectorAll('input[name="tingkat"]');
                if (isEdit) {
                    const m = mapelList.find(i => i.id === id); if (!m) return;
                    document.getElementById('f-id').value = m.id;
                    document.getElementById('f-kode').value = m.kode;
                    document.getElementById('f-nama').value = m.nama;
                    document.getElementById('f-status').value = m.status;
                    const parts = m.tingkat.split(',').map(s => s.trim());
                    checks.forEach(c => { c.checked = parts.includes(c.value); });
                } else {
                    document.getElementById('mapel-form').reset();
                    document.getElementById('f-id').value = '';
                    document.getElementById('f-status').value = 'Aktif';
                    checks.forEach(c => { c.checked = true; });
                }
                document.getElementById('form-modal').classList.add('is-open');
            }

            document.querySelectorAll('[data-detail]').forEach(btn => btn.addEventListener('click', () => openDetail(Number(btn.dataset.detail))));
            document.querySelectorAll('[data-edit]').forEach(btn => btn.addEventListener('click', () => openForm(Number(btn.dataset.edit))));
            document.getElementById('btn-tambah-mapel')?.addEventListener('click', () => openForm(null));
            document.getElementById('md-edit-btn')?.addEventListener('click', () => { closeModal('detail-modal'); if (activeDetailId) openForm(activeDetailId); });

            document.getElementById('mapel-form')?.addEventListener('submit', function (e) {
                e.preventDefault();
                const selectedTk = Array.from(document.querySelectorAll('input[name="tingkat"]:checked')).map(c => c.value);
                if (!selectedTk.length) {
                    notify('Pilih minimal satu tingkat kelas.');
                    return;
                }
                const idVal = document.getElementById('f-id').value;
                const payload = {
                    kode: document.getElementById('f-kode').value.trim().toUpperCase(),
                    nama: document.getElementById('f-nama').value.trim(),
                    tingkat: selectedTk.join(', '),
                    status: document.getElementById('f-status').value,
                };
                if (!payload.kode || !payload.nama) {
                    notify('Kode dan nama mata pelajaran wajib diisi.');
                    return;
                }
                const duplicateKode = mapelList.some(item =>
                    String(item.kode).toUpperCase() === payload.kode &&
                    item.id !== Number(idVal || 0)
                );
                if (duplicateKode) {
                    notify('Kode mata pelajaran sudah digunakan.');
                    document.getElementById('f-kode').focus();
                    return;
                }

                if (idVal) {
                    const idx = mapelList.findIndex(i => i.id === Number(idVal));
                    if (idx !== -1) mapelList[idx] = { ...mapelList[idx], ...payload };
                    notify('Simulasi: mata pelajaran berhasil diperbarui.');
                } else {
                    mapelList.push({ id: nextId++, ...payload });
                    notify('Simulasi: mata pelajaran baru berhasil ditambahkan.');
                }
                renderTable();
                closeModal('form-modal');
            });

            [searchInput, statusSelect].forEach(el => {
                if (!el) return;
                el.addEventListener('input', () => { currentPage = 1; renderTable(); });
                el.addEventListener('change', () => { currentPage = 1; renderTable(); });
            });
            resetBtn?.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (statusSelect) statusSelect.value = '';
                currentPage = 1;
                renderTable();
            });
            document.querySelectorAll('[data-close-modal]').forEach(btn => btn.addEventListener('click', () => closeModal(btn.dataset.closeModal)));
            ['detail-modal', 'form-modal'].forEach(id => { const m = document.getElementById(id); m?.addEventListener('click', e => { if (e.target === m) closeModal(id); }); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeModal('detail-modal'); closeModal('form-modal'); } });
            renderTable();
        })();
    </script>
@endpush
