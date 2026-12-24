@extends('layouts.guru', ['activeMenu' => 'presensi'])

@section('title', 'Presensi Siswa')
@section('breadcrumb', 'Presensi Siswa')

@push('styles')
    .presensi-page { display: flex; flex-direction: column; gap: 16px; padding-bottom: 70px; }
    .page-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; }
    .page-title { font-family: var(--font-heading); font-size: 26px; font-weight: 700; line-height: 1.3; }
    .page-subtitle { margin-top: 4px; color: var(--color-neutral-600); font-size: 13px; }
    .header-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .semester-chip { display: inline-flex; align-items: center; gap: 8px; height: 36px; padding: 0 13px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: var(--color-primary-50); color: var(--color-primary-700); font-size: 12px; font-weight: 600; }
    .semester-chip span { width: 8px; height: 8px; border-radius: 50%; background: var(--color-success); }
    .btn-export { display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 36px; padding: 0 14px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: white; color: var(--color-neutral-800); font-size: 12px; font-weight: 600; cursor: pointer; }
    .btn-export:hover { background: var(--color-neutral-100); }
    .btn-export svg { width: 16px; height: 16px; }

    .info-card { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px 20px; padding: 18px 16px; }
    .info-item { min-width: 0; }
    .info-label { color: var(--color-neutral-600); font-size: 12px; margin-bottom: 4px; }
    .info-value { color: var(--color-neutral-950); font-size: 13px; font-weight: 600; }
    .info-status { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 20px; background: var(--color-info-bg); color: var(--color-info); font-size: 11px; font-weight: 600; white-space: nowrap; }

    .stats-grid { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 12px; }
    .stat-card { display: flex; justify-content: space-between; align-items: center; gap: 8px; min-height: 54px; padding: 12px 15px; }
    .stat-label { color: var(--color-neutral-600); font-size: 12px; }
    .stat-value { font-family: var(--font-heading); font-size: 21px; font-weight: 700; }
    .stat-value--success { color: var(--color-success); }
    .stat-value--warning { color: var(--color-warning); }
    .stat-value--info { color: var(--color-info); }
    .stat-value--danger { color: var(--color-error); }

    .attendance-card { overflow: hidden; }
    .attendance-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 13px 16px; border-bottom: 1px solid var(--color-neutral-200); }
    .search-box { display: flex; align-items: center; gap: 10px; width: min(100%, 385px); height: 36px; padding: 0 12px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: white; }
    .search-box svg { width: 17px; height: 17px; color: var(--color-neutral-600); flex-shrink: 0; }
    .search-box input { width: 100%; border: none; outline: none; background: transparent; color: var(--color-neutral-950); font: inherit; font-size: 12px; }
    .search-box input::placeholder { color: var(--color-neutral-400); }
    .toolbar-right { display: flex; align-items: center; justify-content: flex-end; gap: 12px; }
    .showing-text { color: var(--color-neutral-600); font-size: 11px; white-space: nowrap; }
    .btn-all-present { display: inline-flex; align-items: center; justify-content: center; gap: 7px; height: 36px; padding: 0 13px; border: 1px solid var(--color-success-border); border-radius: 8px; background: var(--color-primary-50); color: var(--color-primary-700); font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap; }
    .btn-all-present:hover { background: var(--color-primary-100); }
    .btn-all-present svg { width: 16px; height: 16px; }

    .table-wrap { width: 100%; overflow-x: auto; }
    .attendance-table { width: 100%; border-collapse: collapse; min-width: 850px; }
    .attendance-table th { padding: 12px; background: var(--color-neutral-100); color: var(--color-neutral-800); text-align: left; font-size: 14px; font-weight: 600; white-space: nowrap; }
    .attendance-table td { padding: 10px 12px; border-top: 1px solid var(--color-neutral-200); color: var(--color-neutral-800); font-size: 14px; vertical-align: middle; }
    .attendance-table tbody tr:hover { background: #FAFCFA; }
    .attendance-table .number-cell { width: 42px; color: var(--color-neutral-600); }
    .attendance-table .nisn-cell { white-space: nowrap; font-variant-numeric: tabular-nums; }
    .attendance-table .name-cell { min-width: 170px; color: var(--color-neutral-950); font-weight: 600; }
    .attendance-table .gender-cell { white-space: nowrap; }
    .status-options { display: flex; align-items: center; gap: 5px; }
    .status-option { min-width: 48px; height: 30px; padding: 0 9px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: white; color: var(--color-neutral-800); font: inherit; font-size: 12px; cursor: pointer; transition: .15s ease; }
    .status-option:hover { border-color: var(--color-neutral-400); background: var(--color-neutral-100); }
    .status-option.active[data-status="Hadir"] { border-color: var(--color-success); background: var(--color-success-bg); color: var(--color-success); font-weight: 700; }
    .status-option.active[data-status="Sakit"] { border-color: var(--color-warning); background: var(--color-warning-bg); color: #91620C; font-weight: 700; }
    .status-option.active[data-status="Izin"] { border-color: var(--color-info); background: var(--color-info-bg); color: var(--color-info); font-weight: 700; }
    .status-option.active[data-status="Alpa"] { border-color: var(--color-error); background: var(--color-error-bg); color: var(--color-error); font-weight: 700; }
    .note-input { width: 100%; min-width: 150px; height: 30px; padding: 0 9px; border: 1px solid var(--color-neutral-200); border-radius: 8px; outline: none; background: white; color: var(--color-neutral-800); font: inherit; font-size: 13px; }
    .note-input:focus { border-color: var(--color-primary-500); box-shadow: 0 0 0 2px rgba(45,154,104,.1); }
    .note-input::placeholder { color: var(--color-neutral-400); }
    .empty-search { display: none; padding: 28px; color: var(--color-neutral-600); text-align: center; font-size: 13px; }

    .bottom-bar { position: fixed; right: 0; bottom: 0; left: var(--sidebar-width); z-index: 20; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 30px; border-top: 1px solid var(--color-neutral-200); background: rgba(255,255,255,.96); backdrop-filter: blur(8px); }
    .bottom-warning { color: #91620C; font-size: 12px; font-weight: 600; }
    .bottom-actions { display: flex; align-items: center; gap: 10px; }
    .btn-back, .btn-save { display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 38px; padding: 0 16px; border-radius: 9px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .btn-back { border: 1px solid var(--color-neutral-200); background: white; color: var(--color-neutral-800); }
    .btn-save { border: 1px solid var(--color-primary-600); background: var(--color-primary-600); color: white; }
    .btn-save:hover { background: var(--color-primary-700); }
    .btn-save svg { width: 16px; height: 16px; }
    .btn-save:disabled { opacity: .6; cursor: not-allowed; }

    @media (max-width: 1100px) {
        .stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .info-card { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 700px) {
        .page-title { font-size: 22px; }
        .info-card { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .attendance-toolbar { align-items: stretch; flex-direction: column; }
        .search-box { width: 100%; }
        .toolbar-right { justify-content: space-between; }
        .bottom-bar { left: 0; padding: 10px 14px; }
        .bottom-warning { font-size: 10px; }
        .btn-back, .btn-save { padding: 0 10px; font-size: 11px; }
    }
@endpush

@section('content')
@php
    // Data contoh tampilan. Nantinya dapat diganti dengan data dari database.
    $siswa = [
        ['nisn' => '0084129301', 'nama' => 'Ahmad Fauzan Hakim', 'gender' => 'Laki-laki', 'status' => 'Hadir', 'keterangan' => ''],
        ['nisn' => '0084129302', 'nama' => 'Aisyah Putri Rahmawati', 'gender' => 'Perempuan', 'status' => 'Hadir', 'keterangan' => ''],
        ['nisn' => '0084129303', 'nama' => 'Bagas Pratama Wijaya', 'gender' => 'Laki-laki', 'status' => 'Sakit', 'keterangan' => 'Surat keterangan dokter'],
        ['nisn' => '0084129304', 'nama' => 'Citra Dewi Lestari', 'gender' => 'Perempuan', 'status' => 'Hadir', 'keterangan' => ''],
        ['nisn' => '0084129305', 'nama' => 'Dimas Arya Saputra', 'gender' => 'Laki-laki', 'status' => 'Hadir', 'keterangan' => ''],
        ['nisn' => '0084129306', 'nama' => 'Farah Nabila Azzahra', 'gender' => 'Perempuan', 'status' => 'Izin', 'keterangan' => 'Izin kegiatan lomba KSM'],
        ['nisn' => '0084129307', 'nama' => 'Gilang Ramadhan', 'gender' => 'Laki-laki', 'status' => 'Hadir', 'keterangan' => ''],
        ['nisn' => '0084129308', 'nama' => 'Hana Khairunnisa', 'gender' => 'Perempuan', 'status' => 'Hadir', 'keterangan' => ''],
        ['nisn' => '0084129309', 'nama' => 'Ilham Maulana Yusuf', 'gender' => 'Laki-laki', 'status' => 'Hadir', 'keterangan' => ''],
        ['nisn' => '0084129310', 'nama' => 'Nadia Safitri', 'gender' => 'Perempuan', 'status' => 'Hadir', 'keterangan' => ''],
        ['nisn' => '0084129311', 'nama' => 'Rafi Akbar Hidayat', 'gender' => 'Laki-laki', 'status' => '', 'keterangan' => ''],
        ['nisn' => '0084129312', 'nama' => 'Zahra Aulia Putri', 'gender' => 'Perempuan', 'status' => '', 'keterangan' => ''],
    ];

    $totalSiswa = count($siswa);
    $tanggalPresensi = now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y');
    $namaGuru = auth()->user()->nama_pengguna ?? 'Budi Santoso, S.Pd.';
@endphp

<div class="presensi-page">
    <div class="page-header">
        <div>
            <h1 class="page-title">Presensi Siswa</h1>
            <p class="page-subtitle">Kelola kehadiran siswa pada kegiatan belajar mengajar.</p>
        </div>

        <div class="header-actions">
            <div class="semester-chip"><span></span> Semester Ganjil 2026/2027</div>
            <button type="button" class="btn-export" id="exportExcel">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v12m0 0 4-4m-4 4-4-4"/>
                    <path d="M5 17v3h14v-3"/>
                </svg>
                Unduh Excel
            </button>
        </div>
    </div>

    <div class="card info-card">
        <div class="info-item">
            <div class="info-label">Hari dan Tanggal</div>
            <div class="info-value">{{ $tanggalPresensi }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Nama Kelas & Ruang</div>
            <div class="info-value">X B • Ruang 102</div>
        </div>
        <div class="info-item">
            <div class="info-label">Mata Pelajaran</div>
            <div class="info-value">Informatika</div>
        </div>
        <div class="info-item">
            <div class="info-label">Nama Guru</div>
            <div class="info-value">{{ $namaGuru }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Jam Pelajaran</div>
            <div class="info-value">Jam 3–4 (08.30–10.00 WIB)</div>
        </div>
        <div class="info-item">
            <div class="info-label">Waktu Mulai KBM</div>
            <div class="info-value">08.32 WIB</div>
        </div>
        <div class="info-item" style="grid-column: span 2; display:flex; align-items:flex-end; justify-content:flex-end;">
            <span class="info-status">● KBM Berlangsung • Tervalidasi QR</span>
        </div>
    </div>

    <div class="stats-grid">
        <div class="card stat-card">
            <span class="stat-label">Total Siswa</span>
            <strong class="stat-value" id="totalCount">{{ $totalSiswa }}</strong>
        </div>
        <div class="card stat-card">
            <span class="stat-label">Hadir</span>
            <strong class="stat-value stat-value--success" id="hadirCount">0</strong>
        </div>
        <div class="card stat-card">
            <span class="stat-label">Sakit</span>
            <strong class="stat-value stat-value--warning" id="sakitCount">0</strong>
        </div>
        <div class="card stat-card">
            <span class="stat-label">Izin</span>
            <strong class="stat-value stat-value--info" id="izinCount">0</strong>
        </div>
        <div class="card stat-card">
            <span class="stat-label">Alpa</span>
            <strong class="stat-value stat-value--danger" id="alpaCount">0</strong>
        </div>
        <div class="card stat-card">
            <span class="stat-label">Belum Diisi</span>
            <strong class="stat-value" id="belumCount">0</strong>
        </div>
    </div>

    <div class="card attendance-card">
        <div class="attendance-toolbar">
            <label class="search-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
                </svg>
                <input type="search" id="searchStudent" placeholder="Cari nama siswa atau NISN..." autocomplete="off">
            </label>

            <div class="toolbar-right">
                <span class="showing-text" id="showingText">Menampilkan {{ $totalSiswa }} dari {{ $totalSiswa }} siswa</span>
                <button type="button" class="btn-all-present" id="markAllPresent">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m3 12 5 5L21 4"/><path d="m3 19 2 2 4-4"/>
                    </svg>
                    Tandai Semua Hadir
                </button>
            </div>
        </div>

        <form id="attendanceForm">
            @csrf
            <div class="table-wrap">
                <table class="attendance-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Kelamin</th>
                            <th>Status Kehadiran</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="studentTable">
                        @foreach ($siswa as $index => $item)
                            <tr class="student-row"
                                data-name="{{ strtolower($item['nama']) }}"
                                data-nisn="{{ $item['nisn'] }}">
                                <td class="number-cell">{{ $index + 1 }}</td>
                                <td class="nisn-cell">{{ $item['nisn'] }}</td>
                                <td class="name-cell">{{ $item['nama'] }}</td>
                                <td class="gender-cell">{{ $item['gender'] }}</td>
                                <td>
                                    <input type="hidden" name="presensi[{{ $item['nisn'] }}][nisn]" value="{{ $item['nisn'] }}">
                                    <input type="hidden" class="status-input" name="presensi[{{ $item['nisn'] }}][status]" value="{{ $item['status'] }}">
                                    <div class="status-options">
                                        @foreach (['Hadir', 'Sakit', 'Izin', 'Alpa'] as $status)
                                            <button type="button"
                                                class="status-option {{ $item['status'] === $status ? 'active' : '' }}"
                                                data-status="{{ $status }}"
                                                aria-pressed="{{ $item['status'] === $status ? 'true' : 'false' }}">
                                                {{ $status }}
                                            </button>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <input type="text"
                                        class="note-input"
                                        name="presensi[{{ $item['nisn'] }}][keterangan]"
                                        value="{{ $item['keterangan'] }}"
                                        placeholder="Catatan (opsional)">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="empty-search" id="emptySearch">Siswa tidak ditemukan.</div>
            </div>
        </form>
    </div>
</div>

<div class="bottom-bar">
    <div class="bottom-warning" id="bottomWarning">Memuat data presensi...</div>
    <div class="bottom-actions">
        <button type="button" class="btn-back" onclick="history.back()">Kembali</button>
        <button type="button" class="btn-save" id="saveAttendance">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                <path d="M17 21v-8H7v8M7 3v5h8"/>
            </svg>
            Simpan Presensi
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('studentTable');
    if (!table) return;
    const rows = Array.from(table.querySelectorAll('.student-row'));
    const searchInput = document.getElementById('searchStudent');

    const countElements = {
        Hadir: document.getElementById('hadirCount'),
        Sakit: document.getElementById('sakitCount'),
        Izin: document.getElementById('izinCount'),
        Alpa: document.getElementById('alpaCount'),
        Belum: document.getElementById('belumCount')
    };

    function updateCounts() {
        const counts = { Hadir: 0, Sakit: 0, Izin: 0, Alpa: 0, Belum: 0 };

        rows.forEach(row => {
            const status = row.querySelector('.status-input').value;
            if (status && counts[status] !== undefined) {
                counts[status]++;
            } else {
                counts.Belum++;
            }
        });

        Object.keys(counts).forEach(key => {
            if (countElements[key]) countElements[key].textContent = counts[key];
        });

        const warning = document.getElementById('bottomWarning');
        if (warning) {
            warning.textContent = counts.Belum > 0
                ? `${counts.Belum} siswa belum memiliki status kehadiran.`
                : 'Semua siswa sudah memiliki status kehadiran.';
        }
    }

    function setStatus(row, status) {
        row.querySelector('.status-input').value = status;

        row.querySelectorAll('.status-option').forEach(button => {
            const active = button.dataset.status === status;
            button.classList.toggle('active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        updateCounts();
    }

    rows.forEach(row => {
        row.querySelectorAll('.status-option').forEach(button => {
            button.addEventListener('click', () => {
                setStatus(row, button.dataset.status);
            });
        });
    });

    const markAllButton = document.getElementById('markAllPresent');
    if (markAllButton) {
        markAllButton.addEventListener('click', () => {
            rows.forEach(row => {
                const input = row.querySelector('.status-input');
                if (input) input.value = 'Hadir';
                row.querySelectorAll('.status-option').forEach(button => {
                    const active = button.dataset.status === 'Hadir';
                    button.classList.toggle('active', active);
                    button.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
            });
            updateCounts();
        });
    }

    if (searchInput) searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let visible = 0;

        rows.forEach(row => {
            const matches =
                row.dataset.name.includes(keyword) ||
                row.dataset.nisn.includes(keyword);

            row.style.display = matches ? '' : 'none';
            if (matches) visible++;
        });

        const showingText = document.getElementById('showingText');
        const emptySearch = document.getElementById('emptySearch');
        if (showingText) showingText.textContent = `Menampilkan ${visible} dari ${rows.length} siswa`;
        if (emptySearch) emptySearch.style.display = visible === 0 ? 'block' : 'none';
    });

    const saveButton = document.getElementById('saveAttendance');
    if (saveButton) saveButton.addEventListener('click', function () {
        const belum = rows.filter(row => !row.querySelector('.status-input').value);

        if (belum.length > 0) {
            alert(`Masih ada ${belum.length} siswa yang belum memiliki status kehadiran.`);
            return;
        }

        // Simpan permanen memerlukan endpoint POST dan controller Laravel.
        alert('Data presensi sudah lengkap. Hubungkan tombol ini ke endpoint penyimpanan presensi untuk menyimpan ke database.');
    });

    const exportButton = document.getElementById('exportExcel');
    if (exportButton) exportButton.addEventListener('click', function () {
        const headers = ['No', 'NISN', 'Nama Siswa', 'Jenis Kelamin', 'Status Kehadiran', 'Keterangan'];
        const data = rows.map((row, index) => [
            index + 1,
            row.dataset.nisn,
            row.querySelector('.name-cell').textContent.trim(),
            row.querySelector('.gender-cell').textContent.trim(),
            row.querySelector('.status-input').value || 'Belum Diisi',
            row.querySelector('.note-input').value
        ]);

        const escapeCsv = value => `"${String(value ?? '').replace(/"/g, '""')}"`;
        const csv = [headers, ...data].map(line => line.map(escapeCsv).join(';')).join('\n');
        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'presensi-siswa.csv';
        link.click();

        setTimeout(() => URL.revokeObjectURL(url), 1000);
    });

    updateCounts();
});
</script>
@endpush
