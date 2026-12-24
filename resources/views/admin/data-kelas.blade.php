@extends('layouts.admin', ['activeMenu' => 'data-kelas'])

@section('title', 'Data Kelas')
@section('breadcrumb_parent', 'Data Master')
@section('breadcrumb', 'Data Kelas')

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
        max-width: 640px;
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

    .info-chip svg { width: 15px; height: 15px; }

    /* Card Head */
    .card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .card-title-group {
        display: flex;
        align-items: baseline;
        gap: 12px;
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

    .count-label {
        font-size: 13px;
        color: var(--color-neutral-600);
        white-space: nowrap;
    }

    .card-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    /* Filter Toolbar */
    .filter-bar-4 {
        margin-top: 18px;
        display: grid;
        grid-template-columns: minmax(220px, 1.9fr) minmax(150px, 0.95fr) minmax(145px, 0.85fr) auto;
        gap: 12px;
        align-items: center;
    }

    .control-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .control-icon {
        position: absolute;
        left: 12px;
        width: 15px;
        height: 15px;
        color: var(--color-neutral-400);
        pointer-events: none;
    }

    .control {
        width: 100%;
        height: 40px;
        padding: 0 12px;
        border-radius: var(--radius-control);
        border: 1px solid var(--color-neutral-200);
        background: var(--color-white);
        color: var(--color-neutral-950);
        font-size: 13.5px;
        outline: none;
        transition: border-color 150ms ease, box-shadow 150ms ease;
    }

    .control--search { padding-left: 36px; }
    .control::placeholder { color: var(--color-neutral-400); }
    .control:hover { border-color: #CBD5CE; }
    .control:focus {
        border-color: var(--color-primary-600);
        box-shadow: 0 0 0 3px rgba(33, 132, 86, 0.12);
    }

    /* Data Table */
    .table-scroll {
        width: 100%;
        overflow-x: auto;
        margin-top: 20px;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 820px;
    }

    .data-table thead th {
        padding: 12px 14px;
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
        padding: 15px 14px;
        border-bottom: 1px solid #EDF1EE;
        font-size: 13.5px;
        color: var(--color-neutral-800);
        vertical-align: middle;
    }

    .data-table tbody tr:last-child td { border-bottom: none; }
    .data-table tbody tr:hover td { background: #FAFBFB; }

    .cell-strong { font-weight: 600; color: var(--color-neutral-950); }
    .th-right, .td-right { text-align: right !important; white-space: nowrap; }

    .row-actions {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        justify-content: flex-end;
    }

    .empty-row td {
        text-align: center;
        padding: 32px 14px !important;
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

    .page-size { display: inline-flex; align-items: center; gap: 8px; }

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

    .pagination { display: flex; align-items: center; gap: 6px; }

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
    }

    .page-btn:hover { background: var(--color-neutral-100); }

    .page-btn--active {
        background: var(--color-primary-700);
        border-color: var(--color-primary-700);
        color: #FFFFFF;
        font-weight: 600;
    }

    .page-btn--active:hover { background: #135A3A; }

    /* Modal Form & Detail */
    .modal-wide { max-width: 520px; }

    .detail-list {
        display: grid;
        grid-template-columns: 140px 1fr;
        gap: 10px 14px;
        font-size: 13.5px;
    }

    .detail-list dt { color: var(--color-neutral-600); font-weight: 500; }
    .detail-list dd { color: var(--color-neutral-950); font-weight: 500; }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .form-field { display: flex; flex-direction: column; gap: 6px; }
    .form-field--full { grid-column: 1 / -1; }
    .form-label { font-size: 12.5px; font-weight: 600; color: var(--color-neutral-800); }

    @media (max-width: 1100px) {
        .filter-bar-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 720px) {
        .form-grid { grid-template-columns: 1fr; }
    }
@endpush

@section('content')
    @php
        $kelasList = $kelasList ?? [
            ['id' => 1, 'nama' => 'X A', 'tingkat' => 'X', 'wali' => 'Budi Santoso, S.Pd.', 'jumlah' => 32, 'ruang' => 'Ruang 101', 'status' => 'Aktif'],
            ['id' => 2, 'nama' => 'X B', 'tingkat' => 'X', 'wali' => 'Siti Aminah, S.Pd.', 'jumlah' => 30, 'ruang' => 'Ruang 102', 'status' => 'Aktif'],
            ['id' => 3, 'nama' => 'XI A', 'tingkat' => 'XI', 'wali' => 'Hendra Wijaya, M.Si.', 'jumlah' => 31, 'ruang' => 'Ruang 201', 'status' => 'Aktif'],
            ['id' => 4, 'nama' => 'XI B', 'tingkat' => 'XI', 'wali' => 'Nurul Hidayah, M.Ag.', 'jumlah' => 30, 'ruang' => 'Ruang 202', 'status' => 'Aktif'],
            ['id' => 5, 'nama' => 'XII A', 'tingkat' => 'XII', 'wali' => 'Rina Wulandari, M.Pd.', 'jumlah' => 29, 'ruang' => 'Ruang 301', 'status' => 'Aktif'],
            ['id' => 6, 'nama' => 'XII B', 'tingkat' => 'XII', 'wali' => 'Budi Santoso, S.Pd.', 'jumlah' => 28, 'ruang' => 'Ruang 302', 'status' => 'Tidak Aktif'],
        ];
    @endphp

    <section class="page-header">
        <div>
            <h1 class="page-title">Data Kelas</h1>
            <p class="page-subtitle">Kelola data kelas sebagai dasar penempatan siswa, jadwal pelajaran, dan monitoring kegiatan belajar mengajar.</p>
        </div>

        <span class="info-chip">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                <path d="m9 14 2 2 4-4"/>
            </svg>
            <span id="total-kelas-chip">Total Kelas Terdaftar: {{ count($kelasList) }}</span>
        </span>
    </section>

    <section class="card" aria-labelledby="daftar-kelas-heading">
        <div class="card-head">
            <div class="card-title-group">
                <h2 id="daftar-kelas-heading" class="card-title">Daftar Data Kelas</h2>
                <span class="count-label" id="dk-count">Menampilkan {{ count($kelasList) }} kelas</span>
            </div>

            <div class="card-actions">
                <button type="button" class="btn btn--outline-primary" id="dk-export">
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
                <button type="button" class="btn btn--primary" id="btn-tambah-kelas">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="M12 5v14"/>
                    </svg>
                    <span>Tambah Kelas</span>
                </button>
            </div>
        </div>

        <div class="filter-bar-4">
            <div class="control-wrap">
                <svg class="control-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input id="dk-search" type="search" class="control control--search" placeholder="Cari nama kelas atau wali kelas">
            </div>

            <select id="dk-tingkat" class="control" aria-label="Filter tingkat">
                <option value="">Semua Tingkat</option>
                <option value="X">X</option>
                <option value="XI">XI</option>
                <option value="XII">XII</option>
            </select>

            <select id="dk-status" class="control" aria-label="Filter status kelas">
                <option value="">Semua Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
            </select>

            <button type="button" id="dk-reset" class="btn btn--outline" style="height: 40px;">Reset Filter</button>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 52px;">No.</th>
                        <th>Nama Kelas</th>
                        <th>Tingkat</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Siswa</th>
                        <th>Ruang Kelas</th>
                        <th>Status</th>
                        <th class="th-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dk-tbody">
                    @foreach ($kelasList as $idx => $k)
                        <tr data-id="{{ $k['id'] }}">
                            <td>{{ $idx + 1 }}</td>
                            <td class="cell-strong">{{ $k['nama'] }}</td>
                            <td>{{ $k['tingkat'] }}</td>
                            <td>{{ $k['wali'] }}</td>
                            <td>{{ $k['jumlah'] }} siswa</td>
                            <td>{{ $k['ruang'] }}</td>
                            <td><x-status-badge :status="$k['status']" :dot="true" /></td>
                            <td class="td-right">
                                <div class="row-actions">
                                    <button type="button" class="btn btn--outline btn--sm" data-detail="{{ $k['id'] }}">Lihat Detail</button>
                                    <button type="button" class="btn btn--soft btn--sm" data-edit="{{ $k['id'] }}">Edit</button>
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
                <span id="dk-footer-total">dari {{ count($kelasList) }} kelas</span>
            </div>
            <div class="pagination" id="dk-pagination" aria-label="Navigasi halaman"></div>
        </div>
    </section>

    {{-- Modal Detail Kelas --}}
    <div id="detail-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="detail-title">
        <div class="modal modal-wide">
            <div class="modal__head">
                <h3 id="detail-title" class="modal__title">Detail Data Kelas</h3>
                <button type="button" class="modal__close" data-close-modal="detail-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal__body">
                <dl class="detail-list">
                    <dt>Nama Kelas</dt><dd id="md-nama">-</dd>
                    <dt>Tingkat</dt><dd id="md-tingkat">-</dd>
                    <dt>Wali Kelas</dt><dd id="md-wali">-</dd>
                    <dt>Jumlah Siswa</dt><dd id="md-jumlah">-</dd>
                    <dt>Ruang Kelas</dt><dd id="md-ruang">-</dd>
                    <dt>Status</dt><dd id="md-status">-</dd>
                </dl>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" data-close-modal="detail-modal">Tutup</button>
                <button type="button" class="btn btn--primary" id="md-edit-btn">Edit Data</button>
            </div>
        </div>
    </div>

    {{-- Modal Tambah / Edit Kelas --}}
    <div id="form-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="form-modal-title">
        <div class="modal modal-wide">
            <div class="modal__head">
                <h3 id="form-modal-title" class="modal__title">Tambah Kelas</h3>
                <button type="button" class="modal__close" data-close-modal="form-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
            <form id="kelas-form">
                <div class="modal__body">
                    <input type="hidden" id="f-id" value="">
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="f-nama" class="form-label">Nama Kelas</label>
                            <input id="f-nama" type="text" class="control" placeholder="Contoh: X C" required>
                        </div>
                        <div class="form-field">
                            <label for="f-tingkat" class="form-label">Tingkat</label>
                            <select id="f-tingkat" class="control">
                                <option value="X">X</option>
                                <option value="XI">XI</option>
                                <option value="XII">XII</option>
                            </select>
                        </div>
                        <div class="form-field form-field--full">
                            <label for="f-wali" class="form-label">Wali Kelas</label>
                            <input id="f-wali" type="text" class="control" placeholder="Nama lengkap wali kelas" required>
                        </div>
                        <div class="form-field">
                            <label for="f-jumlah" class="form-label">Jumlah Siswa</label>
                            <input id="f-jumlah" type="number" min="0" class="control" value="30" required>
                        </div>
                        <div class="form-field">
                            <label for="f-ruang" class="form-label">Ruang Kelas</label>
                            <input id="f-ruang" type="text" class="control" placeholder="Contoh: Ruang 103" required>
                        </div>
                        <div class="form-field form-field--full">
                            <label for="f-status" class="form-label">Status</label>
                            <select id="f-status" class="control">
                                <option value="Aktif">Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                            </select>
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
            const kelasList = @json($kelasList);
            const pageSize = 10;
            let currentPage = 1;
            let nextId = kelasList.reduce((max, item) => Math.max(max, Number(item.id) || 0), 0) + 1;
            let activeDetailId = null;

            const searchInput = document.getElementById('dk-search');
            const tingkatSelect = document.getElementById('dk-tingkat');
            const statusSelect = document.getElementById('dk-status');
            const resetBtn = document.getElementById('dk-reset');
            const tbody = document.getElementById('dk-tbody');
            const countLabel = document.getElementById('dk-count');
            const totalChip = document.getElementById('total-kelas-chip');
            const footerTotal = document.getElementById('dk-footer-total');
            const pagination = document.getElementById('dk-pagination');
            const form = document.getElementById('kelas-form');

            function notify(message) {
                if (typeof window.showToast === 'function') {
                    window.showToast(message);
                } else {
                    alert(message);
                }
            }

            function makeBadge(status) {
                const span = document.createElement('span');
                span.className = 'status-badge ' + (status === 'Aktif' ? 'badge--success' : 'badge--neutral');
                const dot = document.createElement('span');
                dot.className = 'status-badge__dot';
                const text = document.createElement('span');
                text.textContent = status || '-';
                span.append(dot, text);
                return span;
            }

            function getFilteredKelas() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const tingkat = tingkatSelect?.value || '';
                const status = statusSelect?.value || '';

                return kelasList.filter(function (k) {
                    const hay = [k.nama, k.wali, k.ruang].map(value => String(value || '')).join(' ').toLowerCase();
                    return (!q || hay.includes(q))
                        && (!tingkat || k.tingkat === tingkat)
                        && (!status || k.status === status);
                });
            }

            function renderPagination(totalPages) {
                if (!pagination) return;
                pagination.innerHTML = '';

                function addButton(label, page, disabled, active) {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'page-btn' + (active ? ' page-btn--active' : '');
                    button.textContent = label;
                    button.disabled = Boolean(disabled);
                    if (button.disabled) button.setAttribute('aria-disabled', 'true');
                    button.addEventListener('click', function () {
                        if (page < 1 || page > totalPages || page === currentPage) return;
                        currentPage = page;
                        renderTable();
                    });
                    pagination.appendChild(button);
                }

                addButton('Sebelumnya', currentPage - 1, currentPage <= 1, false);

                if (totalPages > 0) {
                    for (let page = 1; page <= totalPages; page++) {
                        addButton(String(page), page, false, page === currentPage);
                    }
                } else {
                    addButton('1', 1, true, true);
                }

                addButton('Berikutnya', currentPage + 1, currentPage >= totalPages, false);
            }

            function renderTable() {
                if (!tbody) return;

                const filtered = getFilteredKelas();
                const totalPages = Math.ceil(filtered.length / pageSize);
                if (currentPage > totalPages) currentPage = Math.max(totalPages, 1);

                const startIndex = (currentPage - 1) * pageSize;
                const visibleRows = filtered.slice(startIndex, startIndex + pageSize);
                tbody.innerHTML = '';

                if (!visibleRows.length) {
                    const tr = document.createElement('tr');
                    tr.className = 'empty-row';
                    const td = document.createElement('td');
                    td.colSpan = 8;
                    td.textContent = 'Tidak ada data kelas yang sesuai dengan pencarian atau filter.';
                    tr.appendChild(td);
                    tbody.appendChild(tr);
                } else {
                    visibleRows.forEach((k, idx) => {
                        const tr = document.createElement('tr');
                        tr.dataset.id = k.id;

                        const tdNo = document.createElement('td');
                        tdNo.textContent = startIndex + idx + 1;
                        const tdNama = document.createElement('td');
                        tdNama.className = 'cell-strong';
                        tdNama.textContent = k.nama || '-';
                        const tdTingkat = document.createElement('td');
                        tdTingkat.textContent = k.tingkat || '-';
                        const tdWali = document.createElement('td');
                        tdWali.textContent = k.wali || '-';
                        const tdJumlah = document.createElement('td');
                        tdJumlah.textContent = (Number(k.jumlah) || 0) + ' siswa';
                        const tdRuang = document.createElement('td');
                        tdRuang.textContent = k.ruang || '-';
                        const tdStatus = document.createElement('td');
                        tdStatus.appendChild(makeBadge(k.status));

                        const tdAksi = document.createElement('td');
                        tdAksi.className = 'td-right';
                        const wrap = document.createElement('div');
                        wrap.className = 'row-actions';

                        const detailBtn = document.createElement('button');
                        detailBtn.type = 'button';
                        detailBtn.className = 'btn btn--outline btn--sm';
                        detailBtn.textContent = 'Lihat Detail';
                        detailBtn.addEventListener('click', () => openDetail(k.id));

                        const editBtn = document.createElement('button');
                        editBtn.type = 'button';
                        editBtn.className = 'btn btn--soft btn--sm';
                        editBtn.textContent = 'Edit';
                        editBtn.addEventListener('click', () => openForm(k.id));

                        wrap.append(detailBtn, editBtn);
                        tdAksi.appendChild(wrap);
                        tr.append(tdNo, tdNama, tdTingkat, tdWali, tdJumlah, tdRuang, tdStatus, tdAksi);
                        tbody.appendChild(tr);
                    });
                }

                if (countLabel) countLabel.textContent = 'Menampilkan ' + filtered.length + ' kelas';
                if (totalChip) totalChip.textContent = 'Total Kelas Terdaftar: ' + kelasList.length;
                if (footerTotal) {
                    footerTotal.textContent = filtered.length
                        ? 'Menampilkan ' + (startIndex + 1) + '-' + Math.min(startIndex + visibleRows.length, filtered.length) + ' dari ' + filtered.length + ' kelas'
                        : 'dari 0 kelas';
                }
                renderPagination(totalPages);
            }

            const exportButton = document.getElementById('dk-export');
            exportButton?.addEventListener('click', function () {
                const filtered = getFilteredKelas();
                if (!filtered.length) {
                    alert('Tidak ada data kelas untuk diekspor.');
                    return;
                }

                const headers = ['Nama Kelas', 'Tingkat', 'Wali Kelas', 'Jumlah Siswa', 'Ruang Kelas', 'Status'];
                function escapeCsv(value) {
                    return '"' + String(value ?? '').replace(/"/g, '""') + '"';
                }

                const rows = filtered.map(k => [k.nama, k.tingkat, k.wali, k.jumlah, k.ruang, k.status]);
                const csvContent = [headers, ...rows].map(row => row.map(escapeCsv).join(';')).join('\r\n');
                const blob = new Blob(['\uFEFF' + csvContent], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = 'Data_Kelas.csv';
                document.body.appendChild(link);
                link.click();
                link.remove();
                window.setTimeout(() => URL.revokeObjectURL(url), 1000);
            });

            function closeModal(id) {
                document.getElementById(id)?.classList.remove('is-open');
            }

            function openDetail(id) {
                const k = kelasList.find(item => String(item.id) === String(id));
                if (!k) return;

                activeDetailId = k.id;
                const fields = {
                    'md-nama': k.nama,
                    'md-tingkat': k.tingkat,
                    'md-wali': k.wali,
                    'md-jumlah': (Number(k.jumlah) || 0) + ' siswa',
                    'md-ruang': k.ruang
                };
                Object.entries(fields).forEach(([fieldId, value]) => {
                    const element = document.getElementById(fieldId);
                    if (element) element.textContent = value ?? '-';
                });

                const statusWrap = document.getElementById('md-status');
                if (statusWrap) {
                    statusWrap.innerHTML = '';
                    statusWrap.appendChild(makeBadge(k.status));
                }
                document.getElementById('detail-modal')?.classList.add('is-open');
            }

            function openForm(id) {
                const isEdit = id !== null && id !== undefined && id !== '';
                const title = document.getElementById('form-modal-title');
                const submitButton = document.getElementById('f-submit-btn');
                if (title) title.textContent = isEdit ? 'Edit Data Kelas' : 'Tambah Kelas';
                if (submitButton) submitButton.textContent = isEdit ? 'Simpan Perubahan' : 'Simpan Kelas';

                if (isEdit) {
                    const k = kelasList.find(item => String(item.id) === String(id));
                    if (!k) return;
                    document.getElementById('f-id').value = k.id;
                    document.getElementById('f-nama').value = k.nama || '';
                    document.getElementById('f-tingkat').value = k.tingkat || 'X';
                    document.getElementById('f-wali').value = k.wali || '';
                    document.getElementById('f-jumlah').value = Number(k.jumlah) || 0;
                    document.getElementById('f-ruang').value = k.ruang || '';
                    document.getElementById('f-status').value = k.status || 'Aktif';
                } else {
                    form?.reset();
                    document.getElementById('f-id').value = '';
                    document.getElementById('f-jumlah').value = 30;
                    document.getElementById('f-status').value = 'Aktif';
                }
                document.getElementById('form-modal')?.classList.add('is-open');
            }

            document.getElementById('btn-tambah-kelas')?.addEventListener('click', () => openForm(null));
            document.getElementById('md-edit-btn')?.addEventListener('click', () => {
                closeModal('detail-modal');
                if (activeDetailId !== null) openForm(activeDetailId);
            });

            form?.addEventListener('submit', function (event) {
                event.preventDefault();

                const idVal = document.getElementById('f-id').value;
                const payload = {
                    nama: document.getElementById('f-nama').value.trim(),
                    tingkat: document.getElementById('f-tingkat').value,
                    wali: document.getElementById('f-wali').value.trim(),
                    jumlah: Number(document.getElementById('f-jumlah').value),
                    ruang: document.getElementById('f-ruang').value.trim(),
                    status: document.getElementById('f-status').value
                };

                if (!payload.nama || !payload.wali || !payload.ruang) {
                    notify('Nama kelas, wali kelas, dan ruang kelas wajib diisi.');
                    return;
                }
                if (!Number.isInteger(payload.jumlah) || payload.jumlah < 0) {
                    notify('Jumlah siswa harus berupa bilangan bulat minimal 0.');
                    return;
                }

                const duplicate = kelasList.some(item =>
                    String(item.id) !== String(idVal) &&
                    String(item.nama || '').trim().toLowerCase() === payload.nama.toLowerCase()
                );
                if (duplicate) {
                    notify('Nama kelas sudah terdaftar. Gunakan nama kelas lain.');
                    return;
                }

                if (idVal) {
                    const index = kelasList.findIndex(item => String(item.id) === String(idVal));
                    if (index === -1) {
                        notify('Data kelas tidak ditemukan.');
                        return;
                    }
                    kelasList[index] = { ...kelasList[index], ...payload };
                    notify('Data kelas berhasil diperbarui pada tampilan ini.');
                } else {
                    kelasList.push({ id: nextId++, ...payload });
                    notify('Kelas berhasil ditambahkan pada tampilan ini.');
                }

                currentPage = 1;
                renderTable();
                closeModal('form-modal');
            });

            [searchInput, tingkatSelect, statusSelect].forEach(element => {
                if (!element) return;
                element.addEventListener('input', () => {
                    currentPage = 1;
                    renderTable();
                });
                element.addEventListener('change', () => {
                    currentPage = 1;
                    renderTable();
                });
            });

            resetBtn?.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (tingkatSelect) tingkatSelect.value = '';
                if (statusSelect) statusSelect.value = '';
                currentPage = 1;
                renderTable();
            });

            document.querySelectorAll('[data-close-modal]').forEach(button => {
                button.addEventListener('click', () => closeModal(button.dataset.closeModal));
            });
            ['detail-modal', 'form-modal'].forEach(id => {
                const modal = document.getElementById(id);
                modal?.addEventListener('click', event => {
                    if (event.target === modal) closeModal(id);
                });
            });
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    closeModal('detail-modal');
                    closeModal('form-modal');
                }
            });

            renderTable();
        })();
    </script>
@endpush
