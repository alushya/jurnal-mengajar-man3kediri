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
        $aktif = collect($periodeList)->firstWhere('status', 'Aktif');
    @endphp

    @if (session('success'))
        <div class="alert alert--success" role="alert">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert--danger" role="alert">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert--danger" role="alert">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin: 6px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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
                    @forelse ($periodeList as $idx => $p)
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
                                        <button type="button" class="btn btn--outline btn--sm" data-delete="{{ $p['id'] }}">Hapus</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="7">Belum ada data periode akademik.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div class="page-size">
                <span>Tampilkan</span>
                <span class="page-size__box">10</span>
                <span id="pa-footer-total">dari {{ count($periodeList) }} periode</span>
            </div>
            <div class="pagination" aria-label="Navigasi halaman"></div>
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
            <form id="periode-form" method="POST" action="{{ route('admin.periode-akademik.store') }}">
                @csrf
                <input type="hidden" name="_method" id="f-method" value="POST">
                <div class="modal__body">
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="f-ta" class="form-label">Tahun Ajaran</label>
                            <input id="f-ta" name="tahun_ajaran" type="text" class="control" placeholder="Contoh: 2027/2028" pattern="[0-9]{4}/[0-9]{4}" required>
                        </div>
                        <div class="form-field">
                            <label for="f-sem" class="form-label">Semester</label>
                            <select id="f-sem" name="semester" class="control" required>
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="f-mulai" class="form-label">Tanggal Mulai</label>
                            <input id="f-mulai" name="tanggal_mulai" type="date" class="control" required>
                        </div>
                        <div class="form-field">
                            <label for="f-selesai" class="form-label">Tanggal Selesai</label>
                            <input id="f-selesai" name="tanggal_selesai" type="date" class="control" required>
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
                <form id="activate-form" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn--primary">Ya, Aktifkan</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div id="delete-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="delete-title">
        <div class="modal">
            <div class="modal__head">
                <h3 id="delete-title" class="modal__title">Hapus Periode Akademik?</h3>
                <button type="button" class="modal__close" data-close-modal="delete-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="modal__body">
                <p id="delete-desc" style="font-size: 13.5px; line-height: 1.55; color: var(--color-neutral-800);">
                    Data periode yang dihapus tidak dapat dikembalikan.
                </p>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" data-close-modal="delete-modal">Batal</button>
                <form id="delete-form" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn--primary">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const periodeList = @json($periodeList);
            let activeDetailId = null;
            const pageSize = 10;
            let currentPage = 1;

            const searchInput = document.getElementById('pa-search');
            const semSelect = document.getElementById('pa-semester');
            const statusSelect = document.getElementById('pa-status');
            const resetBtn = document.getElementById('pa-reset');
            const tbody = document.getElementById('pa-tbody');
            const countLabel = document.getElementById('pa-count');
            const activeChip = document.getElementById('active-periode-chip');
            const footerTotal = document.getElementById('pa-footer-total');
            const pagination = document.querySelector('.pagination');

            function closeModal(id) {
                document.getElementById(id)?.classList.remove('is-open');
            }

            function makeBadge(status) {
                const span = document.createElement('span');
                span.className = 'status-badge ' + (status === 'Aktif' ? 'badge--success' : 'badge--neutral');
                const dot = document.createElement('span');
                dot.className = 'status-badge__dot';
                const label = document.createElement('span');
                label.textContent = status;
                span.append(dot, label);
                return span;
            }

            function openDetail(id) {
                const p = periodeList.find(item => Number(item.id) === Number(id));
                if (!p) return;

                activeDetailId = id;
                document.getElementById('md-ta').textContent = p.tahun_ajaran;
                document.getElementById('md-sem').textContent = p.semester;
                document.getElementById('md-mulai').textContent = p.mulai_label;
                document.getElementById('md-selesai').textContent = p.selesai_label;

                const status = document.getElementById('md-status');
                status.innerHTML = '';
                status.appendChild(makeBadge(p.status));

                document.getElementById('detail-modal').classList.add('is-open');
            }

            function openForm(id = null) {
                const form = document.getElementById('periode-form');
                const isEdit = id !== null;
                const p = isEdit
                    ? periodeList.find(item => Number(item.id) === Number(id))
                    : null;

                if (isEdit && !p) return;

                form.reset();
                document.getElementById('form-modal-title').textContent =
                    isEdit ? 'Edit Periode Akademik' : 'Tambah Periode Akademik';
                document.getElementById('f-submit-btn').textContent =
                    isEdit ? 'Simpan Perubahan' : 'Simpan';

                if (isEdit) {
                    form.action = @json(url('/admin/periode-akademik')) + '/' + encodeURIComponent(p.id);
                    document.getElementById('f-method').value = 'PUT';
                    document.getElementById('f-ta').value = p.tahun_ajaran;
                    document.getElementById('f-sem').value = p.semester;
                    document.getElementById('f-mulai').value = p.mulai_iso;
                    document.getElementById('f-selesai').value = p.selesai_iso;
                } else {
                    form.action = @json(route('admin.periode-akademik.store'));
                    document.getElementById('f-method').value = 'POST';
                }

                document.getElementById('form-modal').classList.add('is-open');
            }

            function openActivate(id) {
                const p = periodeList.find(item => Number(item.id) === Number(id));
                if (!p) return;

                document.getElementById('act-desc').textContent =
                    'Periode ' + p.tahun_ajaran + ' — ' + p.semester +
                    ' akan dijadikan periode aktif. Periode yang sedang aktif sebelumnya akan otomatis menjadi Tidak Aktif.';

                document.getElementById('activate-form').action =
                    @json(url('/admin/periode-akademik')) + '/' +
                    encodeURIComponent(p.id) + '/aktifkan';

                document.getElementById('activate-modal').classList.add('is-open');
            }

            function openDelete(id) {
                const p = periodeList.find(item => Number(item.id) === Number(id));
                if (!p) return;

                document.getElementById('delete-desc').textContent =
                    'Apakah kamu yakin ingin menghapus periode ' + p.tahun_ajaran +
                    ' — ' + p.semester + '? Data yang sudah dihapus tidak dapat dikembalikan.';

                document.getElementById('delete-form').action =
                    @json(url('/admin/periode-akademik')) + '/' + encodeURIComponent(p.id);

                document.getElementById('delete-modal').classList.add('is-open');
            }

            function addActionButton(container, label, className, callback) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = className;
                button.textContent = label;
                button.addEventListener('click', callback);
                container.appendChild(button);
            }

            function renderTable() {
                const query = (searchInput?.value || '').trim().toLowerCase();
                const semester = semSelect?.value || '';
                const status = statusSelect?.value || '';

                const filtered = periodeList.filter(p => {
                    const haystack = (String(p.tahun_ajaran || '') + ' ' +
                        String(p.semester || '')).toLowerCase();

                    return (!query || haystack.includes(query)) &&
                        (!semester || p.semester === semester) &&
                        (!status || p.status === status);
                });

                const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
                currentPage = Math.min(Math.max(1, currentPage), totalPages);
                const pageItems = filtered.slice(
                    (currentPage - 1) * pageSize,
                    currentPage * pageSize
                );

                tbody.innerHTML = '';

                if (!pageItems.length) {
                    const tr = document.createElement('tr');
                    tr.className = 'empty-row';
                    const td = document.createElement('td');
                    td.colSpan = 7;
                    td.textContent = 'Tidak ada periode akademik yang sesuai dengan pencarian atau filter.';
                    tr.appendChild(td);
                    tbody.appendChild(tr);
                } else {
                    pageItems.forEach((p, index) => {
                        const tr = document.createElement('tr');
                        tr.dataset.id = p.id;

                        const tdNo = document.createElement('td');
                        tdNo.textContent = (currentPage - 1) * pageSize + index + 1;

                        const tdYear = document.createElement('td');
                        tdYear.className = 'cell-strong';
                        tdYear.textContent = p.tahun_ajaran;

                        const tdSemester = document.createElement('td');
                        tdSemester.className = p.status === 'Aktif' ? 'cell-strong' : '';
                        tdSemester.textContent = p.semester;

                        const tdStart = document.createElement('td');
                        tdStart.textContent = p.mulai_label;

                        const tdEnd = document.createElement('td');
                        tdEnd.textContent = p.selesai_label;

                        const tdStatus = document.createElement('td');
                        tdStatus.appendChild(makeBadge(p.status));

                        const tdActions = document.createElement('td');
                        tdActions.className = 'td-right';

                        const actions = document.createElement('div');
                        actions.className = 'row-actions';

                        addActionButton(actions, 'Lihat Detail', 'btn btn--outline btn--sm',
                            () => openDetail(p.id));

                        addActionButton(actions, 'Edit', 'btn btn--soft btn--sm',
                            () => openForm(p.id));

                        if (p.status !== 'Aktif') {
                            addActionButton(actions, 'Aktifkan', 'btn btn--primary btn--sm',
                                () => openActivate(p.id));

                            addActionButton(actions, 'Hapus', 'btn btn--outline btn--sm',
                                () => openDelete(p.id));
                        }

                        tdActions.appendChild(actions);
                        tr.append(tdNo, tdYear, tdSemester, tdStart, tdEnd, tdStatus, tdActions);
                        tbody.appendChild(tr);
                    });
                }

                const active = periodeList.find(p => p.status === 'Aktif');
                activeChip.textContent = active
                    ? 'Periode Aktif: ' + active.tahun_ajaran + ' — ' + active.semester
                    : 'Periode Aktif: Belum diatur';

                countLabel.textContent = 'Menampilkan ' + filtered.length + ' periode';
                footerTotal.textContent = 'dari ' + filtered.length + ' periode';

                pagination.innerHTML = '';

                const addPageButton = (label, page, disabled, active = false) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'page-btn' + (active ? ' page-btn--active' : '');
                    button.textContent = label;
                    button.disabled = disabled;
                    if (disabled) button.setAttribute('aria-disabled', 'true');
                    button.addEventListener('click', () => {
                        currentPage = page;
                        renderTable();
                    });
                    pagination.appendChild(button);
                };

                addPageButton('Sebelumnya', currentPage - 1, currentPage === 1);
                for (let page = 1; page <= totalPages; page++) {
                    addPageButton(String(page), page, false, page === currentPage);
                }
                addPageButton('Berikutnya', currentPage + 1, currentPage === totalPages);
            }

            document.getElementById('btn-tambah-periode')
                ?.addEventListener('click', () => openForm());

            document.getElementById('md-edit-btn')
                ?.addEventListener('click', () => {
                    closeModal('detail-modal');
                    if (activeDetailId !== null) openForm(activeDetailId);
                });

            document.querySelectorAll('[data-detail]').forEach(button =>
                button.addEventListener('click', () => openDetail(Number(button.dataset.detail)))
            );

            document.querySelectorAll('[data-edit]').forEach(button =>
                button.addEventListener('click', () => openForm(Number(button.dataset.edit)))
            );

            document.querySelectorAll('[data-activate]').forEach(button =>
                button.addEventListener('click', () => openActivate(Number(button.dataset.activate)))
            );

            document.querySelectorAll('[data-delete]').forEach(button =>
                button.addEventListener('click', () => openDelete(Number(button.dataset.delete)))
            );

            [searchInput, semSelect, statusSelect].forEach(element => {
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
                searchInput.value = '';
                semSelect.value = '';
                statusSelect.value = '';
                currentPage = 1;
                renderTable();
            });

            document.querySelectorAll('[data-close-modal]').forEach(button =>
                button.addEventListener('click', () => closeModal(button.dataset.closeModal))
            );

            ['detail-modal', 'form-modal', 'activate-modal', 'delete-modal'].forEach(id => {
                const modal = document.getElementById(id);
                modal?.addEventListener('click', event => {
                    if (event.target === modal) closeModal(id);
                });
            });

            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    ['detail-modal', 'form-modal', 'activate-modal', 'delete-modal']
                        .forEach(closeModal);
                }
            });

            // Export mengikuti data yang sedang tampil setelah pencarian dan filter.
            document.getElementById('pa-export')?.addEventListener('click', function () {
                const query = (searchInput?.value || '').trim().toLowerCase();
                const semester = semSelect?.value || '';
                const status = statusSelect?.value || '';

                const filtered = periodeList.filter(p => {
                    const haystack = (p.tahun_ajaran + ' ' + p.semester).toLowerCase();
                    return (!query || haystack.includes(query)) &&
                        (!semester || p.semester === semester) &&
                        (!status || p.status === status);
                });

                if (!filtered.length) {
                    if (typeof window.showToast === 'function') {
                        window.showToast('Tidak ada data periode untuk diekspor.');
                    } else {
                        window.alert('Tidak ada data periode untuk diekspor.');
                    }
                    return;
                }

                const rows = [
                    ['Tahun Ajaran', 'Semester', 'Tanggal Mulai', 'Tanggal Selesai', 'Status'],
                    ...filtered.map(p => [
                        p.tahun_ajaran, p.semester, p.mulai_label, p.selesai_label, p.status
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
            });

            renderTable();
        })();
    </script>
@endpush
