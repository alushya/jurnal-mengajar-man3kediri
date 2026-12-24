@extends('layouts.admin', ['activeMenu' => 'data-siswa'])

@section('title', 'Data Siswa')
@section('breadcrumb_parent', 'Data Master')
@section('breadcrumb', 'Data Siswa')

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

    .info-chip svg {
        width: 15px;
        height: 15px;
    }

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

    /* Filter Toolbar (4 controls) */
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

    .control--search {
        padding-left: 36px;
    }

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
        min-width: 860px;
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
    .cell-num { font-variant-numeric: tabular-nums; white-space: nowrap; }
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

    .page-size {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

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

    .pagination {
        display: flex;
        align-items: center;
        gap: 6px;
    }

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
        transition: background-color 140ms ease;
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
    .modal-wide { max-width: 540px; }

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

    .form-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-field--full { grid-column: 1 / -1; }

    .form-label {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--color-neutral-800);
    }

    @media (max-width: 1100px) {
        .filter-bar-4 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 720px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
@endpush

@section('content')
    @php
        $siswaList = $siswaList ?? [
            ['id' => 1, 'nisn' => '0061234567', 'nama' => 'Andi Pratama', 'jk' => 'Laki-laki', 'kelas' => 'X A', 'telepon' => '081234560001', 'status' => 'Aktif'],
            ['id' => 2, 'nisn' => '0061234568', 'nama' => 'Putri Maharani', 'jk' => 'Perempuan', 'kelas' => 'X A', 'telepon' => '081234560002', 'status' => 'Aktif'],
            ['id' => 3, 'nisn' => '0061234569', 'nama' => 'Rizky Ramadhan', 'jk' => 'Laki-laki', 'kelas' => 'X B', 'telepon' => '081234560003', 'status' => 'Aktif'],
            ['id' => 4, 'nisn' => '0061234570', 'nama' => 'Nabila Putri', 'jk' => 'Perempuan', 'kelas' => 'XI A', 'telepon' => '081234560004', 'status' => 'Aktif'],
            ['id' => 5, 'nisn' => '0061234571', 'nama' => 'Fajar Nugroho', 'jk' => 'Laki-laki', 'kelas' => 'XI B', 'telepon' => '081234560005', 'status' => 'Aktif'],
            ['id' => 6, 'nisn' => '0061234572', 'nama' => 'Aulia Rahma', 'jk' => 'Perempuan', 'kelas' => 'XII A', 'telepon' => '-', 'status' => 'Tidak Aktif'],
            ['id' => 7, 'nisn' => '0061234573', 'nama' => 'Bagus Setiawan', 'jk' => 'Laki-laki', 'kelas' => 'XII B', 'telepon' => '081234560007', 'status' => 'Aktif'],
        ];

        $kelasOptions = collect($siswaList)->pluck('kelas')->unique()->sort()->values();
    @endphp

    {{-- Header Halaman --}}
    <section class="page-header">
        <div>
            <h1 class="page-title">Data Siswa</h1>
            <p class="page-subtitle">Kelola data identitas siswa dan penempatan siswa pada kelas.</p>
        </div>

        <span class="info-chip">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/>
                <path d="M22 10v6"/>
                <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>
            </svg>
            <span id="total-siswa-chip">Total Siswa Terdaftar: {{ count($siswaList) }}</span>
        </span>
    </section>

    {{-- Kartu Daftar Data Siswa --}}
    <section class="card" aria-labelledby="daftar-siswa-heading">
        <div class="card-head">
            <div class="card-title-group">
                <h2 id="daftar-siswa-heading" class="card-title">Daftar Data Siswa</h2>
                <span class="count-label" id="ds-count">Menampilkan {{ count($siswaList) }} siswa</span>
            </div>

            <div class="card-actions">
                <button type="button" class="btn btn--outline-primary" id="ds-export">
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
                <button type="button" class="btn btn--primary" id="btn-tambah-siswa">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="M12 5v14"/>
                    </svg>
                    <span>Tambah Siswa</span>
                </button>
            </div>
        </div>

        <div class="filter-bar-4">
            <div class="control-wrap">
                <svg class="control-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input id="ds-search" type="search" class="control control--search" placeholder="Cari nama siswa atau NISN">
            </div>

            <select id="ds-kelas" class="control" aria-label="Filter kelas">
                <option value="">Semua Kelas</option>
                @foreach ($kelasOptions as $kelas)
                    <option value="{{ $kelas }}">{{ $kelas }}</option>
                @endforeach
            </select>

            <select id="ds-status" class="control" aria-label="Filter status siswa">
                <option value="">Semua Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
            </select>

            <button type="button" id="ds-reset" class="btn btn--outline" style="height: 40px;">Reset Filter</button>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 52px;">No.</th>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas</th>
                        <th>Nomor Telepon</th>
                        <th>Status Siswa</th>
                        <th class="th-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="ds-tbody">
                    @foreach ($siswaList as $idx => $s)
                        <tr
                            data-id="{{ $s['id'] }}"
                            data-search="{{ strtolower($s['nama'] . ' ' . $s['nisn']) }}"
                            data-kelas="{{ $s['kelas'] }}"
                            data-status="{{ $s['status'] }}"
                        >
                            <td>{{ $idx + 1 }}</td>
                            <td class="cell-num">{{ $s['nisn'] }}</td>
                            <td class="cell-strong">{{ $s['nama'] }}</td>
                            <td>{{ $s['jk'] }}</td>
                            <td>{{ $s['kelas'] }}</td>
                            <td class="cell-num">{{ $s['telepon'] }}</td>
                            <td><x-status-badge :status="$s['status']" :dot="true" /></td>
                            <td class="td-right">
                                <div class="row-actions">
                                    <button type="button" class="btn btn--outline btn--sm" data-detail="{{ $s['id'] }}">Lihat Detail</button>
                                    <button type="button" class="btn btn--soft btn--sm" data-edit="{{ $s['id'] }}">Edit</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <tr id="ds-empty" class="empty-row" style="display: none;">
                        <td colspan="8">Tidak ada data siswa yang sesuai dengan pencarian atau filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div class="page-size">
                <span>Tampilkan</span>
                <span class="page-size__box">10</span>
                <span id="ds-footer-total">dari {{ count($siswaList) }} siswa</span>
            </div>
            <div class="pagination" aria-label="Navigasi halaman">
                <button type="button" class="page-btn" data-soon="Halaman sebelumnya">Sebelumnya</button>
                <button type="button" class="page-btn page-btn--active">1</button>
                <button type="button" class="page-btn" data-soon="Halaman berikutnya">Berikutnya</button>
            </div>
        </div>
    </section>

    {{-- Modal Detail Siswa --}}
    <div id="detail-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="detail-title">
        <div class="modal modal-wide">
            <div class="modal__head">
                <h3 id="detail-title" class="modal__title">Detail Data Siswa</h3>
                <button type="button" class="modal__close" data-close-modal="detail-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal__body">
                <dl class="detail-list">
                    <dt>NISN</dt>
                    <dd id="md-nisn">-</dd>
                    <dt>Nama Siswa</dt>
                    <dd id="md-nama">-</dd>
                    <dt>Jenis Kelamin</dt>
                    <dd id="md-jk">-</dd>
                    <dt>Kelas</dt>
                    <dd id="md-kelas">-</dd>
                    <dt>Nomor Telepon</dt>
                    <dd id="md-telepon">-</dd>
                    <dt>Status Siswa</dt>
                    <dd id="md-status">-</dd>
                </dl>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" data-close-modal="detail-modal">Tutup</button>
                <button type="button" class="btn btn--primary" id="md-edit-btn">Edit Data</button>
            </div>
        </div>
    </div>

    {{-- Modal Tambah / Edit Siswa --}}
    <div id="form-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="form-modal-title">
        <div class="modal modal-wide">
            <div class="modal__head">
                <h3 id="form-modal-title" class="modal__title">Tambah Siswa</h3>
                <button type="button" class="modal__close" data-close-modal="form-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
            <form id="siswa-form">
                <div class="modal__body">
                    <input type="hidden" id="f-id" value="">
                    <div class="form-grid">
                        <div class="form-field form-field--full">
                            <label for="f-nama" class="form-label">Nama Lengkap Siswa</label>
                            <input id="f-nama" type="text" class="control" placeholder="Contoh: Muhammad Rayhan" required>
                        </div>
                        <div class="form-field">
                            <label for="f-nisn" class="form-label">NISN</label>
                            <input id="f-nisn" type="text" class="control" placeholder="10 digit NISN" inputmode="numeric" maxlength="10" pattern="[0-9]{10}" required>
                        </div>
                        <div class="form-field">
                            <label for="f-jk" class="form-label">Jenis Kelamin</label>
                            <select id="f-jk" class="control">
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="f-kelas" class="form-label">Kelas</label>
                            <input id="f-kelas" type="text" class="control" placeholder="Contoh: X A" required>
                        </div>
                        <div class="form-field">
                            <label for="f-telepon" class="form-label">Nomor Telepon</label>
                            <input id="f-telepon" type="text" class="control" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="form-field form-field--full">
                            <label for="f-status" class="form-label">Status Siswa</label>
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
            const siswaList = @json($siswaList);
            let nextId = siswaList.reduce((maxId, item) => Math.max(maxId, Number(item.id) || 0), 0) + 1;
            let activeDetailId = null;

            const searchInput = document.getElementById('ds-search');
            const kelasSelect = document.getElementById('ds-kelas');
            const statusSelect = document.getElementById('ds-status');
            const resetBtn = document.getElementById('ds-reset');
            const tbody = document.getElementById('ds-tbody');
            const countLabel = document.getElementById('ds-count');
            const totalChip = document.getElementById('total-siswa-chip');
            const footerTotal = document.getElementById('ds-footer-total');

            function makeBadge(status) {
                const span = document.createElement('span');
                span.className = 'status-badge ' + (status === 'Aktif' ? 'badge--success' : 'badge--neutral');
                const dot = document.createElement('span');
                dot.className = 'status-badge__dot';
                const text = document.createElement('span');
                text.textContent = status;
                span.append(dot, text);
                return span;
            }

            function syncKelasOptions() {
                if (!kelasSelect) return;
                const current = kelasSelect.value;
                const classes = Array.from(new Set(siswaList.map(s => s.kelas))).sort();
                kelasSelect.innerHTML = '<option value="">Semua Kelas</option>';
                classes.forEach(c => {
                    const opt = document.createElement('option');
                    opt.value = c;
                    opt.textContent = c;
                    kelasSelect.appendChild(opt);
                });
                if (classes.includes(current)) kelasSelect.value = current;
            }

            function renderTable() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const kelas = kelasSelect?.value || '';
                const status = statusSelect?.value || '';

                const filtered = siswaList.filter(s => {
                    const hay = (s.nama + ' ' + s.nisn).toLowerCase();
                    return (!q || hay.includes(q))
                        && (!kelas || s.kelas === kelas)
                        && (!status || s.status === status);
                });

                if (!tbody) return;
                tbody.innerHTML = '';

                if (!filtered.length) {
                    const tr = document.createElement('tr');
                    tr.className = 'empty-row';
                    const td = document.createElement('td');
                    td.colSpan = 8;
                    td.textContent = 'Tidak ada data siswa yang sesuai dengan pencarian atau filter.';
                    tr.appendChild(td);
                    tbody.appendChild(tr);
                } else {
                    filtered.forEach((s, idx) => {
                        const tr = document.createElement('tr');
                        tr.dataset.id = s.id;

                        const tdNo = document.createElement('td');
                        tdNo.textContent = idx + 1;

                        const tdNisn = document.createElement('td');
                        tdNisn.className = 'cell-num';
                        tdNisn.textContent = s.nisn;

                        const tdNama = document.createElement('td');
                        tdNama.className = 'cell-strong';
                        tdNama.textContent = s.nama;

                        const tdJk = document.createElement('td');
                        tdJk.textContent = s.jk;

                        const tdKelas = document.createElement('td');
                        tdKelas.textContent = s.kelas;

                        const tdTelp = document.createElement('td');
                        tdTelp.className = 'cell-num';
                        tdTelp.textContent = s.telepon || '-';

                        const tdStatus = document.createElement('td');
                        tdStatus.appendChild(makeBadge(s.status));

                        const tdAksi = document.createElement('td');
                        tdAksi.className = 'td-right';
                        const wrap = document.createElement('div');
                        wrap.className = 'row-actions';

                        const detailBtn = document.createElement('button');
                        detailBtn.type = 'button';
                        detailBtn.className = 'btn btn--outline btn--sm';
                        detailBtn.textContent = 'Lihat Detail';
                        detailBtn.addEventListener('click', () => openDetail(s.id));

                        const editBtn = document.createElement('button');
                        editBtn.type = 'button';
                        editBtn.className = 'btn btn--soft btn--sm';
                        editBtn.textContent = 'Edit';
                        editBtn.addEventListener('click', () => openForm(s.id));

                        wrap.append(detailBtn, editBtn);
                        tdAksi.appendChild(wrap);
                        tr.append(tdNo, tdNisn, tdNama, tdJk, tdKelas, tdTelp, tdStatus, tdAksi);
                        tbody.appendChild(tr);
                    });
                }

                if (countLabel) countLabel.textContent = 'Menampilkan ' + filtered.length + ' siswa';
                if (totalChip) totalChip.textContent = 'Total Siswa Terdaftar: ' + siswaList.length;
                if (footerTotal) footerTotal.textContent = 'dari ' + siswaList.length + ' siswa';
            }

            // Export Data Siswa sesuai pencarian dan filter yang sedang dipilih
            const exportButton = document.getElementById('ds-export');

            function getFilteredSiswa() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const kelas = kelasSelect?.value || '';
                const status = statusSelect?.value || '';

                return siswaList.filter(function (s) {
                    const hay = (s.nama + ' ' + s.nisn).toLowerCase();

                    return (!q || hay.includes(q))
                        && (!kelas || s.kelas === kelas)
                        && (!status || s.status === status);
                });
            }

            exportButton?.addEventListener('click', function () {
                const filtered = getFilteredSiswa();

                if (filtered.length === 0) {
                    alert('Tidak ada data siswa untuk diekspor.');
                    return;
                }

                const headers = [
                    'NISN',
                    'Nama Siswa',
                    'Jenis Kelamin',
                    'Kelas',
                    'Nomor Telepon',
                    'Status Siswa'
                ];

                function escapeCsv(value) {
                    return '"' + String(value ?? '').replace(/"/g, '""') + '"';
                }

                const rows = filtered.map(function (s) {
                    return [
                        s.nisn,
                        s.nama,
                        s.jk,
                        s.kelas,
                        s.telepon || '-',
                        s.status
                    ];
                });

                const csvContent = [
                    headers.map(escapeCsv).join(';'),
                    ...rows.map(function (row) {
                        return row.map(escapeCsv).join(';');
                    })
                ].join('\r\n');

                const blob = new Blob(
                    ['\uFEFF' + csvContent],
                    { type: 'text/csv;charset=utf-8;' }
                );

                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = 'Data_Siswa.csv';

                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                window.setTimeout(function () {
                    URL.revokeObjectURL(url);
                }, 1000);
            });

            function closeModal(id) {
                document.getElementById(id)?.classList.remove('is-open');
            }

            function openDetail(id) {
                const s = siswaList.find(item => item.id === id);
                if (!s) return;
                activeDetailId = id;
                document.getElementById('md-nisn').textContent = s.nisn;
                document.getElementById('md-nama').textContent = s.nama;
                document.getElementById('md-jk').textContent = s.jk;
                document.getElementById('md-kelas').textContent = s.kelas;
                document.getElementById('md-telepon').textContent = s.telepon || '-';
                const stWrap = document.getElementById('md-status');
                stWrap.innerHTML = '';
                stWrap.appendChild(makeBadge(s.status));
                document.getElementById('detail-modal').classList.add('is-open');
            }

            function openForm(id) {
                const isEdit = Boolean(id);
                document.getElementById('form-modal-title').textContent = isEdit ? 'Edit Data Siswa' : 'Tambah Siswa';
                document.getElementById('f-submit-btn').textContent = isEdit ? 'Simpan Perubahan' : 'Simpan Siswa';

                if (isEdit) {
                    const s = siswaList.find(item => item.id === id);
                    if (!s) return;
                    document.getElementById('f-id').value = s.id;
                    document.getElementById('f-nama').value = s.nama;
                    document.getElementById('f-nisn').value = s.nisn;
                    document.getElementById('f-jk').value = s.jk;
                    document.getElementById('f-kelas').value = s.kelas;
                    document.getElementById('f-telepon').value = s.telepon === '-' ? '' : s.telepon;
                    document.getElementById('f-status').value = s.status;
                } else {
                    document.getElementById('siswa-form').reset();
                    document.getElementById('f-id').value = '';
                    document.getElementById('f-jk').value = 'Laki-laki';
                    document.getElementById('f-status').value = 'Aktif';
                }

                document.getElementById('form-modal').classList.add('is-open');
            }

            document.querySelectorAll('[data-detail]').forEach(btn => {
                btn.addEventListener('click', () => openDetail(Number(btn.dataset.detail)));
            });
            document.querySelectorAll('[data-edit]').forEach(btn => {
                btn.addEventListener('click', () => openForm(Number(btn.dataset.edit)));
            });

            document.getElementById('btn-tambah-siswa')?.addEventListener('click', () => openForm(null));
            document.getElementById('md-edit-btn')?.addEventListener('click', () => {
                closeModal('detail-modal');
                if (activeDetailId) openForm(activeDetailId);
            });

            document.getElementById('siswa-form')?.addEventListener('submit', function (e) {
                e.preventDefault();
                const idVal = document.getElementById('f-id').value;
                const nisn = document.getElementById('f-nisn').value.trim();
                const nama = document.getElementById('f-nama').value.trim();
                const kelasValue = document.getElementById('f-kelas').value.trim();

                if (!/^\d{10}$/.test(nisn)) {
                    alert('NISN harus terdiri dari tepat 10 angka.');
                    document.getElementById('f-nisn').focus();
                    return;
                }

                if (!nama || !kelasValue) {
                    alert('Nama siswa dan kelas wajib diisi.');
                    return;
                }

                const duplicateNisn = siswaList.some(function (item) {
                    return String(item.nisn) === nisn && String(item.id) !== String(idVal);
                });
                if (duplicateNisn) {
                    alert('NISN sudah terdaftar. Gunakan NISN yang berbeda.');
                    document.getElementById('f-nisn').focus();
                    return;
                }

                const payload = {
                    nama: nama,
                    nisn: nisn,
                    jk: document.getElementById('f-jk').value,
                    kelas: kelasValue,
                    telepon: document.getElementById('f-telepon').value.trim() || '-',
                    status: document.getElementById('f-status').value,
                };

                if (idVal) {
                    const idx = siswaList.findIndex(item => item.id === Number(idVal));
                    if (idx !== -1) siswaList[idx] = { ...siswaList[idx], ...payload };
                    if (typeof window.showToast === 'function') {
                        window.showToast('Simulasi: data siswa berhasil diperbarui.');
                    } else {
                        alert('Data siswa berhasil diperbarui pada tampilan ini.');
                    }
                } else {
                    siswaList.push({ id: nextId++, ...payload });
                    if (typeof window.showToast === 'function') {
                        window.showToast('Simulasi: siswa baru berhasil ditambahkan.');
                    } else {
                        alert('Siswa baru berhasil ditambahkan pada tampilan ini.');
                    }
                }

                syncKelasOptions();
                renderTable();
                closeModal('form-modal');
            });

            [searchInput, kelasSelect, statusSelect].forEach(el => {
                if (!el) return;
                el.addEventListener('input', renderTable);
                el.addEventListener('change', renderTable);
            });

            resetBtn?.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (kelasSelect) kelasSelect.value = '';
                if (statusSelect) statusSelect.value = '';
                renderTable();
            });

            document.querySelectorAll('[data-close-modal]').forEach(btn => {
                btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
            });
            ['detail-modal', 'form-modal'].forEach(id => {
                const m = document.getElementById(id);
                m?.addEventListener('click', e => {
                    if (e.target === m) closeModal(id);
                });
            });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    closeModal('detail-modal');
                    closeModal('form-modal');
                }
            });
        })();
    </script>
@endpush
