@extends('layouts.admin', ['activeMenu' => 'jadwal-pelajaran'])

@section('title', 'Jadwal Pelajaran')
@section('breadcrumb_parent', 'Data Master')
@section('breadcrumb', 'Jadwal Pelajaran')

@push('styles')
    .page-header { display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
    .page-title { font-family: var(--font-heading); font-size: 28px; font-weight: 700; line-height: 1.2; letter-spacing: -0.02em; color: var(--color-neutral-950); }
    .page-subtitle { margin-top: 4px; font-size: 13.5px; color: var(--color-neutral-600); line-height: 1.45; max-width: 640px; }

    .info-chip { display: inline-flex; align-items: center; gap: 8px; height: 38px; padding: 0 15px; border-radius: 8px; font-size: 13px; font-weight: 600; white-space: nowrap; background: var(--color-primary-50); border: 1px solid var(--color-primary-600); color: var(--color-primary-700); }
    .info-chip__dot { width: 7px; height: 7px; border-radius: 9999px; background: var(--color-success); flex-shrink: 0; }

    .card-head { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .card-head-left { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
    .card-title-group { display: flex; align-items: baseline; gap: 12px; flex-wrap: wrap; }
    .card-title { font-family: var(--font-heading); font-size: 20px; font-weight: 700; line-height: 1.25; letter-spacing: -0.015em; color: var(--color-neutral-950); }
    .count-label { font-size: 13px; color: var(--color-neutral-600); white-space: nowrap; }

    /* Segmented View Switcher */
    .view-switch { display: inline-flex; align-items: center; background: var(--color-neutral-100); border: 1px solid var(--color-neutral-200); border-radius: 9px; padding: 3px; gap: 2px; }
    .view-switch__btn { height: 30px; padding: 0 13px; border: none; border-radius: 7px; background: transparent; color: var(--color-neutral-600); font-size: 12.5px; font-weight: 500; cursor: pointer; transition: background-color 140ms ease, color 140ms ease, box-shadow 140ms ease; }
    .view-switch__btn.is-active { background: var(--color-white); color: var(--color-neutral-950); font-weight: 600; box-shadow: 0 1px 2px rgba(23, 35, 29, 0.08); }

    .toolbar-actions { margin-top: 14px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

    .filter-row-1 { margin-top: 16px; display: grid; grid-template-columns: minmax(220px, 1.8fr) minmax(175px, 1fr) minmax(135px, 0.78fr) minmax(135px, 0.78fr); gap: 12px; }
    .filter-row-2 { margin-top: 12px; display: grid; grid-template-columns: minmax(200px, 1fr) minmax(200px, 1fr) auto; gap: 12px; align-items: center; }

    .control-wrap { position: relative; display: flex; align-items: center; }
    .control-icon { position: absolute; left: 12px; width: 15px; height: 15px; color: var(--color-neutral-400); pointer-events: none; }
    .control { width: 100%; height: 40px; padding: 0 12px; border-radius: var(--radius-control); border: 1px solid var(--color-neutral-200); background: var(--color-white); color: var(--color-neutral-950); font-size: 13.5px; outline: none; transition: border-color 150ms ease, box-shadow 150ms ease; }
    .control--search { padding-left: 36px; }
    .control::placeholder { color: var(--color-neutral-400); }
    .control:hover { border-color: #CBD5CE; }
    .control:focus { border-color: var(--color-primary-600); box-shadow: 0 0 0 3px rgba(33, 132, 86, 0.12); }

    .table-scroll { width: 100%; overflow-x: auto; margin-top: 20px; }
    .data-table { width: 100%; border-collapse: collapse; min-width: 960px; }
    .data-table thead th { padding: 12px 12px; text-align: left; font-size: 12.5px; font-weight: 600; color: var(--color-neutral-600); background: #F6F8F7; border-top: 1px solid var(--color-neutral-200); border-bottom: 1px solid var(--color-neutral-200); white-space: nowrap; }
    .data-table thead th:first-child { border-top-left-radius: 8px; }
    .data-table thead th:last-child { border-top-right-radius: 8px; }
    .data-table tbody td { padding: 14px 12px; border-bottom: 1px solid #EDF1EE; font-size: 13.5px; color: var(--color-neutral-800); vertical-align: middle; }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .data-table tbody tr:hover td { background: #FAFBFB; }

    .cell-strong { font-weight: 600; color: var(--color-neutral-950); }
    .cell-muted { color: var(--color-neutral-600); }
    .cell-num { font-variant-numeric: tabular-nums; white-space: nowrap; }
    .th-right, .td-right { text-align: right !important; white-space: nowrap; }
    .row-actions { display: inline-flex; align-items: center; gap: 6px; justify-content: flex-end; }
    .empty-row td { text-align: center; padding: 32px 14px !important; color: var(--color-neutral-600); font-size: 13px; }

    .btn--danger-soft { background: var(--color-error-bg); color: #C93A3A; border-color: transparent; }
    .btn--danger-soft:hover { background: #FAD8D8; }
    .btn--danger { background: var(--color-error); color: #FFFFFF; }
    .btn--danger:hover { background: #C13E3E; }

    /* Weekly Schedule Grid */
    .schedule-grid { margin-top: 20px; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
    .day-col { background: #F6F8F7; border: 1px solid #E5ECE7; border-radius: 10px; padding: 14px; display: flex; flex-direction: column; gap: 10px; min-height: 150px; }
    .day-col__head { display: flex; align-items: center; justify-content: space-between; padding-bottom: 8px; border-bottom: 1px solid #DDE5DF; }
    .day-col__title { font-family: var(--font-heading); font-size: 14px; font-weight: 700; color: var(--color-neutral-950); }
    .day-col__count { font-size: 11.5px; font-weight: 600; color: var(--color-primary-700); background: var(--color-primary-100); padding: 2px 8px; border-radius: 9999px; }
    .sched-card { background: var(--color-white); border: 1px solid var(--color-neutral-200); border-left: 3px solid var(--color-primary-600); border-radius: 8px; padding: 11px 12px; display: flex; flex-direction: column; gap: 4px; cursor: pointer; transition: border-color 140ms ease, box-shadow 140ms ease; }
    .sched-card:hover { box-shadow: 0 4px 12px -6px rgba(23, 35, 29, 0.14); border-color: #BBD0C3; border-left-color: var(--color-primary-700); }
    .sched-card__top { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 11.5px; color: var(--color-neutral-600); font-variant-numeric: tabular-nums; }
    .sched-card__kelas { font-weight: 700; color: var(--color-primary-700); }
    .sched-card__mapel { font-size: 13.5px; font-weight: 600; color: var(--color-neutral-950); }
    .sched-card__guru { font-size: 12px; color: var(--color-neutral-600); }
    .day-empty { font-size: 12.5px; color: var(--color-neutral-400); text-align: center; padding: 24px 8px; }

    .table-footer { margin-top: 16px; padding-top: 14px; border-top: 1px solid #EDF1EE; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; font-size: 12.5px; color: var(--color-neutral-600); }
    .page-size { display: inline-flex; align-items: center; gap: 8px; }
    .page-size__box { display: inline-flex; align-items: center; justify-content: center; height: 28px; min-width: 34px; padding: 0 8px; border: 1px solid var(--color-neutral-200); border-radius: 6px; color: var(--color-neutral-950); font-weight: 600; background: var(--color-white); }
    .pagination { display: flex; align-items: center; gap: 6px; }
    .page-btn { height: 30px; min-width: 30px; padding: 0 10px; border-radius: 7px; border: 1px solid var(--color-neutral-200); background: var(--color-white); color: var(--color-neutral-800); font-size: 12.5px; font-weight: 500; cursor: pointer; }
    .page-btn:hover { background: var(--color-neutral-100); }
    .page-btn--active { background: var(--color-primary-700); border-color: var(--color-primary-700); color: #FFFFFF; font-weight: 600; }
    .page-btn--active:hover { background: #135A3A; }

    .modal-wide { max-width: 540px; }
    .detail-list { display: grid; grid-template-columns: 145px 1fr; gap: 10px 14px; font-size: 13.5px; }
    .detail-list dt { color: var(--color-neutral-600); font-weight: 500; }
    .detail-list dd { color: var(--color-neutral-950); font-weight: 500; }

    .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .form-field { display: flex; flex-direction: column; gap: 6px; }
    .form-field--full { grid-column: 1 / -1; }
    .form-label { font-size: 12.5px; font-weight: 600; color: var(--color-neutral-800); }

    .hidden { display: none !important; }

    @media (max-width: 1180px) {
        .filter-row-1 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .schedule-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 820px) {
        .filter-row-2, .schedule-grid, .form-grid { grid-template-columns: 1fr; }
    }
@endpush

@section('content')
    @php
        $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $kelasOptions = $kelasOptions ?? collect();
        $guruOptions = $guruOptions ?? collect();
        $mapelOptions = $mapelOptions ?? collect();
        $periodeOptions = $periodeOptions ?? collect();
    @endphp

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul style="margin:0;padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="page-header">
        <div>
            <h1 class="page-title">Jadwal Pelajaran</h1>
            <p class="page-subtitle">Kelola jadwal kegiatan belajar mengajar berdasarkan kelas, guru, mata pelajaran, dan periode akademik.</p>
        </div>
        <span class="info-chip">
            <span class="info-chip__dot" aria-hidden="true"></span>
            <span>{{ $periodeLabel ?? 'Belum ada periode aktif' }}</span>
        </span>
    </section>

    <section class="card" aria-labelledby="daftar-jadwal-heading">
        <div class="card-head">
            <div class="card-head-left">
                <div class="card-title-group">
                    <h2 id="daftar-jadwal-heading" class="card-title">Daftar Jadwal Pelajaran</h2>
                    <span class="count-label" id="jp-count">Menampilkan {{ count($jadwalList) }} jadwal</span>
                </div>
                <div class="view-switch" role="tablist" aria-label="Mode tampilan jadwal">
                    <button type="button" class="view-switch__btn is-active" id="tab-table" role="tab" aria-selected="true">Tampilan Tabel</button>
                    <button type="button" class="view-switch__btn" id="tab-grid" role="tab" aria-selected="false">Tampilan Jadwal</button>
                </div>
            </div>
        </div>

        <div class="toolbar-actions">
            <button type="button" class="btn btn--outline-primary" id="jp-export">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M8 13h2"/><path d="M14 13h2"/><path d="M8 17h2"/><path d="M14 17h2"/>
                </svg>
                <span>Unduh Excel</span>
            </button>
            <button type="button" class="btn btn--primary" id="btn-tambah-jadwal">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                <span>Tambah Jadwal</span>
            </button>
        </div>

        <div class="filter-row-1">
            <div class="control-wrap">
                <svg class="control-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input id="jp-search" type="search" class="control control--search" placeholder="Cari kelas, guru, atau mata pelajaran">
            </div>
            <select id="jp-periode" class="control" aria-label="Filter periode akademik">
                <option value="">Semua Periode</option>
                @foreach ($periodeOptions as $periode)
                    <option value="{{ $periode->tahun_ajaran }} {{ $periode->semester }}" @selected($periode->status_periode === 'Aktif')>
                        {{ $periode->tahun_ajaran }} {{ $periode->semester }}{{ $periode->status_periode === 'Aktif' ? ' (Aktif)' : '' }}
                    </option>
                @endforeach
            </select>
            <select id="jp-hari" class="control" aria-label="Filter hari">
                <option value="">Semua Hari</option>
                @foreach ($hariOptions as $hari)
                    <option value="{{ $hari }}">{{ $hari }}</option>
                @endforeach
            </select>
            <select id="jp-kelas" class="control" aria-label="Filter kelas">
                <option value="">Semua Kelas</option>
                @foreach ($kelasOptions as $kelas)
                    <option value="{{ $kelas->nama_kelas }}">{{ $kelas->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-row-2">
            <select id="jp-guru" class="control" aria-label="Filter guru">
                <option value="">Semua Guru</option>
                @foreach ($guruOptions as $guru)
                    <option value="{{ $guru->nama_guru }}">{{ $guru->nama_guru }}</option>
                @endforeach
            </select>
            <select id="jp-mapel" class="control" aria-label="Filter mata pelajaran">
                <option value="">Semua Mata Pelajaran</option>
                @foreach ($mapelOptions as $mapel)
                    <option value="{{ $mapel->nama_mapel }}">{{ $mapel->nama_mapel }}</option>
                @endforeach
            </select>
            <button type="button" id="jp-reset" class="btn btn--outline" style="height:40px;padding:0 22px;">Reset Filter</button>
        </div>

        <div id="view-table">
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">No.</th><th>Hari</th><th>Jam Ke</th><th>Waktu Mulai</th><th>Waktu Selesai</th><th>Kelas</th><th>Mata Pelajaran</th><th>Guru Pengajar</th><th>Periode Akademik</th><th class="th-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="jp-tbody"></tbody>
                </table>
            </div>
            <div class="table-footer">
                <div class="page-size"><span>Tampilkan</span><span class="page-size__box">10</span><span id="jp-footer-total">dari {{ count($jadwalList) }} jadwal</span></div>
                <div class="pagination" id="jp-pagination" aria-label="Navigasi halaman"></div>
            </div>
        </div>
        <div id="view-grid" class="schedule-grid hidden"></div>
    </section>

    {{-- Modal Detail --}}
    <div id="detail-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="detail-title">
        <div class="modal modal-wide">
            <div class="modal__head">
                <h3 id="detail-title" class="modal__title">Detail Jadwal Pelajaran</h3>
                <button type="button" class="modal__close" data-close-modal="detail-modal" aria-label="Tutup">×</button>
            </div>
            <div class="modal__body">
                <dl class="detail-list">
                    <dt>Hari</dt><dd id="md-hari">-</dd><dt>Jam Ke</dt><dd id="md-jam">-</dd><dt>Waktu</dt><dd id="md-waktu">-</dd><dt>Kelas</dt><dd id="md-kelas">-</dd><dt>Mata Pelajaran</dt><dd id="md-mapel">-</dd><dt>Guru Pengajar</dt><dd id="md-guru">-</dd><dt>Periode Akademik</dt><dd id="md-periode">-</dd>
                </dl>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" data-close-modal="detail-modal">Tutup</button>
                <button type="button" class="btn btn--primary" id="md-edit-btn">Edit Jadwal</button>
            </div>
        </div>
    </div>

    {{-- Modal Tambah / Edit --}}
    <div id="form-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="form-modal-title">
        <div class="modal modal-wide">
            <div class="modal__head">
                <h3 id="form-modal-title" class="modal__title">Tambah Jadwal Pelajaran</h3>
                <button type="button" class="modal__close" data-close-modal="form-modal" aria-label="Tutup">×</button>
            </div>
            <form id="jadwal-form" method="POST" action="{{ route('admin.jadwal-pelajaran.store') }}">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                <div class="modal__body">
                    <input type="hidden" id="f-id">
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="f-hari" class="form-label">Hari</label>
                            <select id="f-hari" name="hari" class="control" required>
                                @foreach ($hariOptions as $hari)<option value="{{ $hari }}">{{ $hari }}</option>@endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="f-jam" class="form-label">Jam Ke</label>
                            <input id="f-jam" name="jam_ke" type="text" class="control" placeholder="Contoh: 1–2" required>
                        </div>
                        <div class="form-field">
                            <label for="f-mulai" class="form-label">Waktu Mulai</label>
                            <input id="f-mulai" name="jam_mulai" type="text" class="control" placeholder="Contoh: 07.00" pattern="([01][0-9]|2[0-3])\.[0-5][0-9]" required>
                        </div>
                        <div class="form-field">
                            <label for="f-selesai" class="form-label">Waktu Selesai</label>
                            <input id="f-selesai" name="jam_selesai" type="text" class="control" placeholder="Contoh: 08.30" pattern="([01][0-9]|2[0-3])\.[0-5][0-9]" required>
                        </div>
                        <div class="form-field">
                            <label for="f-kelas" class="form-label">Kelas</label>
                            <select id="f-kelas" name="id_kelas" class="control" required>
                                <option value="">Pilih Kelas</option>
                                @foreach ($kelasOptions as $kelas)<option value="{{ $kelas->id_kelas }}">{{ $kelas->nama_kelas }}</option>@endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="f-periode" class="form-label">Periode Akademik</label>
                            <select id="f-periode" name="id_periode" class="control" required>
                                <option value="">Pilih Periode</option>
                                @foreach ($periodeOptions as $periode)
                                    <option value="{{ $periode->id_periode }}">{{ $periode->tahun_ajaran }} {{ $periode->semester }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-field form-field--full">
                            <label for="f-mapel" class="form-label">Mata Pelajaran</label>
                            <select id="f-mapel" name="id_mapel" class="control" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                @foreach ($mapelOptions as $mapel)<option value="{{ $mapel->id_mapel }}">{{ $mapel->nama_mapel }} ({{ $mapel->kode_mapel }})</option>@endforeach
                            </select>
                        </div>
                        <div class="form-field form-field--full">
                            <label for="f-guru" class="form-label">Guru Pengajar</label>
                            <select id="f-guru" name="id_guru" class="control" required>
                                <option value="">Pilih Guru</option>
                                @foreach ($guruOptions as $guru)<option value="{{ $guru->id_guru }}">{{ $guru->nama_guru }}</option>@endforeach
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

    {{-- Modal Konfirmasi Hapus --}}
    <div id="delete-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="del-title">
        <div class="modal">
            <div class="modal__head">
                <h3 id="del-title" class="modal__title">Hapus Jadwal Pelajaran?</h3>
                <button type="button" class="modal__close" data-close-modal="delete-modal" aria-label="Tutup">×</button>
            </div>
            <div class="modal__body"><p id="del-desc" style="font-size:13.5px;line-height:1.55;color:var(--color-neutral-800);"></p></div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" data-close-modal="delete-modal">Batal</button>
                <form id="delete-form" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn--danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const jadwalList = @json($jadwalList);
    const hariOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const pageSize = 10;
    let currentPage = 1;
    let activeDetailId = null;

    const el = id => document.getElementById(id);
    const searchInput = el('jp-search'), periodeSelect = el('jp-periode');
    const hariSelect = el('jp-hari'), kelasSelect = el('jp-kelas');
    const guruSelect = el('jp-guru'), mapelSelect = el('jp-mapel');
    const tbody = el('jp-tbody'), gridEl = el('view-grid');
    const tableWrap = el('view-table'), pagination = el('jp-pagination');

    function notify(message) {
        if (typeof window.showToast === 'function') window.showToast(message);
        else window.alert(message);
    }
    function closeModal(id) { el(id)?.classList.remove('is-open'); }
    function openModal(id) { el(id)?.classList.add('is-open'); }

    function filteredRows() {
        const q = (searchInput.value || '').trim().toLowerCase();
        return jadwalList.filter(j =>
            (!q || [j.kelas,j.guru,j.mapel,j.hari].join(' ').toLowerCase().includes(q)) &&
            (!periodeSelect.value || j.periode === periodeSelect.value) &&
            (!hariSelect.value || j.hari === hariSelect.value) &&
            (!kelasSelect.value || j.kelas === kelasSelect.value) &&
            (!guruSelect.value || j.guru === guruSelect.value) &&
            (!mapelSelect.value || j.mapel === mapelSelect.value)
        );
    }

    function openDetail(id) {
        const j = jadwalList.find(x => Number(x.id) === Number(id));
        if (!j) return;
        activeDetailId = j.id;
        el('md-hari').textContent = j.hari;
        el('md-jam').textContent = 'Jam ke ' + j.jam_ke;
        el('md-waktu').textContent = j.mulai + ' – ' + j.selesai + ' WIB';
        el('md-kelas').textContent = j.kelas;
        el('md-mapel').textContent = j.mapel;
        el('md-guru').textContent = j.guru;
        el('md-periode').textContent = j.periode;
        openModal('detail-modal');
    }

    function openForm(id = null) {
        const form = el('jadwal-form');
        form.reset();
        if (id !== null) {
            const j = jadwalList.find(x => Number(x.id) === Number(id));
            if (!j) return;
            el('form-modal-title').textContent = 'Edit Jadwal Pelajaran';
            el('f-submit-btn').textContent = 'Simpan Perubahan';
            el('form-method').value = 'PUT';
            form.action = '/admin/jadwal-pelajaran/' + j.id;
            el('f-id').value = j.id;
            el('f-hari').value = j.hari;
            el('f-jam').value = j.jam_ke;
            el('f-mulai').value = j.mulai;
            el('f-selesai').value = j.selesai;
            el('f-kelas').value = j.id_kelas;
            el('f-mapel').value = j.id_mapel;
            el('f-guru').value = j.id_guru;
            el('f-periode').value = j.id_periode;
        } else {
            el('form-modal-title').textContent = 'Tambah Jadwal Pelajaran';
            el('f-submit-btn').textContent = 'Simpan';
            el('form-method').value = 'POST';
            form.action = @json(route('admin.jadwal-pelajaran.store'));
        }
        openModal('form-modal');
    }

    function render() {
        const rows = filteredRows();
        const pages = Math.max(1, Math.ceil(rows.length / pageSize));
        currentPage = Math.min(currentPage, pages);
        const start = (currentPage - 1) * pageSize;
        const pageRows = rows.slice(start, start + pageSize);
        tbody.innerHTML = '';

        if (!rows.length) {
            tbody.innerHTML = '<tr class="empty-row"><td colspan="10">Tidak ada jadwal pelajaran yang sesuai dengan filter.</td></tr>';
        } else {
            pageRows.forEach((j, i) => {
                const tr = document.createElement('tr');
                const values = [start+i+1,j.hari,j.jam_ke,j.mulai,j.selesai,j.kelas,j.mapel,j.guru,j.periode];
                values.forEach((v, idx) => {
                    const td = document.createElement('td');
                    td.textContent = v ?? '-';
                    if ([1,5].includes(idx)) td.className = 'cell-strong';
                    if ([2,3,4].includes(idx)) td.className = 'cell-num';
                    if (idx === 8) td.className = 'cell-muted';
                    tr.appendChild(td);
                });
                const action = document.createElement('td');
                action.className = 'td-right';
                const wrap = document.createElement('div');
                wrap.className = 'row-actions';
                [['Lihat Detail','btn btn--outline btn--sm',()=>openDetail(j.id)],
                 ['Edit','btn btn--soft btn--sm',()=>openForm(j.id)],
                 ['Hapus','btn btn--danger-soft btn--sm',()=>{
                    el('del-desc').textContent = 'Jadwal ' + j.mapel + ' kelas ' + j.kelas + ' (' + j.hari + ', jam ' + j.jam_ke + ') akan dihapus.';
                    el('delete-form').action = '/admin/jadwal-pelajaran/' + j.id;
                    openModal('delete-modal');
                 }]].forEach(([label, cls, fn]) => {
                    const b = document.createElement('button');
                    b.type = 'button'; b.className = cls; b.textContent = label; b.addEventListener('click', fn); wrap.appendChild(b);
                 });
                action.appendChild(wrap); tr.appendChild(action); tbody.appendChild(tr);
            });
        }

        gridEl.innerHTML = '';
        hariOrder.forEach(day => {
            const items = rows.filter(j => j.hari === day);
            const col = document.createElement('div'); col.className = 'day-col';
            const head = document.createElement('div'); head.className = 'day-col__head';
            const title = document.createElement('span'); title.className = 'day-col__title'; title.textContent = day;
            const count = document.createElement('span'); count.className = 'day-col__count'; count.textContent = items.length + ' sesi';
            head.append(title,count); col.appendChild(head);
            if (!items.length) {
                const empty = document.createElement('p'); empty.className = 'day-empty'; empty.textContent = 'Tidak ada jadwal'; col.appendChild(empty);
            } else items.forEach(j => {
                const card = document.createElement('div'); card.className = 'sched-card';
                const top = document.createElement('div'); top.className = 'sched-card__top';
                const time = document.createElement('span'); time.textContent = 'Jam ' + j.jam_ke + ' · ' + j.mulai + '–' + j.selesai;
                const kelas = document.createElement('span'); kelas.className = 'sched-card__kelas'; kelas.textContent = j.kelas;
                top.append(time,kelas);
                const mapel = document.createElement('div'); mapel.className = 'sched-card__mapel'; mapel.textContent = j.mapel;
                const guru = document.createElement('div'); guru.className = 'sched-card__guru'; guru.textContent = j.guru;
                card.append(top,mapel,guru); card.addEventListener('click',()=>openDetail(j.id)); col.appendChild(card);
            });
            gridEl.appendChild(col);
        });

        el('jp-count').textContent = 'Menampilkan ' + rows.length + ' jadwal';
        el('jp-footer-total').textContent = 'dari ' + rows.length + ' jadwal';
        pagination.innerHTML = '';
        const addPage = (label,page,disabled,active) => {
            const b=document.createElement('button'); b.type='button'; b.className='page-btn'+(active?' page-btn--active':'');
            b.textContent=label; b.disabled=disabled; b.addEventListener('click',()=>{currentPage=page;render();}); pagination.appendChild(b);
        };
        addPage('Sebelumnya',currentPage-1,currentPage===1,false);
        for(let p=1;p<=pages;p++) addPage(String(p),p,false,p===currentPage);
        addPage('Berikutnya',currentPage+1,currentPage===pages,false);
    }

    el('btn-tambah-jadwal').addEventListener('click',()=>openForm());
    el('md-edit-btn').addEventListener('click',()=>{closeModal('detail-modal');if(activeDetailId)openForm(activeDetailId);});
    el('tab-table').addEventListener('click',()=>{
        el('tab-table').classList.add('is-active');el('tab-table').setAttribute('aria-selected','true');
        el('tab-grid').classList.remove('is-active');el('tab-grid').setAttribute('aria-selected','false');
        tableWrap.classList.remove('hidden');gridEl.classList.add('hidden');
    });
    el('tab-grid').addEventListener('click',()=>{
        el('tab-grid').classList.add('is-active');el('tab-grid').setAttribute('aria-selected','true');
        el('tab-table').classList.remove('is-active');el('tab-table').setAttribute('aria-selected','false');
        gridEl.classList.remove('hidden');tableWrap.classList.add('hidden');
    });
    [searchInput,periodeSelect,hariSelect,kelasSelect,guruSelect,mapelSelect].forEach(input=>{
        input.addEventListener('input',()=>{currentPage=1;render();});
        input.addEventListener('change',()=>{currentPage=1;render();});
    });
    el('jp-reset').addEventListener('click',()=>{
        [searchInput,periodeSelect,hariSelect,kelasSelect,guruSelect,mapelSelect].forEach(x=>x.value='');
        currentPage=1;render();
    });
    document.querySelectorAll('[data-close-modal]').forEach(b=>b.addEventListener('click',()=>closeModal(b.dataset.closeModal)));
    ['detail-modal','form-modal','delete-modal'].forEach(id=>el(id).addEventListener('click',e=>{if(e.target===el(id))closeModal(id);}));
    document.addEventListener('keydown',e=>{if(e.key==='Escape')['detail-modal','form-modal','delete-modal'].forEach(closeModal);});

    el('jp-export').addEventListener('click',()=>{
        const rows=filteredRows();
        if(!rows.length){notify('Tidak ada data jadwal untuk diekspor.');return;}
        const headers=['No.','Hari','Jam Ke','Waktu Mulai','Waktu Selesai','Kelas','Mata Pelajaran','Guru Pengajar','Periode Akademik'];
        const esc=v=>'"'+String(v??'').replace(/"/g,'""')+'"';
        const lines=[headers.map(esc).join(','),...rows.map((j,i)=>[i+1,j.hari,j.jam_ke,j.mulai,j.selesai,j.kelas,j.mapel,j.guru,j.periode].map(esc).join(','))];
        const blob=new Blob(['\uFEFF'+lines.join('\r\n')],{type:'text/csv;charset=utf-8;'});
        const url=URL.createObjectURL(blob);const a=document.createElement('a');a.href=url;a.download='Jadwal_Pelajaran.csv';a.click();URL.revokeObjectURL(url);
    });

    render();
})();
</script>
@endpush