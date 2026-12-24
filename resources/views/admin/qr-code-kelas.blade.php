@extends('layouts.admin', ['activeMenu' => 'qr-code'])

@section('title', 'QR Code Kelas')
@section('breadcrumb_parent', 'Lainnya')
@section('breadcrumb', 'QR Code Kelas')

@push('styles')
    .page-header { display: flex; flex-direction: column; gap: 14px; }
    .page-title { font-family: var(--font-heading); font-size: 28px; font-weight: 700; line-height: 1.2; letter-spacing: -0.02em; color: var(--color-neutral-950); }
    .page-subtitle { margin-top: 4px; font-size: 13.5px; color: var(--color-neutral-600); line-height: 1.45; max-width: 680px; }

    .chips-row { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .info-chip { display: inline-flex; align-items: center; gap: 8px; height: 34px; padding: 0 13px; border-radius: 8px; font-size: 12.5px; font-weight: 600; white-space: nowrap; border: 1px solid transparent; }
    .info-chip svg { width: 14px; height: 14px; }
    .info-chip__dot { width: 6px; height: 6px; border-radius: 9999px; flex-shrink: 0; }
    .info-chip--neutral { background: var(--color-white); border-color: var(--color-neutral-200); color: var(--color-neutral-800); }
    .info-chip--success { background: var(--color-success-bg); border-color: var(--color-success-border); color: var(--color-success); }
    .info-chip--success .info-chip__dot { background: var(--color-success); }
    .info-chip--warning { background: var(--color-warning-bg); border-color: var(--color-warning-border); color: var(--color-warning); }
    .info-chip--warning .info-chip__dot { background: var(--color-warning-dot); }

    .card-head { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .card-title-group { display: flex; align-items: baseline; gap: 12px; flex-wrap: wrap; }
    .card-title { font-family: var(--font-heading); font-size: 20px; font-weight: 700; line-height: 1.25; letter-spacing: -0.015em; color: var(--color-neutral-950); }
    .count-label { font-size: 13px; color: var(--color-neutral-600); white-space: nowrap; }
    .card-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

    .filter-bar-4 { margin-top: 18px; display: grid; grid-template-columns: minmax(220px, 1.9fr) minmax(150px, 0.95fr) minmax(145px, 0.85fr) auto; gap: 12px; align-items: center; }
    .control-wrap { position: relative; display: flex; align-items: center; }
    .control-icon { position: absolute; left: 12px; width: 15px; height: 15px; color: var(--color-neutral-400); pointer-events: none; }
    .control { width: 100%; height: 40px; padding: 0 12px; border-radius: var(--radius-control); border: 1px solid var(--color-neutral-200); background: var(--color-white); color: var(--color-neutral-950); font-size: 13.5px; outline: none; transition: border-color 150ms ease, box-shadow 150ms ease; }
    .control--search { padding-left: 36px; }
    .control::placeholder { color: var(--color-neutral-400); }
    .control:hover { border-color: #CBD5CE; }
    .control:focus { border-color: var(--color-primary-600); box-shadow: 0 0 0 3px rgba(33, 132, 86, 0.12); }

    .table-scroll { width: 100%; overflow-x: auto; margin-top: 20px; }
    .data-table { width: 100%; border-collapse: collapse; min-width: 900px; }
    .data-table thead th { padding: 12px 12px; text-align: left; font-size: 12.5px; font-weight: 600; color: var(--color-neutral-600); background: #F6F8F7; border-top: 1px solid var(--color-neutral-200); border-bottom: 1px solid var(--color-neutral-200); white-space: nowrap; }
    .data-table thead th:first-child { border-top-left-radius: 8px; }
    .data-table thead th:last-child { border-top-right-radius: 8px; }
    .data-table tbody td { padding: 15px 12px; border-bottom: 1px solid #EDF1EE; font-size: 13.5px; color: var(--color-neutral-800); vertical-align: middle; }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .data-table tbody tr:hover td { background: #FAFBFB; }

    .cell-strong { font-weight: 600; color: var(--color-neutral-950); }
    .cell-code { font-variant-numeric: tabular-nums; font-weight: 500; color: var(--color-neutral-800); white-space: nowrap; }
    .cell-dash { color: var(--color-neutral-400); }
    .th-right, .td-right { text-align: right !important; white-space: nowrap; }
    .row-actions { display: inline-flex; align-items: center; gap: 6px; justify-content: flex-end; }
    .empty-row td { text-align: center; padding: 32px 14px !important; color: var(--color-neutral-600); font-size: 13px; }

    .btn--warning-soft { background: var(--color-warning-bg); color: var(--color-warning); border-color: #F3DEB0; }
    .btn--warning-soft:hover { background: #FCECC7; }

    .table-footer { margin-top: 16px; padding-top: 14px; border-top: 1px solid #EDF1EE; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; font-size: 12.5px; color: var(--color-neutral-600); }
    .page-size { display: inline-flex; align-items: center; gap: 8px; }
    .page-size__box { display: inline-flex; align-items: center; justify-content: center; height: 28px; min-width: 34px; padding: 0 8px; border: 1px solid var(--color-neutral-200); border-radius: 6px; color: var(--color-neutral-950); font-weight: 600; background: var(--color-white); }
    .pagination { display: flex; align-items: center; gap: 6px; }
    .page-btn { height: 30px; min-width: 30px; padding: 0 10px; border-radius: 7px; border: 1px solid var(--color-neutral-200); background: var(--color-white); color: var(--color-neutral-800); font-size: 12.5px; font-weight: 500; cursor: pointer; }
    .page-btn:hover { background: var(--color-neutral-100); }
    .page-btn--active { background: var(--color-primary-700); border-color: var(--color-primary-700); color: #FFFFFF; font-weight: 600; }
    .page-btn--active:hover { background: #135A3A; }
    .page-btn:disabled { opacity: .45; cursor: not-allowed; background: var(--color-neutral-100); }

    /* QR Preview Card inside Modal */
    .qr-preview { display: flex; flex-direction: column; align-items: center; gap: 12px; padding: 18px; border-radius: 12px; background: #F6F8F7; border: 1px solid #E5ECE7; text-align: center; }
    .qr-frame { width: 196px; height: 196px; background: #FFFFFF; border: 1px solid var(--color-neutral-200); border-radius: 12px; padding: 14px; display: flex; align-items: center; justify-content: center; }
    .qr-frame svg { width: 100%; height: 100%; }
    .qr-meta-title { font-family: var(--font-heading); font-size: 18px; font-weight: 700; color: var(--color-neutral-950); }
    .qr-meta-sub { font-size: 13px; color: var(--color-neutral-600); }
    .qr-note { font-size: 11.5px; color: var(--color-neutral-600); line-height: 1.45; max-width: 340px; }

    .form-field { display: flex; flex-direction: column; gap: 6px; }
    .form-label { font-size: 12.5px; font-weight: 600; color: var(--color-neutral-800); }

    @media (max-width: 1100px) { .filter-bar-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@endpush

@section('content')
    @php
        $qrList = $qrList ?? [
            ['id' => 1, 'kelas' => 'X A', 'tingkat' => 'X', 'ruang' => 'Ruang 101', 'kode' => 'QR-XA-001', 'status' => 'Aktif', 'dibuat' => '13 Juli 2026'],
            ['id' => 2, 'kelas' => 'X B', 'tingkat' => 'X', 'ruang' => 'Ruang 102', 'kode' => 'QR-XB-002', 'status' => 'Aktif', 'dibuat' => '13 Juli 2026'],
            ['id' => 3, 'kelas' => 'X C', 'tingkat' => 'X', 'ruang' => 'Ruang 103', 'kode' => '', 'status' => 'Belum Tersedia', 'dibuat' => '-'],
            ['id' => 4, 'kelas' => 'XI A', 'tingkat' => 'XI', 'ruang' => 'Ruang 201', 'kode' => 'QR-XIA-003', 'status' => 'Aktif', 'dibuat' => '13 Juli 2026'],
            ['id' => 5, 'kelas' => 'XI B', 'tingkat' => 'XI', 'ruang' => 'Ruang 202', 'kode' => '', 'status' => 'Belum Tersedia', 'dibuat' => '-'],
            ['id' => 6, 'kelas' => 'XII A', 'tingkat' => 'XII', 'ruang' => 'Ruang 301', 'kode' => 'QR-XIIA-004', 'status' => 'Aktif', 'dibuat' => '13 Juli 2026'],
        ];
        $aktifCount = collect($qrList)->where('status', 'Aktif')->count();
        $belumCount = collect($qrList)->where('status', 'Belum Tersedia')->count();
    @endphp

    <section class="page-header">
        <div>
            <h1 class="page-title">QR Code Kelas</h1>
            <p class="page-subtitle">Kelola QR Code unik untuk setiap ruang kelas sebagai identitas lokasi pelaksanaan kegiatan belajar mengajar.</p>
        </div>

        <div class="chips-row">
            <span class="info-chip info-chip--neutral">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/>
                    <path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/>
                    <path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/>
                    <path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/>
                </svg>
                <span id="chip-total">Total Kelas: {{ count($qrList) }}</span>
            </span>
            <span class="info-chip info-chip--success">
                <span class="info-chip__dot" aria-hidden="true"></span>
                <span id="chip-aktif">QR Code Aktif: {{ $aktifCount }}</span>
            </span>
            <span class="info-chip info-chip--warning">
                <span class="info-chip__dot" aria-hidden="true"></span>
                <span id="chip-belum">Belum Tersedia: {{ $belumCount }}</span>
            </span>
        </div>
    </section>

    <section class="card" aria-labelledby="daftar-qr-heading">
        <div class="card-head">
            <div class="card-title-group">
                <h2 id="daftar-qr-heading" class="card-title">Daftar QR Code Kelas</h2>
                <span class="count-label" id="qr-count">Menampilkan {{ count($qrList) }} kelas</span>
            </div>

            <div class="card-actions">
                <button type="button" class="btn btn--outline-primary" id="qr-export-excel">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                        <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                        <path d="M8 13h2"/><path d="M14 13h2"/><path d="M8 17h2"/><path d="M14 17h2"/>
                    </svg>
                    <span>Unduh Excel</span>
                </button>
                <button type="button" class="btn btn--primary" id="btn-buat-qr-top">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="5" height="5" x="3" y="3" rx="1"/>
                        <rect width="5" height="5" x="16" y="3" rx="1"/>
                        <rect width="5" height="5" x="3" y="16" rx="1"/>
                        <path d="M21 16h-3a2 2 0 0 0-2 2v3"/>
                        <path d="M12 7v3a2 2 0 0 1-2 2H7"/>
                        <path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/>
                    </svg>
                    <span>Buat QR Code</span>
                </button>
            </div>
        </div>

        <div class="filter-bar-4">
            <div class="control-wrap">
                <svg class="control-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input id="qr-search" type="search" class="control control--search" placeholder="Cari nama kelas atau ruang kelas">
            </div>

            <select id="qr-tingkat" class="control" aria-label="Filter tingkat">
                <option value="">Semua Tingkat</option>
                <option value="X">X</option>
                <option value="XI">XI</option>
                <option value="XII">XII</option>
            </select>

            <select id="qr-status" class="control" aria-label="Filter status QR">
                <option value="">Semua Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Belum Tersedia">Belum Tersedia</option>
            </select>

            <button type="button" id="qr-reset" class="btn btn--outline" style="height: 40px;">Reset Filter</button>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 52px;">No.</th>
                        <th>Nama Kelas</th>
                        <th>Tingkat</th>
                        <th>Ruang Kelas</th>
                        <th>QR Code ID</th>
                        <th>Status</th>
                        <th class="th-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="qr-tbody">
                    @foreach ($qrList as $idx => $q)
                        <tr data-id="{{ $q['id'] }}">
                            <td>{{ $idx + 1 }}</td>
                            <td class="cell-strong">{{ $q['kelas'] }}</td>
                            <td>{{ $q['tingkat'] }}</td>
                            <td>{{ $q['ruang'] }}</td>
                            <td class="{{ $q['kode'] ? 'cell-code' : 'cell-dash' }}">{{ $q['kode'] ?: '—' }}</td>
                            <td>
                                <x-status-badge
                                    :status="$q['status']"
                                    :dot="true"
                                    :tone="$q['status'] === 'Belum Tersedia' ? 'warning' : null"
                                />
                            </td>
                            <td class="td-right">
                                <div class="row-actions">
                                    @if ($q['status'] === 'Aktif')
                                        <button type="button" class="btn btn--outline btn--sm" data-view="{{ $q['id'] }}">Lihat QR</button>
                                        <button type="button" class="btn btn--outline btn--sm" data-download="{{ $q['id'] }}">Unduh QR</button>
                                        <button type="button" class="btn btn--soft btn--sm" data-print="{{ $q['id'] }}">Cetak</button>
                                        <button type="button" class="btn btn--warning-soft btn--sm" data-regen="{{ $q['id'] }}">Regenerasi</button>
                                    @else
                                        <button type="button" class="btn btn--primary btn--sm" data-create="{{ $q['id'] }}">Buat QR</button>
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
                <span class="page-size__box">5</span>
                <span id="qr-footer-total">dari {{ count($qrList) }} kelas</span>
            </div>
            <div class="pagination" id="qr-pagination" aria-label="Navigasi halaman"></div>
        </div>
    </section>

    {{-- Modal Lihat QR --}}
    <div id="view-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="view-title">
        <div class="modal">
            <div class="modal__head">
                <h3 id="view-title" class="modal__title">QR Code Kelas</h3>
                <button type="button" class="modal__close" data-close-modal="view-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="modal__body">
                <div class="qr-preview">
                    <div class="qr-frame" id="qr-svg-container"></div>
                    <div class="qr-meta-title" id="vq-kelas">Kelas X A</div>
                    <div class="qr-meta-sub" id="vq-detail">Ruang 101 &middot; QR-XA-001</div>
                    <p class="qr-note">Pratinjau simulasi tampilan QR Code ruang kelas. Kode QR resmi yang dapat dipindai akan dihasilkan oleh backend saat produksi.</p>
                </div>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" data-close-modal="view-modal">Tutup</button>
                <button type="button" class="btn btn--soft" id="vq-print">Cetak</button>
                <button type="button" class="btn btn--primary" id="vq-download">Unduh QR</button>
            </div>
        </div>
    </div>

    {{-- Modal Buat QR Code --}}
    <div id="create-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="cr-title">
        <div class="modal">
            <div class="modal__head">
                <h3 id="cr-title" class="modal__title">Buat QR Code Kelas</h3>
                <button type="button" class="modal__close" data-close-modal="create-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="modal__body">
                <div class="form-field">
                    <label for="cr-select" class="form-label">Pilih Kelas</label>
                    <select id="cr-select" class="control"></select>
                </div>
                <p style="font-size: 12.5px; color: var(--color-neutral-600); line-height: 1.5;">
                    Sistem akan membuat kode QR unik baru untuk kelas terpilih dan mengaktifkannya untuk presensi scan guru.
                </p>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" data-close-modal="create-modal">Batal</button>
                <button type="button" class="btn btn--primary" id="cr-confirm">Buat QR Code</button>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Regenerasi --}}
    <div id="regen-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="rg-title">
        <div class="modal">
            <div class="modal__head">
                <h3 id="rg-title" class="modal__title">Regenerasi QR Code?</h3>
                <button type="button" class="modal__close" data-close-modal="regen-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="modal__body">
                <p id="rg-desc" style="font-size: 13.5px; line-height: 1.55; color: var(--color-neutral-800);"></p>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" data-close-modal="regen-modal">Batal</button>
                <button type="button" class="btn btn--primary" id="rg-confirm">Ya, Regenerasi</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const qrList = @json($qrList);
            const existingSequences = qrList
                .map(item => Number(String(item.kode || '').match(/(\d+)$/)?.[1] || 0))
                .filter(Number.isFinite);
            let seq = Math.max(0, ...existingSequences) + 1;
            let activeViewItem = null;
            let pendingRegenId = null;
            let currentPage = 1;
            const pageSize = 5;

            function notify(message) {
                if (typeof window.showToast === 'function') window.showToast(message);
                else console.info(message);
            }

            function todayLabel() {
                return new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            }

            const searchInput = document.getElementById('qr-search');
            const tingkatSelect = document.getElementById('qr-tingkat');
            const statusSelect = document.getElementById('qr-status');
            const resetBtn = document.getElementById('qr-reset');
            const tbody = document.getElementById('qr-tbody');

            function makeBadge(status) {
                const span = document.createElement('span');
                span.className = 'status-badge ' + (status === 'Aktif' ? 'badge--success' : 'badge--warning');
                const dot = document.createElement('span'); dot.className = 'status-badge__dot';
                const text = document.createElement('span'); text.textContent = status;
                span.append(dot, text);
                return span;
            }

            function hashCode(str) {
                let h = 2166136261;
                for (let i = 0; i < str.length; i++) {
                    h ^= str.charCodeAt(i);
                    h = Math.imul(h, 16777619);
                }
                return Math.abs(h);
            }

            function buildPreviewSvg(code) {
                const size = 21;
                const ns = 'http://www.w3.org/2000/svg';
                const svg = document.createElementNS(ns, 'svg');
                svg.setAttribute('viewBox', '0 0 ' + size + ' ' + size);
                svg.setAttribute('aria-label', 'Pratinjau QR ' + code);

                const bg = document.createElementNS(ns, 'rect');
                bg.setAttribute('width', size); bg.setAttribute('height', size); bg.setAttribute('fill', '#FFFFFF');
                svg.appendChild(bg);

                function finder(ox, oy) {
                    for (let y = 0; y < 7; y++) {
                        for (let x = 0; x < 7; x++) {
                            const border = x === 0 || y === 0 || x === 6 || y === 6;
                            const core = x >= 2 && x <= 4 && y >= 2 && y <= 4;
                            if (border || core) {
                                const r = document.createElementNS(ns, 'rect');
                                r.setAttribute('x', ox + x); r.setAttribute('y', oy + y);
                                r.setAttribute('width', 1); r.setAttribute('height', 1);
                                r.setAttribute('fill', '#17231D');
                                svg.appendChild(r);
                            }
                        }
                    }
                }

                finder(0, 0);
                finder(size - 7, 0);
                finder(0, size - 7);

                let seed = hashCode(code || 'M3KONE');
                for (let y = 0; y < size; y++) {
                    for (let x = 0; x < size; x++) {
                        const inTL = x < 8 && y < 8;
                        const inTR = x >= size - 8 && y < 8;
                        const inBL = x < 8 && y >= size - 8;
                        if (inTL || inTR || inBL) continue;
                        seed = (seed * 1103515245 + 12345) & 0x7fffffff;
                        if ((seed % 10) < 5) {
                            const r = document.createElementNS(ns, 'rect');
                            r.setAttribute('x', x); r.setAttribute('y', y);
                            r.setAttribute('width', 1); r.setAttribute('height', 1);
                            r.setAttribute('fill', '#17231D');
                            svg.appendChild(r);
                        }
                    }
                }
                return svg;
            }

            function genCode(kelas) {
                const slug = kelas.replace(/\s+/g, '').toUpperCase();
                return 'QR-' + slug + '-' + String(seq++).padStart(3, '0');
            }

            function updateChips(filteredCount) {
                const aktif = qrList.filter(q => q.status === 'Aktif').length;
                const belum = qrList.filter(q => q.status !== 'Aktif').length;
                const totalEl = document.getElementById('chip-total');
                const aktifEl = document.getElementById('chip-aktif');
                const belumEl = document.getElementById('chip-belum');
                const countEl = document.getElementById('qr-count');
                const footerEl = document.getElementById('qr-footer-total');
                if (totalEl) totalEl.textContent = 'Total Kelas: ' + qrList.length;
                if (aktifEl) aktifEl.textContent = 'QR Code Aktif: ' + aktif;
                if (belumEl) belumEl.textContent = 'Belum Tersedia: ' + belum;
                if (countEl) countEl.textContent = 'Menampilkan ' + filteredCount + ' kelas';
                if (footerEl) footerEl.textContent = 'dari ' + filteredCount + ' kelas';
            }

            function renderPagination(totalItems) {
                const pagination = document.getElementById('qr-pagination');
                if (!pagination) return;
                const totalPages = Math.max(1, Math.ceil(totalItems / pageSize));
                currentPage = Math.min(Math.max(1, currentPage), totalPages);
                pagination.innerHTML = '';

                const previous = document.createElement('button');
                previous.type = 'button';
                previous.className = 'page-btn';
                previous.textContent = 'Sebelumnya';
                previous.disabled = currentPage === 1;
                previous.addEventListener('click', () => {
                    if (currentPage > 1) { currentPage--; renderTable(); }
                });
                pagination.appendChild(previous);

                for (let page = 1; page <= totalPages; page++) {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'page-btn' + (page === currentPage ? ' page-btn--active' : '');
                    button.textContent = String(page);
                    button.setAttribute('aria-label', 'Halaman ' + page);
                    button.setAttribute('aria-current', page === currentPage ? 'page' : 'false');
                    button.addEventListener('click', () => { currentPage = page; renderTable(); });
                    pagination.appendChild(button);
                }

                const next = document.createElement('button');
                next.type = 'button';
                next.className = 'page-btn';
                next.textContent = 'Berikutnya';
                next.disabled = currentPage === totalPages;
                next.addEventListener('click', () => {
                    if (currentPage < totalPages) { currentPage++; renderTable(); }
                });
                pagination.appendChild(next);
            }

            function downloadQr(item) {
                if (!item || item.status !== 'Aktif' || !item.kode) {
                    notify('QR Code belum tersedia untuk kelas ini.');
                    return;
                }

                try {
                    const svg = buildPreviewSvg(item.kode);
                    svg.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
                    svg.setAttribute('width', '840');
                    svg.setAttribute('height', '840');
                    svg.setAttribute('viewBox', '0 0 21 21');

                    const source = new XMLSerializer().serializeToString(svg);
                    const blob = new Blob([source], { type: 'image/svg+xml;charset=utf-8' });
                    const url = URL.createObjectURL(blob);
                    const safeClass = String(item.kelas || 'kelas').replace(/[^a-z0-9_-]+/gi, '-');
                    const safeCode = String(item.kode || 'qr').replace(/[^a-z0-9_-]+/gi, '-');
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = 'QR-' + safeClass + '-' + safeCode + '.svg';
                    link.style.display = 'none';
                    link.setAttribute('aria-hidden', 'true');
                    document.body.appendChild(link);
                    link.click();
                    link.remove();

                    // Jangan revoke URL langsung setelah click; beberapa browser baru
                    // mulai memproses unduhan setelah event click selesai.
                    window.setTimeout(() => URL.revokeObjectURL(url), 10000);
                    notify('Unduhan QR sedang diproses.');
                } catch (error) {
                    console.error('Gagal mengunduh QR Code:', error);
                    notify('Unduhan gagal. Coba gunakan browser lain atau izinkan unduhan.');
                }
            }

            function getFilteredQrList() {
                const qText = (searchInput?.value || '').trim().toLowerCase();
                const tingkat = tingkatSelect?.value || '';
                const status = statusSelect?.value || '';

                return qrList.filter(item => {
                    const hay = [item.kelas, item.ruang, item.kode].map(value => String(value || '')).join(' ').toLowerCase();
                    return (!qText || hay.includes(qText))
                        && (!tingkat || item.tingkat === tingkat)
                        && (!status || item.status === status);
                });
            }

            function exportExcel() {
                const rows = getFilteredQrList();
                if (!rows.length) {
                    notify('Tidak ada data QR Code untuk diunduh.');
                    return;
                }

                const columns = [
                    ['No', (_, index) => index + 1],
                    ['Nama Kelas', item => item.kelas],
                    ['Tingkat', item => item.tingkat],
                    ['Ruang Kelas', item => item.ruang],
                    ['QR Code ID', item => item.kode || '-'],
                    ['Status', item => item.status],
                    ['Tanggal Dibuat', item => item.dibuat || '-']
                ];
                const escapeCsv = value => '"' + String(value ?? '').replace(/"/g, '""') + '"';
                const csv = [
                    columns.map(column => escapeCsv(column[0])).join(';'),
                    ...rows.map((item, index) => columns.map(column => escapeCsv(column[1](item, index))).join(';'))
                ].join('\r\n');

                // BOM UTF-8 membantu Excel membaca karakter Indonesia dengan benar.
                const blob = new Blob(['\uFEFF', csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                const date = new Date().toISOString().slice(0, 10);
                link.href = url;
                link.download = 'data-qr-code-kelas-' + date + '.csv';
                link.style.display = 'none';
                document.body.appendChild(link);
                link.click();
                link.remove();
                window.setTimeout(() => URL.revokeObjectURL(url), 10000);
                notify('Data QR Code berhasil disiapkan untuk Excel.');
            }

            function renderTable() {
                const filtered = getFilteredQrList();

                const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
                currentPage = Math.min(currentPage, totalPages);
                const startIndex = (currentPage - 1) * pageSize;
                const pagedItems = filtered.slice(startIndex, startIndex + pageSize);

                if (!tbody) return;
                tbody.innerHTML = '';
                if (!filtered.length) {
                    const tr = document.createElement('tr'); tr.className = 'empty-row';
                    const td = document.createElement('td'); td.colSpan = 7;
                    td.textContent = 'Tidak ada data QR Code kelas yang sesuai dengan filter.';
                    tr.appendChild(td); tbody.appendChild(tr);
                } else {
                    pagedItems.forEach((item, idx) => {
                        const tr = document.createElement('tr'); tr.dataset.id = item.id;
                        const tdNo = document.createElement('td'); tdNo.textContent = startIndex + idx + 1;
                        const tdKls = document.createElement('td'); tdKls.className = 'cell-strong'; tdKls.textContent = item.kelas;
                        const tdTk = document.createElement('td'); tdTk.textContent = item.tingkat;
                        const tdRu = document.createElement('td'); tdRu.textContent = item.ruang;
                        const tdKd = document.createElement('td'); tdKd.className = item.kode ? 'cell-code' : 'cell-dash'; tdKd.textContent = item.kode || '—';
                        const tdSt = document.createElement('td'); tdSt.appendChild(makeBadge(item.status));

                        const tdAksi = document.createElement('td'); tdAksi.className = 'td-right';
                        const wrap = document.createElement('div'); wrap.className = 'row-actions';

                        if (item.status === 'Aktif') {
                            const bView = document.createElement('button'); bView.type = 'button'; bView.className = 'btn btn--outline btn--sm'; bView.textContent = 'Lihat QR';
                            bView.addEventListener('click', () => openView(item.id));
                            const bDown = document.createElement('button'); bDown.type = 'button'; bDown.className = 'btn btn--outline btn--sm'; bDown.textContent = 'Unduh QR';
                            bDown.addEventListener('click', () => downloadQr(item));
                            const bPrint = document.createElement('button'); bPrint.type = 'button'; bPrint.className = 'btn btn--soft btn--sm'; bPrint.textContent = 'Cetak';
                            bPrint.addEventListener('click', () => notify('Simulasi: menyiapkan cetak QR ' + item.kelas + '.'));
                            const bReg = document.createElement('button'); bReg.type = 'button'; bReg.className = 'btn btn--warning-soft btn--sm'; bReg.textContent = 'Regenerasi';
                            bReg.addEventListener('click', () => openRegen(item.id));
                            wrap.append(bView, bDown, bPrint, bReg);
                        } else {
                            const bCr = document.createElement('button'); bCr.type = 'button'; bCr.className = 'btn btn--primary btn--sm'; bCr.textContent = 'Buat QR';
                            bCr.addEventListener('click', () => createQrFor(item.id));
                            wrap.appendChild(bCr);
                        }

                        tdAksi.appendChild(wrap);
                        tr.append(tdNo, tdKls, tdTk, tdRu, tdKd, tdSt, tdAksi);
                        tbody.appendChild(tr);
                    });
                }

                updateChips(filtered.length);
                renderPagination(filtered.length);
            }

            function closeModal(id) { document.getElementById(id)?.classList.remove('is-open'); }

            function openView(id) {
                const item = qrList.find(i => i.id === id); if (!item) return;
                activeViewItem = item;
                const container = document.getElementById('qr-svg-container');
                if (!container) return;
                container.innerHTML = '';
                container.appendChild(buildPreviewSvg(item.kode));
                const kelasEl = document.getElementById('vq-kelas');
                const detailEl = document.getElementById('vq-detail');
                if (kelasEl) kelasEl.textContent = 'Kelas ' + item.kelas;
                if (detailEl) detailEl.textContent = item.ruang + ' · ' + item.kode;
                document.getElementById('view-modal')?.classList.add('is-open');
            }

            function createQrFor(id) {
                const item = qrList.find(i => i.id === id); if (!item) return;
                item.kode = genCode(item.kelas);
                item.status = 'Aktif';
                item.dibuat = todayLabel();
                renderTable();
                notify('Simulasi: QR Code ' + item.kode + ' berhasil dibuat untuk kelas ' + item.kelas + '.');
            }

            function openCreateModal() {
                const sel = document.getElementById('cr-select');
                const missing = qrList.filter(i => i.status !== 'Aktif');
                if (!sel) return;
                sel.innerHTML = '';
                if (!missing.length) {
                    const opt = document.createElement('option'); opt.value = ''; opt.textContent = 'Semua kelas sudah memiliki QR Code aktif';
                    sel.appendChild(opt);
                } else {
                    missing.forEach(m => {
                        const opt = document.createElement('option'); opt.value = m.id; opt.textContent = m.kelas + ' — ' + m.ruang;
                        sel.appendChild(opt);
                    });
                    const optAll = document.createElement('option'); optAll.value = 'ALL'; optAll.textContent = 'Buat untuk semua kelas yang belum tersedia (' + missing.length + ')';
                    sel.appendChild(optAll);
                }
                document.getElementById('create-modal')?.classList.add('is-open');
            }

            function openRegen(id) {
                const item = qrList.find(i => i.id === id); if (!item) return;
                pendingRegenId = id;
                const description = document.getElementById('rg-desc');
                if (description) description.textContent = 'QR Code lama (' + item.kode + ') untuk kelas ' + item.kelas + ' akan diganti dengan kode baru. Pastikan hasil cetak lama segera diperbarui di ruang kelas.';
                document.getElementById('regen-modal')?.classList.add('is-open');
            }

            document.querySelectorAll('[data-view]').forEach(b => b.addEventListener('click', () => openView(Number(b.dataset.view))));
            document.querySelectorAll('[data-download]').forEach(b => b.addEventListener('click', () => {
                const item = qrList.find(i => i.id === Number(b.dataset.download));
                downloadQr(item);
            }));
            document.querySelectorAll('[data-print]').forEach(b => b.addEventListener('click', () => {
                const item = qrList.find(i => i.id === Number(b.dataset.print));
                notify('Simulasi: menyiapkan cetak QR ' + (item ? item.kelas : '') + '.');
            }));
            document.querySelectorAll('[data-regen]').forEach(b => b.addEventListener('click', () => openRegen(Number(b.dataset.regen))));
            document.querySelectorAll('[data-create]').forEach(b => b.addEventListener('click', () => createQrFor(Number(b.dataset.create))));

            document.getElementById('btn-buat-qr-top')?.addEventListener('click', openCreateModal);
            document.getElementById('cr-confirm')?.addEventListener('click', () => {
                const val = document.getElementById('cr-select').value;
                if (!val) { closeModal('create-modal'); return; }
                if (val === 'ALL') {
                    qrList.filter(i => i.status !== 'Aktif').forEach(i => {
                        i.kode = genCode(i.kelas); i.status = 'Aktif'; i.dibuat = todayLabel();
                    });
                    renderTable();
                    notify('Simulasi: QR Code berhasil dibuat untuk semua kelas.');
                } else {
                    createQrFor(Number(val));
                }
                closeModal('create-modal');
            });

            document.getElementById('rg-confirm')?.addEventListener('click', () => {
                const item = qrList.find(i => i.id === pendingRegenId);
                if (item) {
                    item.kode = genCode(item.kelas);
                    item.dibuat = todayLabel();
                    renderTable();
                    notify('Simulasi: QR Code kelas ' + item.kelas + ' diperbarui menjadi ' + item.kode + '.');
                }
                pendingRegenId = null;
                closeModal('regen-modal');
            });

            document.getElementById('vq-print')?.addEventListener('click', () => notify('Simulasi: menyiapkan cetak QR ' + (activeViewItem ? activeViewItem.kelas : '') + '.'));
            document.getElementById('vq-download')?.addEventListener('click', () => downloadQr(activeViewItem));

            [searchInput, tingkatSelect, statusSelect].forEach(el => { if (!el) return; el.addEventListener('input', () => { currentPage = 1; renderTable(); }); el.addEventListener('change', () => { currentPage = 1; renderTable(); }); });
            document.getElementById('qr-export-excel')?.addEventListener('click', exportExcel);
            resetBtn?.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (tingkatSelect) tingkatSelect.value = '';
                if (statusSelect) statusSelect.value = '';
                currentPage = 1;
                renderTable();
            });
            document.querySelectorAll('[data-close-modal]').forEach(btn => btn.addEventListener('click', () => closeModal(btn.dataset.closeModal)));
            ['view-modal', 'create-modal', 'regen-modal'].forEach(id => { const m = document.getElementById(id); m?.addEventListener('click', e => { if (e.target === m) closeModal(id); }); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeModal('view-modal'); closeModal('create-modal'); closeModal('regen-modal'); } });
        })();
    </script>
@endpush
