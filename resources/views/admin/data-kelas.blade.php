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
    @if (session('success'))
        <div style="padding:12px 16px;background:#DCFCE7;color:#166534;border-radius:8px;margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="padding:12px 16px;background:#FEE2E2;color:#991B1B;border-radius:8px;margin-bottom:16px;">
            <strong>Data belum berhasil disimpan:</strong>
            <ul style="margin:8px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="page-header">
        <div>
            <h1 class="page-title">Data Kelas</h1>
            <p class="page-subtitle">Kelola data kelas sebagai dasar penempatan siswa, jadwal pelajaran, dan monitoring kegiatan belajar mengajar.</p>
        </div>
        <span class="info-chip">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>
            </svg>
            <span id="total-kelas-chip">Total Kelas Terdaftar: {{ $kelasList->count() }}</span>
        </span>
    </section>

    <section class="card" aria-labelledby="daftar-kelas-heading">
        <div class="card-head">
            <div class="card-title-group">
                <h2 id="daftar-kelas-heading" class="card-title">Daftar Data Kelas</h2>
                <span class="count-label" id="dk-count">Menampilkan {{ $kelasList->count() }} kelas</span>
            </div>
            <div class="card-actions">
                <button type="button" class="btn btn--outline-primary" id="dk-export">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M8 13h2M14 13h2M8 17h2M14 17h2"/></svg>
                    <span>Unduh Excel</span>
                </button>
                <button type="button" class="btn btn--primary" id="btn-tambah-kelas">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5v14"/></svg>
                    <span>Tambah Kelas</span>
                </button>
            </div>
        </div>

        <div class="filter-bar-4">
            <div class="control-wrap">
                <svg class="control-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input id="dk-search" type="search" class="control control--search" placeholder="Cari nama kelas atau wali kelas">
            </div>
            <select id="dk-tingkat" class="control" aria-label="Filter tingkat">
                <option value="">Semua Tingkat</option><option value="X">X</option><option value="XI">XI</option><option value="XII">XII</option>
            </select>
            <select id="dk-status" class="control" aria-label="Filter status kelas">
                <option value="">Semua Status</option><option value="Aktif">Aktif</option><option value="Tidak Aktif">Tidak Aktif</option>
            </select>
            <button type="button" id="dk-reset" class="btn btn--outline" style="height:40px;">Reset Filter</button>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead><tr><th style="width:52px;">No.</th><th>Nama Kelas</th><th>Tingkat</th><th>Wali Kelas</th><th>Jumlah Siswa</th><th>Ruang Kelas</th><th>Status</th><th class="th-right">Aksi</th></tr></thead>
                <tbody id="dk-tbody">
                    @forelse ($kelasList as $idx => $k)
                        <tr data-id="{{ $k['id'] }}">
                            <td>{{ $idx + 1 }}</td><td class="cell-strong">{{ $k['nama'] }}</td><td>{{ $k['tingkat'] }}</td><td>{{ $k['wali'] }}</td><td>{{ $k['jumlah'] }} siswa</td><td>{{ $k['ruang'] }}</td>
                            <td><x-status-badge :status="$k['status']" :dot="true" /></td>
                            <td class="td-right"><div class="row-actions"><button type="button" class="btn btn--outline btn--sm" data-detail="{{ $k['id'] }}">Lihat Detail</button><button type="button" class="btn btn--soft btn--sm" data-edit="{{ $k['id'] }}">Edit</button></div></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="8">Belum ada data kelas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <div class="page-size"><span>Tampilkan</span><span class="page-size__box">10</span><span id="dk-footer-total">dari {{ $kelasList->count() }} kelas</span></div>
            <div class="pagination" id="dk-pagination" aria-label="Navigasi halaman"></div>
        </div>
    </section>

    <div id="detail-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="detail-title">
        <div class="modal modal-wide">
            <div class="modal__head"><h3 id="detail-title" class="modal__title">Detail Data Kelas</h3><button type="button" class="modal__close" data-close-modal="detail-modal" aria-label="Tutup"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg></button></div>
            <div class="modal__body"><dl class="detail-list"><dt>Nama Kelas</dt><dd id="md-nama">-</dd><dt>Tingkat</dt><dd id="md-tingkat">-</dd><dt>Wali Kelas</dt><dd id="md-wali">-</dd><dt>Jumlah Siswa</dt><dd id="md-jumlah">-</dd><dt>Ruang Kelas</dt><dd id="md-ruang">-</dd><dt>Status</dt><dd id="md-status">-</dd></dl></div>
            <div class="modal__foot"><button type="button" class="btn btn--outline" data-close-modal="detail-modal">Tutup</button><button type="button" class="btn btn--primary" id="md-edit-btn">Edit Data</button></div>
        </div>
    </div>

    <div id="form-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="form-modal-title">
        <div class="modal modal-wide">
            <div class="modal__head"><h3 id="form-modal-title" class="modal__title">Tambah Kelas</h3><button type="button" class="modal__close" data-close-modal="form-modal" aria-label="Tutup"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg></button></div>
            <form id="kelas-form" method="POST" action="{{ route('admin.data-kelas.store') }}">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                <div class="modal__body">
                    <div class="form-grid">
                        <div class="form-field"><label for="f-nama" class="form-label">Nama Kelas</label><input id="f-nama" name="nama_kelas" type="text" class="control" placeholder="Contoh: X C" maxlength="50" value="{{ old('nama_kelas') }}" required></div>
                        <div class="form-field"><label for="f-tingkat" class="form-label">Tingkat</label><select id="f-tingkat" name="tingkat" class="control" required><option value="X" @selected(old('tingkat', 'X') === 'X')>X</option><option value="XI" @selected(old('tingkat') === 'XI')>XI</option><option value="XII" @selected(old('tingkat') === 'XII')>XII</option></select></div>
                        <div class="form-field form-field--full"><label for="f-wali" class="form-label">Wali Kelas</label><select id="f-wali" name="id_wali_kelas" class="control"><option value="">Belum ditentukan</option>@foreach ($guruOptions as $guru)<option value="{{ $guru->id_guru }}" @selected((string) old('id_wali_kelas') === (string) $guru->id_guru)>{{ $guru->nama_guru }}</option>@endforeach</select></div>
                        <div class="form-field"><label for="f-ruang" class="form-label">Ruang Kelas</label><input id="f-ruang" name="ruang_kelas" type="text" class="control" placeholder="Contoh: Ruang 103" maxlength="50" value="{{ old('ruang_kelas') }}" required></div>
                        <div class="form-field"><label for="f-status" class="form-label">Status</label><select id="f-status" name="status_kelas" class="control" required><option value="Aktif" @selected(old('status_kelas', 'Aktif') === 'Aktif')>Aktif</option><option value="Tidak Aktif" @selected(old('status_kelas') === 'Tidak Aktif')>Tidak Aktif</option></select></div>
                    </div>
                </div>
                <div class="modal__foot"><button type="button" class="btn btn--outline" data-close-modal="form-modal">Batal</button><button type="submit" class="btn btn--primary" id="f-submit-btn">Simpan</button></div>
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

    function filteredKelas() {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const tingkat = tingkatSelect?.value || '';
        const status = statusSelect?.value || '';
        return kelasList.filter(k => {
            const hay = [k.nama, k.wali, k.ruang].join(' ').toLowerCase();
            return (!q || hay.includes(q)) && (!tingkat || k.tingkat === tingkat) && (!status || k.status === status);
        });
    }

    function renderPagination(totalPages) {
        if (!pagination) return;
        pagination.innerHTML = '';
        const addButton = (label, page, disabled, active) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'page-btn' + (active ? ' page-btn--active' : '');
            button.textContent = label;
            button.disabled = disabled;
            button.addEventListener('click', () => { if (!disabled) { currentPage = page; renderTable(); } });
            pagination.appendChild(button);
        };
        addButton('Sebelumnya', currentPage - 1, currentPage <= 1, false);
        if (totalPages > 0) for (let p = 1; p <= totalPages; p++) addButton(String(p), p, false, p === currentPage);
        else addButton('1', 1, true, true);
        addButton('Berikutnya', currentPage + 1, currentPage >= totalPages, false);
    }

    function renderTable() {
        const filtered = filteredKelas();
        const totalPages = Math.ceil(filtered.length / pageSize);
        if (currentPage > totalPages) currentPage = Math.max(totalPages, 1);
        const start = (currentPage - 1) * pageSize;
        const visible = filtered.slice(start, start + pageSize);
        tbody.innerHTML = '';
        if (!visible.length) {
            const tr = document.createElement('tr'); tr.className = 'empty-row';
            const td = document.createElement('td'); td.colSpan = 8; td.textContent = 'Tidak ada data kelas yang sesuai dengan pencarian atau filter.';
            tr.appendChild(td); tbody.appendChild(tr);
        } else {
            visible.forEach((k, index) => {
                const tr = document.createElement('tr');
                const values = [start + index + 1, k.nama, k.tingkat, k.wali, (Number(k.jumlah) || 0) + ' siswa', k.ruang];
                values.forEach((value, i) => { const td = document.createElement('td'); td.textContent = value ?? '-'; if (i === 1) td.className = 'cell-strong'; tr.appendChild(td); });
                const statusTd = document.createElement('td'); statusTd.appendChild(makeBadge(k.status)); tr.appendChild(statusTd);
                const actionTd = document.createElement('td'); actionTd.className = 'td-right';
                const wrap = document.createElement('div'); wrap.className = 'row-actions';
                const detail = document.createElement('button'); detail.type = 'button'; detail.className = 'btn btn--outline btn--sm'; detail.textContent = 'Lihat Detail'; detail.addEventListener('click', () => openDetail(k.id));
                const edit = document.createElement('button'); edit.type = 'button'; edit.className = 'btn btn--soft btn--sm'; edit.textContent = 'Edit'; edit.addEventListener('click', () => openForm(k.id));
                wrap.append(detail, edit); actionTd.appendChild(wrap); tr.appendChild(actionTd); tbody.appendChild(tr);
            });
        }
        countLabel.textContent = 'Menampilkan ' + filtered.length + ' kelas';
        totalChip.textContent = 'Total Kelas Terdaftar: ' + kelasList.length;
        footerTotal.textContent = filtered.length ? 'Menampilkan ' + (start + 1) + '-' + Math.min(start + visible.length, filtered.length) + ' dari ' + filtered.length + ' kelas' : 'dari 0 kelas';
        renderPagination(totalPages);
    }

    function closeModal(id) { document.getElementById(id)?.classList.remove('is-open'); }

    function openDetail(id) {
        const k = kelasList.find(item => String(item.id) === String(id));
        if (!k) return;
        activeDetailId = k.id;
        const fields = { 'md-nama': k.nama, 'md-tingkat': k.tingkat, 'md-wali': k.wali, 'md-jumlah': k.jumlah + ' siswa', 'md-ruang': k.ruang };
        Object.entries(fields).forEach(([id, value]) => { const el = document.getElementById(id); if (el) el.textContent = value ?? '-'; });
        const status = document.getElementById('md-status'); status.innerHTML = ''; status.appendChild(makeBadge(k.status));
        document.getElementById('detail-modal').classList.add('is-open');
    }

    function openForm(id) {
        const editing = id !== null && id !== undefined && id !== '';
        form.reset();
        form.action = editing ? @json(route('admin.data-kelas')) + '/' + encodeURIComponent(id) : @json(route('admin.data-kelas.store'));
        document.getElementById('form-method').value = editing ? 'PUT' : 'POST';
        document.getElementById('form-modal-title').textContent = editing ? 'Edit Data Kelas' : 'Tambah Kelas';
        document.getElementById('f-submit-btn').textContent = editing ? 'Simpan Perubahan' : 'Simpan Kelas';
        if (editing) {
            const k = kelasList.find(item => String(item.id) === String(id));
            if (!k) return;
            document.getElementById('f-nama').value = k.nama || '';
            document.getElementById('f-tingkat').value = k.tingkat || 'X';
            document.getElementById('f-wali').value = k.id_wali_kelas || '';
            document.getElementById('f-ruang').value = k.ruang || '';
            document.getElementById('f-status').value = k.status || 'Aktif';
        }
        document.getElementById('form-modal').classList.add('is-open');
    }

    document.getElementById('btn-tambah-kelas')?.addEventListener('click', () => openForm(null));
    document.getElementById('md-edit-btn')?.addEventListener('click', () => { closeModal('detail-modal'); if (activeDetailId !== null) openForm(activeDetailId); });

    document.getElementById('dk-export')?.addEventListener('click', () => {
        const rows = filteredKelas();
        if (!rows.length) { alert('Tidak ada data kelas untuk diekspor.'); return; }
        const quote = value => '"' + String(value ?? '').replace(/"/g, '""') + '"';
        const data = [['Nama Kelas', 'Tingkat', 'Wali Kelas', 'Jumlah Siswa', 'Ruang Kelas', 'Status'], ...rows.map(k => [k.nama, k.tingkat, k.wali, k.jumlah, k.ruang, k.status])];
        const blob = new Blob(['\uFEFF' + data.map(row => row.map(quote).join(';')).join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob); const link = document.createElement('a'); link.href = url; link.download = 'Data_Kelas.csv'; document.body.appendChild(link); link.click(); link.remove(); URL.revokeObjectURL(url);
    });

    [searchInput, tingkatSelect, statusSelect].forEach(el => {
        el?.addEventListener('input', () => { currentPage = 1; renderTable(); });
        el?.addEventListener('change', () => { currentPage = 1; renderTable(); });
    });
    resetBtn?.addEventListener('click', () => { searchInput.value = ''; tingkatSelect.value = ''; statusSelect.value = ''; currentPage = 1; renderTable(); });
    document.querySelectorAll('[data-close-modal]').forEach(button => button.addEventListener('click', () => closeModal(button.dataset.closeModal)));
    ['detail-modal', 'form-modal'].forEach(id => document.getElementById(id)?.addEventListener('click', event => { if (event.target.id === id) closeModal(id); }));
    document.addEventListener('keydown', event => { if (event.key === 'Escape') { closeModal('detail-modal'); closeModal('form-modal'); } });

    @if ($errors->any())
        document.getElementById('form-modal')?.classList.add('is-open');
    @endif
    renderTable();
})();
</script>
@endpush
