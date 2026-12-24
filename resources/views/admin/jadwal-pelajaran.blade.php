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
        $jadwalList = $jadwalList ?? [
            ['id' => 1, 'hari' => 'Senin', 'jam_ke' => '1–2', 'mulai' => '07.00', 'selesai' => '08.30', 'kelas' => 'X A', 'mapel' => 'Informatika', 'guru' => 'Budi Santoso, S.Pd.', 'periode' => '2026/2027 Ganjil'],
            ['id' => 2, 'hari' => 'Senin', 'jam_ke' => '1–2', 'mulai' => '07.00', 'selesai' => '08.30', 'kelas' => 'X B', 'mapel' => 'Matematika', 'guru' => 'Siti Aminah, S.Pd.', 'periode' => '2026/2027 Ganjil'],
            ['id' => 3, 'hari' => 'Senin', 'jam_ke' => '3–4', 'mulai' => '08.30', 'selesai' => '10.00', 'kelas' => 'XI A', 'mapel' => 'Bahasa Indonesia', 'guru' => 'Rina Wulandari, M.Pd.', 'periode' => '2026/2027 Ganjil'],
            ['id' => 4, 'hari' => 'Selasa', 'jam_ke' => '1–2', 'mulai' => '07.00', 'selesai' => '08.30', 'kelas' => 'XII A', 'mapel' => 'Sejarah', 'guru' => 'Rina Wulandari, M.Pd.', 'periode' => '2026/2027 Ganjil'],
            ['id' => 5, 'hari' => 'Rabu', 'jam_ke' => '3–4', 'mulai' => '08.30', 'selesai' => '10.00', 'kelas' => 'XI B', 'mapel' => 'Kimia', 'guru' => 'Hendra Wijaya, M.Si.', 'periode' => '2026/2027 Ganjil'],
            ['id' => 6, 'hari' => 'Kamis', 'jam_ke' => '5–6', 'mulai' => '10.15', 'selesai' => '11.45', 'kelas' => 'X A', 'mapel' => 'Fikih', 'guru' => 'Nurul Hidayah, M.Ag.', 'periode' => '2026/2027 Ganjil'],
        ];

        $kelasOptions = collect($jadwalList)->pluck('kelas')->unique()->sort()->values();
        $guruOptions = collect($jadwalList)->pluck('guru')->unique()->sort()->values();
        $mapelOptions = collect($jadwalList)->pluck('mapel')->unique()->sort()->values();
        $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    @endphp

    <section class="page-header">
        <div>
            <h1 class="page-title">Jadwal Pelajaran</h1>
            <p class="page-subtitle">Kelola jadwal kegiatan belajar mengajar berdasarkan kelas, guru, mata pelajaran, dan periode akademik.</p>
        </div>

        <span class="info-chip">
            <span class="info-chip__dot" aria-hidden="true"></span>
            <span>{{ $periodeAktif ?? 'Periode Aktif: 2026/2027 — Ganjil' }}</span>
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
                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                    <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                    <path d="M8 13h2"/><path d="M14 13h2"/><path d="M8 17h2"/><path d="M14 17h2"/>
                </svg>
                <span>Unduh Excel</span>
            </button>
            <button type="button" class="btn btn--primary" id="btn-tambah-jadwal">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"/><path d="M12 5v14"/>
                </svg>
                <span>Tambah Jadwal</span>
            </button>
        </div>

        <div class="filter-row-1">
            <div class="control-wrap">
                <svg class="control-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input id="jp-search" type="search" class="control control--search" placeholder="Cari kelas, guru, atau mata pelajaran">
            </div>

            <select id="jp-periode" class="control" aria-label="Filter periode akademik">
                <option value="2026/2027 Ganjil">2026/2027 Ganjil (Aktif)</option>
                <option value="2026/2027 Genap">2026/2027 Genap</option>
                <option value="">Semua Periode</option>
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
                    <option value="{{ $kelas }}">{{ $kelas }}</option>
                @endforeach
            </select>
        </div>

        <div class="filter-row-2">
            <select id="jp-guru" class="control" aria-label="Filter guru">
                <option value="">Semua Guru</option>
                @foreach ($guruOptions as $guru)
                    <option value="{{ $guru }}">{{ $guru }}</option>
                @endforeach
            </select>

            <select id="jp-mapel" class="control" aria-label="Filter mata pelajaran">
                <option value="">Semua Mata Pelajaran</option>
                @foreach ($mapelOptions as $mapel)
                    <option value="{{ $mapel }}">{{ $mapel }}</option>
                @endforeach
            </select>

            <button type="button" id="jp-reset" class="btn btn--outline" style="height: 40px; padding: 0 22px;">Reset Filter</button>
        </div>

        {{-- Tampilan Tabel --}}
        <div id="view-table">
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 48px;">No.</th>
                            <th>Hari</th>
                            <th>Jam Ke</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru Pengajar</th>
                            <th>Periode Akademik</th>
                            <th class="th-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="jp-tbody">
                        @foreach ($jadwalList as $idx => $j)
                            <tr data-id="{{ $j['id'] }}">
                                <td>{{ $idx + 1 }}</td>
                                <td class="cell-strong">{{ $j['hari'] }}</td>
                                <td class="cell-num">{{ $j['jam_ke'] }}</td>
                                <td class="cell-num">{{ $j['mulai'] }}</td>
                                <td class="cell-num">{{ $j['selesai'] }}</td>
                                <td class="cell-strong">{{ $j['kelas'] }}</td>
                                <td>{{ $j['mapel'] }}</td>
                                <td>{{ $j['guru'] }}</td>
                                <td class="cell-muted">{{ $j['periode'] }}</td>
                                <td class="td-right">
                                    <div class="row-actions">
                                        <button type="button" class="btn btn--outline btn--sm" data-detail="{{ $j['id'] }}">Lihat Detail</button>
                                        <button type="button" class="btn btn--soft btn--sm" data-edit="{{ $j['id'] }}">Edit</button>
                                        <button type="button" class="btn btn--danger-soft btn--sm" data-delete="{{ $j['id'] }}">Hapus</button>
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
                    <span id="jp-footer-total">dari {{ count($jadwalList) }} jadwal</span>
                </div>
                <div class="pagination" id="jp-pagination" aria-label="Navigasi halaman"></div>
            </div>
        </div>

        {{-- Tampilan Jadwal Mingguan --}}
        <div id="view-grid" class="schedule-grid hidden"></div>
    </section>

    {{-- Modal Detail --}}
    <div id="detail-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="detail-title">
        <div class="modal modal-wide">
            <div class="modal__head">
                <h3 id="detail-title" class="modal__title">Detail Jadwal Pelajaran</h3>
                <button type="button" class="modal__close" data-close-modal="detail-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="modal__body">
                <dl class="detail-list">
                    <dt>Hari</dt><dd id="md-hari">-</dd>
                    <dt>Jam Ke</dt><dd id="md-jam">-</dd>
                    <dt>Waktu</dt><dd id="md-waktu">-</dd>
                    <dt>Kelas</dt><dd id="md-kelas">-</dd>
                    <dt>Mata Pelajaran</dt><dd id="md-mapel">-</dd>
                    <dt>Guru Pengajar</dt><dd id="md-guru">-</dd>
                    <dt>Periode Akademik</dt><dd id="md-periode">-</dd>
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
                <button type="button" class="modal__close" data-close-modal="form-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <form id="jadwal-form">
                <div class="modal__body">
                    <input type="hidden" id="f-id" value="">
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="f-hari" class="form-label">Hari</label>
                            <select id="f-hari" class="control">
                                @foreach ($hariOptions as $hari)
                                    <option value="{{ $hari }}">{{ $hari }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="f-jam" class="form-label">Jam Ke</label>
                            <input id="f-jam" type="text" class="control" placeholder="Contoh: 1–2" required>
                        </div>
                        <div class="form-field">
                            <label for="f-mulai" class="form-label">Waktu Mulai</label>
                            <input id="f-mulai" type="text" class="control" placeholder="Contoh: 07.00" required>
                        </div>
                        <div class="form-field">
                            <label for="f-selesai" class="form-label">Waktu Selesai</label>
                            <input id="f-selesai" type="text" class="control" placeholder="Contoh: 08.30" required>
                        </div>
                        <div class="form-field">
                            <label for="f-kelas" class="form-label">Kelas</label>
                            <input id="f-kelas" type="text" class="control" placeholder="Contoh: X A" required>
                        </div>
                        <div class="form-field">
                            <label for="f-periode" class="form-label">Periode Akademik</label>
                            <select id="f-periode" class="control">
                                <option value="2026/2027 Ganjil">2026/2027 Ganjil</option>
                                <option value="2026/2027 Genap">2026/2027 Genap</option>
                            </select>
                        </div>
                        <div class="form-field form-field--full">
                            <label for="f-mapel" class="form-label">Mata Pelajaran</label>
                            <input id="f-mapel" type="text" class="control" placeholder="Contoh: Informatika" required>
                        </div>
                        <div class="form-field form-field--full">
                            <label for="f-guru" class="form-label">Guru Pengajar</label>
                            <input id="f-guru" type="text" class="control" placeholder="Nama lengkap guru" required>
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
                <button type="button" class="modal__close" data-close-modal="delete-modal" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="modal__body">
                <p id="del-desc" style="font-size: 13.5px; line-height: 1.55; color: var(--color-neutral-800);"></p>
            </div>
            <div class="modal__foot">
                <button type="button" class="btn btn--outline" data-close-modal="delete-modal">Batal</button>
                <button type="button" class="btn btn--danger" id="del-confirm">Ya, Hapus</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const jadwalList = @json($jadwalList);
            const hariOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            let nextId = jadwalList.reduce((max, item) => Math.max(max, Number(item.id) || 0), 0) + 1;
            const pageSize = 10;
            let currentPage = 1;
            let activeDetailId = null;
            let pendingDeleteId = null;

            const searchInput = document.getElementById('jp-search');
            const periodeSelect = document.getElementById('jp-periode');
            const hariSelect = document.getElementById('jp-hari');
            const kelasSelect = document.getElementById('jp-kelas');
            const guruSelect = document.getElementById('jp-guru');
            const mapelSelect = document.getElementById('jp-mapel');
            const resetBtn = document.getElementById('jp-reset');
            const tbody = document.getElementById('jp-tbody');
            const gridEl = document.getElementById('view-grid');
            const tableWrap = document.getElementById('view-table');
            const countLabel = document.getElementById('jp-count');
            const footerTotal = document.getElementById('jp-footer-total');
            const tabTable = document.getElementById('tab-table');
            const tabGrid = document.getElementById('tab-grid');
            const pagination = document.getElementById('jp-pagination');

            function notify(message) {
                if (typeof window.showToast === 'function') window.showToast(message);
                else window.alert(message);
            }

            function syncSelectOptions(selectEl, field, defaultLabel) {
                const current = selectEl.value;
                const vals = Array.from(new Set(jadwalList.map(j => j[field]))).sort();
                selectEl.innerHTML = '<option value="">' + defaultLabel + '</option>';
                vals.forEach(v => {
                    const opt = document.createElement('option');
                    opt.value = v;
                    opt.textContent = v;
                    selectEl.appendChild(opt);
                });
                if (vals.includes(current)) selectEl.value = current;
            }

            function getFiltered() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const periode = periodeSelect?.value || '';
                const hari = hariSelect?.value || '';
                const kelas = kelasSelect?.value || '';
                const guru = guruSelect?.value || '';
                const mapel = mapelSelect?.value || '';
                return jadwalList.filter(j => {
                    const hay = (j.kelas + ' ' + j.guru + ' ' + j.mapel + ' ' + j.hari).toLowerCase();
                    return (!q || hay.includes(q))
                        && (!periode || j.periode === periode)
                        && (!hari || j.hari === hari)
                        && (!kelas || j.kelas === kelas)
                        && (!guru || j.guru === guru)
                        && (!mapel || j.mapel === mapel);
                });
            }

            function exportCsv() {
                const rows = getFiltered();
                if (!rows.length) {
                    notify('Tidak ada data jadwal untuk diekspor.');
                    return;
                }

                const headers = [
                    'No.',
                    'Hari',
                    'Jam Ke',
                    'Waktu Mulai',
                    'Waktu Selesai',
                    'Kelas',
                    'Mata Pelajaran',
                    'Guru Pengajar',
                    'Periode Akademik'
                ];

                const csvEscape = value => '"' + String(value ?? '').replace(/"/g, '""') + '"';
                const lines = [
                    headers.map(csvEscape).join(','),
                    ...rows.map((j, index) => [
                        index + 1,
                        j.hari,
                        j.jam_ke,
                        j.mulai,
                        j.selesai,
                        j.kelas,
                        j.mapel,
                        j.guru,
                        j.periode
                    ].map(csvEscape).join(','))
                ];

                const csv = '\uFEFF' + lines.join('\r\n');
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = 'Jadwal_Pelajaran.csv';
                document.body.appendChild(link);
                link.click();
                link.remove();
                window.setTimeout(() => URL.revokeObjectURL(url), 1000);
                notify('Data jadwal berhasil diekspor.');
            }

            document.getElementById('jp-export')?.addEventListener('click', exportCsv);

            function renderAll() {
                const filtered = getFiltered();

                // Table view (pagination applies to table; weekly grid shows all filtered items)
                const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
                currentPage = Math.min(Math.max(1, currentPage), totalPages);
                const startIndex = (currentPage - 1) * pageSize;
                const pageItems = filtered.slice(startIndex, startIndex + pageSize);
                tbody.innerHTML = '';
                if (!filtered.length) {
                    const tr = document.createElement('tr'); tr.className = 'empty-row';
                    const td = document.createElement('td'); td.colSpan = 10;
                    td.textContent = 'Tidak ada jadwal pelajaran yang sesuai dengan filter.';
                    tr.appendChild(td); tbody.appendChild(tr);
                } else {
                    pageItems.forEach((j, idx) => {
                        const tr = document.createElement('tr'); tr.dataset.id = j.id;
                        const tdNo = document.createElement('td'); tdNo.textContent = startIndex + idx + 1;
                        const tdHari = document.createElement('td'); tdHari.className = 'cell-strong'; tdHari.textContent = j.hari;
                        const tdJam = document.createElement('td'); tdJam.className = 'cell-num'; tdJam.textContent = j.jam_ke;
                        const tdMulai = document.createElement('td'); tdMulai.className = 'cell-num'; tdMulai.textContent = j.mulai;
                        const tdSelesai = document.createElement('td'); tdSelesai.className = 'cell-num'; tdSelesai.textContent = j.selesai;
                        const tdKelas = document.createElement('td'); tdKelas.className = 'cell-strong'; tdKelas.textContent = j.kelas;
                        const tdMapel = document.createElement('td'); tdMapel.textContent = j.mapel;
                        const tdGuru = document.createElement('td'); tdGuru.textContent = j.guru;
                        const tdPer = document.createElement('td'); tdPer.className = 'cell-muted'; tdPer.textContent = j.periode;

                        const tdAksi = document.createElement('td'); tdAksi.className = 'td-right';
                        const wrap = document.createElement('div'); wrap.className = 'row-actions';
                        const bDet = document.createElement('button'); bDet.type = 'button'; bDet.className = 'btn btn--outline btn--sm'; bDet.textContent = 'Lihat Detail';
                        bDet.addEventListener('click', () => openDetail(j.id));
                        const bEdit = document.createElement('button'); bEdit.type = 'button'; bEdit.className = 'btn btn--soft btn--sm'; bEdit.textContent = 'Edit';
                        bEdit.addEventListener('click', () => openForm(j.id));
                        const bDel = document.createElement('button'); bDel.type = 'button'; bDel.className = 'btn btn--danger-soft btn--sm'; bDel.textContent = 'Hapus';
                        bDel.addEventListener('click', () => openDelete(j.id));
                        wrap.append(bDet, bEdit, bDel); tdAksi.appendChild(wrap);
                        tr.append(tdNo, tdHari, tdJam, tdMulai, tdSelesai, tdKelas, tdMapel, tdGuru, tdPer, tdAksi);
                        tbody.appendChild(tr);
                    });
                }

                // Weekly Grid view
                gridEl.innerHTML = '';
                hariOrder.forEach(hari => {
                    const dayItems = filtered.filter(j => j.hari === hari);
                    const col = document.createElement('div'); col.className = 'day-col';
                    const head = document.createElement('div'); head.className = 'day-col__head';
                    const title = document.createElement('span'); title.className = 'day-col__title'; title.textContent = hari;
                    const badge = document.createElement('span'); badge.className = 'day-col__count'; badge.textContent = dayItems.length + ' sesi';
                    head.append(title, badge); col.appendChild(head);

                    if (!dayItems.length) {
                        const emp = document.createElement('p'); emp.className = 'day-empty'; emp.textContent = 'Tidak ada jadwal';
                        col.appendChild(emp);
                    } else {
                        dayItems.forEach(j => {
                            const card = document.createElement('div'); card.className = 'sched-card';
                            const top = document.createElement('div'); top.className = 'sched-card__top';
                            const time = document.createElement('span'); time.textContent = 'Jam ' + j.jam_ke + ' · ' + j.mulai + '–' + j.selesai;
                            const kls = document.createElement('span'); kls.className = 'sched-card__kelas'; kls.textContent = j.kelas;
                            top.append(time, kls);
                            const mapel = document.createElement('div'); mapel.className = 'sched-card__mapel'; mapel.textContent = j.mapel;
                            const guru = document.createElement('div'); guru.className = 'sched-card__guru'; guru.textContent = j.guru;
                            card.append(top, mapel, guru);
                            card.addEventListener('click', () => openDetail(j.id));
                            col.appendChild(card);
                        });
                    }
                    gridEl.appendChild(col);
                });

                countLabel.textContent = 'Menampilkan ' + filtered.length + ' jadwal';
                footerTotal.textContent = 'dari ' + filtered.length + ' jadwal';
                if (pagination) {
                    pagination.innerHTML = '';
                    const addPageButton = (label, page, disabled, active) => {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'page-btn' + (active ? ' page-btn--active' : '');
                        button.textContent = label;
                        button.disabled = disabled;
                        if (active) button.setAttribute('aria-current', 'page');
                        button.addEventListener('click', () => {
                            currentPage = page;
                            renderAll();
                        });
                        pagination.appendChild(button);
                    };
                    addPageButton('Sebelumnya', currentPage - 1, currentPage === 1, false);
                    for (let page = 1; page <= totalPages; page++) {
                        addPageButton(String(page), page, false, page === currentPage);
                    }
                    addPageButton('Berikutnya', currentPage + 1, currentPage === totalPages, false);
                }
            }

            function closeModal(id) { document.getElementById(id)?.classList.remove('is-open'); }

            function openDetail(id) {
                const j = jadwalList.find(i => i.id === id); if (!j) return;
                activeDetailId = id;
                document.getElementById('md-hari').textContent = j.hari;
                document.getElementById('md-jam').textContent = 'Jam ke ' + j.jam_ke;
                document.getElementById('md-waktu').textContent = j.mulai + ' – ' + j.selesai + ' WIB';
                document.getElementById('md-kelas').textContent = j.kelas;
                document.getElementById('md-mapel').textContent = j.mapel;
                document.getElementById('md-guru').textContent = j.guru;
                document.getElementById('md-periode').textContent = j.periode;
                document.getElementById('detail-modal').classList.add('is-open');
            }

            function openForm(id) {
                const isEdit = Boolean(id);
                document.getElementById('form-modal-title').textContent = isEdit ? 'Edit Jadwal Pelajaran' : 'Tambah Jadwal Pelajaran';
                document.getElementById('f-submit-btn').textContent = isEdit ? 'Simpan Perubahan' : 'Simpan';
                if (isEdit) {
                    const j = jadwalList.find(i => i.id === id); if (!j) return;
                    document.getElementById('f-id').value = j.id;
                    document.getElementById('f-hari').value = j.hari;
                    document.getElementById('f-jam').value = j.jam_ke;
                    document.getElementById('f-mulai').value = j.mulai;
                    document.getElementById('f-selesai').value = j.selesai;
                    document.getElementById('f-kelas').value = j.kelas;
                    document.getElementById('f-periode').value = j.periode;
                    document.getElementById('f-mapel').value = j.mapel;
                    document.getElementById('f-guru').value = j.guru;
                } else {
                    document.getElementById('jadwal-form').reset();
                    document.getElementById('f-id').value = '';
                }
                document.getElementById('form-modal').classList.add('is-open');
            }

            function openDelete(id) {
                const j = jadwalList.find(i => i.id === id); if (!j) return;
                pendingDeleteId = id;
                document.getElementById('del-desc').textContent = 'Jadwal ' + j.mapel + ' kelas ' + j.kelas + ' (' + j.hari + ', jam ' + j.jam_ke + ') akan dihapus dari daftar simulasi.';
                document.getElementById('delete-modal').classList.add('is-open');
            }

            tabTable?.addEventListener('click', () => {
                tabTable.classList.add('is-active'); tabTable.setAttribute('aria-selected', 'true');
                tabGrid.classList.remove('is-active'); tabGrid.setAttribute('aria-selected', 'false');
                tableWrap.classList.remove('hidden'); gridEl.classList.add('hidden');
            });

            tabGrid?.addEventListener('click', () => {
                tabGrid.classList.add('is-active'); tabGrid.setAttribute('aria-selected', 'true');
                tabTable.classList.remove('is-active'); tabTable.setAttribute('aria-selected', 'false');
                gridEl.classList.remove('hidden'); tableWrap.classList.add('hidden');
            });

            document.querySelectorAll('[data-detail]').forEach(btn => btn.addEventListener('click', () => openDetail(Number(btn.dataset.detail))));
            document.querySelectorAll('[data-edit]').forEach(btn => btn.addEventListener('click', () => openForm(Number(btn.dataset.edit))));
            document.querySelectorAll('[data-delete]').forEach(btn => btn.addEventListener('click', () => openDelete(Number(btn.dataset.delete))));
            document.getElementById('btn-tambah-jadwal')?.addEventListener('click', () => openForm(null));
            document.getElementById('md-edit-btn')?.addEventListener('click', () => { closeModal('detail-modal'); if (activeDetailId) openForm(activeDetailId); });

            document.getElementById('del-confirm')?.addEventListener('click', () => {
                const idx = jadwalList.findIndex(i => i.id === pendingDeleteId);
                if (idx !== -1) jadwalList.splice(idx, 1);
                pendingDeleteId = null;
                closeModal('delete-modal');
                renderAll();
                notify('Jadwal pelajaran berhasil dihapus.');
            });

            document.getElementById('jadwal-form')?.addEventListener('submit', function (e) {
                e.preventDefault();
                const idVal = document.getElementById('f-id').value;
                const timePattern = /^(?:[01]\d|2[0-3])\.[0-5]\d$/;
                const mulai = document.getElementById('f-mulai').value.trim();
                const selesai = document.getElementById('f-selesai').value.trim();
                if (!timePattern.test(mulai) || !timePattern.test(selesai)) {
                    notify('Format waktu harus HH.MM, contoh 07.00 atau 13.30.');
                    return;
                }
                const toMinutes = value => Number(value.slice(0, 2)) * 60 + Number(value.slice(3, 5));
                if (toMinutes(selesai) <= toMinutes(mulai)) {
                    notify('Waktu selesai harus lebih besar dari waktu mulai.');
                    return;
                }
                const payload = {
                    hari: document.getElementById('f-hari').value,
                    jam_ke: document.getElementById('f-jam').value.trim(),
                    mulai,
                    selesai,
                    kelas: document.getElementById('f-kelas').value.trim(),
                    periode: document.getElementById('f-periode').value,
                    mapel: document.getElementById('f-mapel').value.trim(),
                    guru: document.getElementById('f-guru').value.trim(),
                };
                const conflict = jadwalList.find(item => {
                    if (idVal && Number(idVal) === Number(item.id)) return false;
                    if (item.hari !== payload.hari || item.periode !== payload.periode) return false;
                    const overlaps = toMinutes(payload.mulai) < toMinutes(item.selesai) && toMinutes(payload.selesai) > toMinutes(item.mulai);
                    if (!overlaps) return false;
                    return item.kelas === payload.kelas || item.guru === payload.guru;
                });
                if (conflict) {
                    notify('Jadwal bentrok: kelas atau guru sudah memiliki jadwal pada waktu tersebut.');
                    return;
                }
                if (idVal) {
                    const idx = jadwalList.findIndex(i => i.id === Number(idVal));
                    if (idx !== -1) jadwalList[idx] = { ...jadwalList[idx], ...payload };
                    notify('Jadwal pelajaran berhasil diperbarui.');
                } else {
                    jadwalList.push({ id: nextId++, ...payload });
                    notify('Jadwal pelajaran baru berhasil ditambahkan.');
                }
                syncSelectOptions(kelasSelect, 'kelas', 'Semua Kelas');
                syncSelectOptions(guruSelect, 'guru', 'Semua Guru');
                syncSelectOptions(mapelSelect, 'mapel', 'Semua Mata Pelajaran');
                renderAll();
                closeModal('form-modal');
            });

            [searchInput, periodeSelect, hariSelect, kelasSelect, guruSelect, mapelSelect].forEach(el => {
                if (!el) return;
                el.addEventListener('input', () => { currentPage = 1; renderAll(); });
                el.addEventListener('change', () => { currentPage = 1; renderAll(); });
            });

            resetBtn?.addEventListener('click', () => {
                searchInput.value = '';
                periodeSelect.value = '2026/2027 Ganjil';
                hariSelect.value = '';
                kelasSelect.value = '';
                guruSelect.value = '';
                mapelSelect.value = '';
                currentPage = 1;
                renderAll();
            });

            document.querySelectorAll('[data-close-modal]').forEach(btn => btn.addEventListener('click', () => closeModal(btn.dataset.closeModal)));
            ['detail-modal', 'form-modal', 'delete-modal'].forEach(id => { const m = document.getElementById(id); m?.addEventListener('click', e => { if (e.target === m) closeModal(id); }); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeModal('detail-modal'); closeModal('form-modal'); closeModal('delete-modal'); } });

            renderAll();
        })();
    </script>
@endpush
