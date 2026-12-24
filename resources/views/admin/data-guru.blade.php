@extends('layouts.admin', ['activeMenu' => 'data-guru'])

@section('title', 'Data Guru')
@section('breadcrumb_parent', 'Data Master')
@section('breadcrumb', 'Data Guru')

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
        grid-template-columns: minmax(220px, 1.8fr) minmax(175px, 1fr) minmax(145px, 0.85fr) auto;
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

    .control::placeholder {
        color: var(--color-neutral-400);
    }

    .control:hover {
        border-color: #CBD5CE;
    }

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
        min-width: 880px;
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
    .modal-wide {
        max-width: 540px;
    }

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

    .form-field--full {
        grid-column: 1 / -1;
    }

    .form-label {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--color-neutral-800);
    }

    .form-hint {
        font-size: 11.5px;
        color: var(--color-neutral-600);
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
        $guruList = $guruList ?? [
            ['id' => 1, 'nama' => 'Budi Santoso, S.Pd.', 'nip' => '198501012010011001', 'username' => 'budisantoso', 'mapel' => 'Informatika', 'telepon' => '081234567801', 'status' => 'Aktif'],
            ['id' => 2, 'nama' => 'Siti Aminah, S.Pd.', 'nip' => '198702152011012002', 'username' => 'sitiaminah', 'mapel' => 'Matematika', 'telepon' => '081234567802', 'status' => 'Aktif'],
            ['id' => 3, 'nama' => 'Ahmad Fauzi, S.Si.', 'nip' => '198905202012011003', 'username' => 'ahmadfauzi', 'mapel' => 'IPA', 'telepon' => '081234567803', 'status' => 'Tidak Aktif'],
            ['id' => 4, 'nama' => 'Rina Wulandari, M.Pd.', 'nip' => '198809102014022001', 'username' => 'rinawulandari', 'mapel' => 'Bahasa Indonesia', 'telepon' => '081234567804', 'status' => 'Aktif'],
            ['id' => 5, 'nama' => 'Hendra Wijaya, M.Si.', 'nip' => '198602182012121001', 'username' => 'hendrawijaya', 'mapel' => 'Kimia', 'telepon' => '081234567805', 'status' => 'Aktif'],
            ['id' => 6, 'nama' => 'Nurul Hidayah, M.Ag.', 'nip' => '198511042011012007', 'username' => 'nurulhidayah', 'mapel' => 'Fikih', 'telepon' => '081234567806', 'status' => 'Aktif'],
        ];

        $mapelOptions = collect($guruList)->pluck('mapel')->unique()->sort()->values();
    @endphp

    {{-- Header Halaman --}}
    <section class="page-header">
        <div>
            <h1 class="page-title">Data Guru</h1>
            <p class="page-subtitle">Kelola informasi dan data identitas guru yang terdaftar dalam sistem.</p>
        </div>

        <span class="info-chip">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <span id="total-guru-chip">Total Guru Terdaftar: {{ count($guruList) }}</span>
        </span>
    </section>

    {{-- Kartu Daftar Data Guru --}}
    <section class="card" aria-labelledby="daftar-guru-heading">
        <div class="card-head">
            <div class="card-title-group">
                <h2 id="daftar-guru-heading" class="card-title">Daftar Data Guru</h2>
                <span class="count-label" id="dg-count">Menampilkan {{ count($guruList) }} guru</span>
            </div>

            <div class="card-actions">
                <button type="button" class="btn btn--outline-primary" id="btn-export-guru">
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
                <button type="button" class="btn btn--primary" id="btn-tambah-guru">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="M12 5v14"/>
                    </svg>
                    <span>Tambah Guru</span>
                </button>
            </div>
        </div>

        <div class="filter-bar-4">
            <div class="control-wrap">
                <svg class="control-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input id="dg-search" type="search" class="control control--search" placeholder="Cari nama guru, NIP, atau username">
            </div>

            <select id="dg-mapel" class="control" aria-label="Filter mata pelajaran">
                <option value="">Semua Mata Pelajaran</option>
                @foreach ($mapelOptions as $mapel)
                    <option value="{{ $mapel }}">{{ $mapel }}</option>
                @endforeach
            </select>

            <select id="dg-status" class="control" aria-label="Filter status akun">
                <option value="">Semua Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
            </select>

            <button type="button" id="dg-reset" class="btn btn--outline" style="height: 40px;">Reset Filter</button>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 52px;">No.</th>
                        <th>Nama Guru</th>
                        <th>NIP</th>
                        <th>Username</th>
                        <th>Mata Pelajaran</th>
                        <th>No. Telepon</th>
                        <th>Status Akun</th>
                        <th class="th-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dg-tbody">
                    @foreach ($guruList as $idx => $g)
                        <tr
                            data-id="{{ $g['id'] }}"
                            data-search="{{ strtolower($g['nama'] . ' ' . $g['nip'] . ' ' . $g['username']) }}"
                            data-mapel="{{ $g['mapel'] }}"
                            data-status="{{ $g['status'] }}"
                        >
                            <td>{{ $idx + 1 }}</td>
                            <td class="cell-strong">{{ $g['nama'] }}</td>
                            <td class="cell-num">{{ $g['nip'] }}</td>
                            <td>{{ $g['username'] }}</td>
                            <td>{{ $g['mapel'] }}</td>
                            <td class="cell-num">{{ $g['telepon'] }}</td>
                            <td><x-status-badge :status="$g['status']" :dot="true" /></td>
                            <td class="td-right">
                                <div class="row-actions">
                                    <button type="button" class="btn btn--outline btn--sm" data-detail="{{ $g['id'] }}">Lihat Detail</button>
                                    <button type="button" class="btn btn--soft btn--sm" data-edit="{{ $g['id'] }}">Edit</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <tr id="dg-empty" class="empty-row" style="display: none;">
                        <td colspan="8">Tidak ada data guru yang sesuai dengan pencarian atau filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div class="page-size">
                <span>Tampilkan</span>
                <span class="page-size__box">10</span>
                <span id="dg-footer-total">dari {{ count($guruList) }} guru</span>
            </div>
            <div class="pagination" aria-label="Navigasi halaman">
                <button type="button" class="page-btn" disabled aria-disabled="true">Sebelumnya</button>
                <button type="button" class="page-btn page-btn--active">1</button>
                <button type="button" class="page-btn" disabled aria-disabled="true">Berikutnya</button>
            </div>
        </div>
    </section>

    {{-- Modal Detail Guru --}}
    <div id="detail-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="detail-title">
        <div class="modal modal-wide">
            <div class="modal__head">
                <h3 id="detail-title" class="modal__title">Detail Data Guru</h3>
                <button type="button" class="modal__close" data-close-modal="detail-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal__body">
                <dl class="detail-list">
                    <dt>Nama Guru</dt>
                    <dd id="md-nama">-</dd>
                    <dt>NIP</dt>
                    <dd id="md-nip">-</dd>
                    <dt>Username</dt>
                    <dd id="md-username">-</dd>
                    <dt>Mata Pelajaran</dt>
                    <dd id="md-mapel">-</dd>
                    <dt>No. Telepon</dt>
                    <dd id="md-telepon">-</dd>
                    <dt>Status Akun</dt>
                    <dd id="md-status">-</dd>
                </dl>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" data-close-modal="detail-modal">Tutup</button>
                <button type="button" class="btn btn--primary" id="md-edit-btn">Edit Data</button>
            </div>
        </div>
    </div>

    {{-- Modal Tambah / Edit Guru --}}
    <div id="form-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="form-modal-title">
        <div class="modal modal-wide">
            <div class="modal__head">
                <h3 id="form-modal-title" class="modal__title">Tambah Guru</h3>
                <button type="button" class="modal__close" data-close-modal="form-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
            <form id="guru-form">
                <div class="modal__body">
                    <input type="hidden" id="f-id" value="">
                    <div class="form-grid">
                        <div class="form-field form-field--full">
                            <label for="f-nama" class="form-label">Nama Lengkap &amp; Gelar</label>
                            <input id="f-nama" type="text" class="control" placeholder="Contoh: Drs. Ahmad Suryadi, M.Pd." required>
                        </div>
                        <div class="form-field">
                            <label for="f-nip" class="form-label">NIP</label>
                            <input id="f-nip" type="text" class="control" placeholder="18 digit NIP" inputmode="numeric" pattern="[0-9]{18}" maxlength="18" minlength="18" required>
                        </div>
                        <div class="form-field">
                            <label for="f-username" class="form-label">Username</label>
                            <input id="f-username" type="text" class="control" placeholder="Contoh: ahmadsuryadi" required>
                        </div>
                        <div class="form-field">
                            <label for="f-mapel" class="form-label">Mata Pelajaran</label>
                            <input id="f-mapel" type="text" class="control" placeholder="Contoh: Matematika" required>
                        </div>
                        <div class="form-field">
                            <label for="f-telepon" class="form-label">No. Telepon</label>
                            <input id="f-telepon" type="text" class="control" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="form-field">
                            <label for="f-status" class="form-label">Status Akun</label>
                            <select id="f-status" class="control">
                                <option value="Aktif">Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="f-password" class="form-label">Password Akun</label>
                            <input id="f-password" type="password" class="control" placeholder="Minimal 6 karakter">
                            <span class="form-hint" id="f-password-hint">Kosongkan jika tidak ingin mengubah password.</span>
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
            const guruList = @json($guruList);
            let nextId = guruList.reduce((max, guru) => Math.max(max, Number(guru.id) || 0), 0) + 1;
            let activeDetailId = null;

            const searchInput = document.getElementById('dg-search');
            const mapelSelect = document.getElementById('dg-mapel');
            const statusSelect = document.getElementById('dg-status');
            const resetBtn = document.getElementById('dg-reset');
            const tbody = document.getElementById('dg-tbody');
            const countLabel = document.getElementById('dg-count');
            const totalChip = document.getElementById('total-guru-chip');
            const footerTotal = document.getElementById('dg-footer-total');

            function notify(message) {
                if (typeof window.showToast === 'function') {
                    window.showToast(message);
                } else {
                    window.alert(message);
                }
            }

            // Export data sesuai hasil filter yang sedang aktif.
            function getFilteredGuru() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const mapel = mapelSelect?.value || '';
                const status = statusSelect?.value || '';

                return guruList.filter(function (g) {
                    const hay = (g.nama + ' ' + g.nip + ' ' + g.username).toLowerCase();
                    return (!q || hay.includes(q))
                        && (!mapel || g.mapel === mapel)
                        && (!status || g.status === status);
                });
            }

            function exportGuruToCsv() {
                const rows = getFilteredGuru();
                if (!rows.length) {
                    notify('Tidak ada data guru untuk diekspor.');
                    return;
                }

                const headers = ['No', 'Nama Guru', 'NIP', 'Username', 'Mata Pelajaran', 'No. Telepon', 'Status Akun'];
                const csvCell = value => '"' + String(value ?? '').replace(/"/g, '""') + '"';
                const lines = [
                    headers.map(csvCell).join(';'),
                    ...rows.map((g, index) => [
                        index + 1, g.nama, g.nip, g.username, g.mapel, g.telepon || '-', g.status
                    ].map(csvCell).join(';'))
                ];

                const blob = new Blob(['\uFEFF' + lines.join('\r\n')], {
                    type: 'text/csv;charset=utf-8;'
                });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = 'data-guru-' + new Date().toISOString().slice(0, 10) + '.csv';
                document.body.appendChild(link);
                link.click();
                link.remove();
                window.setTimeout(() => URL.revokeObjectURL(url), 1000);
                notify(rows.length + ' data guru berhasil diekspor.');
            }

            document.getElementById('btn-export-guru')?.addEventListener('click', exportGuruToCsv);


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

            function syncMapelOptions() {
                if (!mapelSelect) return;
                const current = mapelSelect.value;
                const mapels = Array.from(new Set(guruList.map(g => g.mapel))).sort();
                mapelSelect.innerHTML = '<option value="">Semua Mata Pelajaran</option>';
                mapels.forEach(function (m) {
                    const opt = document.createElement('option');
                    opt.value = m;
                    opt.textContent = m;
                    mapelSelect.appendChild(opt);
                });
                if (mapels.includes(current)) mapelSelect.value = current;
            }

            function renderTable() {
                const filtered = getFilteredGuru();

                if (!tbody) return;
                tbody.innerHTML = '';

                if (!filtered.length) {
                    const tr = document.createElement('tr');
                    tr.className = 'empty-row';
                    const td = document.createElement('td');
                    td.colSpan = 8;
                    td.textContent = 'Tidak ada data guru yang sesuai dengan pencarian atau filter.';
                    tr.appendChild(td);
                    tbody.appendChild(tr);
                } else {
                    filtered.forEach(function (g, idx) {
                        const tr = document.createElement('tr');
                        tr.dataset.id = g.id;

                        const tdNo = document.createElement('td');
                        tdNo.textContent = idx + 1;

                        const tdNama = document.createElement('td');
                        tdNama.className = 'cell-strong';
                        tdNama.textContent = g.nama;

                        const tdNip = document.createElement('td');
                        tdNip.className = 'cell-num';
                        tdNip.textContent = g.nip;

                        const tdUser = document.createElement('td');
                        tdUser.textContent = g.username;

                        const tdMapel = document.createElement('td');
                        tdMapel.textContent = g.mapel;

                        const tdTelp = document.createElement('td');
                        tdTelp.className = 'cell-num';
                        tdTelp.textContent = g.telepon || '-';

                        const tdStatus = document.createElement('td');
                        tdStatus.appendChild(makeBadge(g.status));

                        const tdAksi = document.createElement('td');
                        tdAksi.className = 'td-right';
                        const wrap = document.createElement('div');
                        wrap.className = 'row-actions';

                        const detailBtn = document.createElement('button');
                        detailBtn.type = 'button';
                        detailBtn.className = 'btn btn--outline btn--sm';
                        detailBtn.textContent = 'Lihat Detail';
                        detailBtn.addEventListener('click', () => openDetail(g.id));

                        const editBtn = document.createElement('button');
                        editBtn.type = 'button';
                        editBtn.className = 'btn btn--soft btn--sm';
                        editBtn.textContent = 'Edit';
                        editBtn.addEventListener('click', () => openForm(g.id));

                        wrap.append(detailBtn, editBtn);
                        tdAksi.appendChild(wrap);
                        tr.append(tdNo, tdNama, tdNip, tdUser, tdMapel, tdTelp, tdStatus, tdAksi);
                        tbody.appendChild(tr);
                    });
                }

                if (countLabel) countLabel.textContent = 'Menampilkan ' + filtered.length + ' guru';
                if (totalChip) totalChip.textContent = 'Total Guru Terdaftar: ' + guruList.length;
                if (footerTotal) footerTotal.textContent = 'dari ' + guruList.length + ' guru';
            }

            function closeModal(id) {
                document.getElementById(id)?.classList.remove('is-open');
            }

            function openDetail(id) {
                const g = guruList.find(item => item.id === id);
                if (!g) return;
                activeDetailId = id;
                document.getElementById('md-nama').textContent = g.nama;
                document.getElementById('md-nip').textContent = g.nip;
                document.getElementById('md-username').textContent = g.username;
                document.getElementById('md-mapel').textContent = g.mapel;
                document.getElementById('md-telepon').textContent = g.telepon || '-';
                const stWrap = document.getElementById('md-status');
                stWrap.innerHTML = '';
                stWrap.appendChild(makeBadge(g.status));
                document.getElementById('detail-modal')?.classList.add('is-open');
            }

            function openForm(id) {
                const isEdit = Boolean(id);
                document.getElementById('form-modal-title').textContent = isEdit ? 'Edit Data Guru' : 'Tambah Guru';
                document.getElementById('f-submit-btn').textContent = isEdit ? 'Simpan Perubahan' : 'Simpan Guru';
                document.getElementById('f-password-hint').style.display = isEdit ? 'block' : 'none';
                document.getElementById('f-password').value = '';

                if (isEdit) {
                    const g = guruList.find(item => item.id === id);
                    if (!g) return;
                    document.getElementById('f-id').value = g.id;
                    document.getElementById('f-nama').value = g.nama;
                    document.getElementById('f-nip').value = g.nip;
                    document.getElementById('f-username').value = g.username;
                    document.getElementById('f-mapel').value = g.mapel;
                    document.getElementById('f-telepon').value = g.telepon;
                    document.getElementById('f-status').value = g.status;
                } else {
                    document.getElementById('guru-form').reset();
                    document.getElementById('f-id').value = '';
                    document.getElementById('f-status').value = 'Aktif';
                }

                document.getElementById('form-modal')?.classList.add('is-open');
            }

            // Bind initial server-rendered buttons
            document.querySelectorAll('[data-detail]').forEach(btn => {
                btn.addEventListener('click', () => openDetail(Number(btn.dataset.detail)));
            });
            document.querySelectorAll('[data-edit]').forEach(btn => {
                btn.addEventListener('click', () => openForm(Number(btn.dataset.edit)));
            });

            document.getElementById('btn-tambah-guru')?.addEventListener('click', () => openForm(null));
            document.getElementById('md-edit-btn')?.addEventListener('click', () => {
                closeModal('detail-modal');
                if (activeDetailId) openForm(activeDetailId);
            });

            document.getElementById('guru-form')?.addEventListener('submit', function (e) {
                e.preventDefault();
                const idVal = document.getElementById('f-id').value;
                const payload = {
                    nama: document.getElementById('f-nama').value.trim(),
                    nip: document.getElementById('f-nip').value.trim(),
                    username: document.getElementById('f-username').value.trim(),
                    mapel: document.getElementById('f-mapel').value.trim(),
                    telepon: document.getElementById('f-telepon').value.trim(),
                    status: document.getElementById('f-status').value,
                };

                const duplicateNip = guruList.some(item => item.nip === payload.nip && String(item.id) !== String(idVal));
                const duplicateUsername = guruList.some(item => item.username.toLowerCase() === payload.username.toLowerCase() && String(item.id) !== String(idVal));

                if (duplicateNip) {
                    notify('NIP sudah digunakan oleh guru lain.');
                    document.getElementById('f-nip')?.focus();
                    return;
                }
                if (duplicateUsername) {
                    notify('Username sudah digunakan oleh guru lain.');
                    document.getElementById('f-username')?.focus();
                    return;
                }

                if (idVal) {
                    const idx = guruList.findIndex(item => item.id === Number(idVal));
                    if (idx !== -1) guruList[idx] = { ...guruList[idx], ...payload };
                    notify('Simulasi: data guru berhasil diperbarui.');
                } else {
                    guruList.push({ id: nextId++, ...payload });
                    notify('Simulasi: guru baru berhasil ditambahkan.');
                }

                syncMapelOptions();
                renderTable();
                closeModal('form-modal');
            });

            [searchInput, mapelSelect, statusSelect].forEach(el => {
                if (!el) return;
                el.addEventListener('input', renderTable);
                el.addEventListener('change', renderTable);
            });

            resetBtn?.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (mapelSelect) mapelSelect.value = '';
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
