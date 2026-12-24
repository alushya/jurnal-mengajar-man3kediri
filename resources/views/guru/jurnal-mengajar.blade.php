@extends('layouts.guru', ['activeMenu' => 'jurnal'])

@section('title', 'Jurnal Mengajar')
@section('breadcrumb', 'Jurnal Mengajar')

@push('styles')
    .journal-page { display: flex; flex-direction: column; gap: 16px; padding-bottom: 75px; }
    .journal-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; flex-wrap: wrap; }
    .journal-title { font-family: var(--font-heading); font-size: 25px; font-weight: 700; }
    .journal-subtitle { margin-top: 4px; color: var(--color-neutral-600); font-size: 13px; }
    .header-tags { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .semester-tag, .waiting-tag { display: inline-flex; align-items: center; gap: 7px; padding: 7px 11px; border-radius: 20px; font-size: 12px; font-weight: 700; white-space: nowrap; }
    .semester-tag { border: 1px solid var(--color-neutral-200); background: var(--color-primary-50); color: var(--color-primary-700); }
    .semester-tag span { width: 7px; height: 7px; border-radius: 50%; background: var(--color-success); }
    .waiting-tag { background: var(--color-warning-bg); color: #91620C; }

    .notice { display: flex; align-items: center; gap: 9px; padding: 11px 14px; border: 1px solid #CFE3F8; border-radius: 9px; background: #EEF6FF; color: #28618D; font-size: 13px; }
    .notice svg { width: 15px; height: 15px; flex-shrink: 0; }

    .journal-card { padding: 18px; }
    .card-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 12px; margin-bottom: 14px; border-bottom: 1px solid var(--color-neutral-200); }
    .card-heading h2 { font-family: var(--font-heading); font-size: 16px; font-weight: 700; }
    .card-heading p { margin-top: 3px; color: var(--color-neutral-600); font-size: 12px; }
    .heading-note { color: var(--color-neutral-500); font-size: 12px; white-space: nowrap; }

    .session-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 13px 18px; }
    .session-label { margin-bottom: 3px; color: var(--color-neutral-600); font-size: 12px; }
    .session-value { color: var(--color-neutral-900); font-size: 13px; font-weight: 700; }

    .field { display: flex; flex-direction: column; gap: 7px; min-width: 0; }
    .field label { color: var(--color-neutral-800); font-size: 13px; font-weight: 700; }
    .required { color: var(--color-error); }
    .field-help { color: var(--color-neutral-500); font-size: 12px; line-height: 1.5; }
    .field textarea, .field input, .field select { width: 100%; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: white; color: var(--color-neutral-900); font: inherit; font-size: 13px; outline: none; }
    .field textarea { min-height: 65px; padding: 11px; resize: vertical; }
    .field input, .field select { height: 37px; padding: 0 11px; }
    .field textarea:focus, .field input:focus, .field select:focus { border-color: var(--color-primary-500); box-shadow: 0 0 0 2px rgba(45,154,104,.1); }
    .field textarea::placeholder, .field input::placeholder { color: var(--color-neutral-400); }
    .field-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 15px; }
    .field-stack { display: flex; flex-direction: column; gap: 15px; }

    .choice-field { position: relative; }
    .choice-input { display: flex; align-items: center; gap: 9px; height: 37px; padding: 0 11px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: white; }
    .choice-input svg { width: 15px; height: 15px; color: var(--color-neutral-500); flex-shrink: 0; }
    .choice-input input { height: 100%; padding: 0; border: none; outline: none; box-shadow: none !important; }
    .choice-input input:focus { border: none; }
    .selected-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 6px; }
    .selected-tag { display: inline-flex; align-items: center; gap: 6px; padding: 5px 8px; border-radius: 6px; background: var(--color-primary-50); color: var(--color-primary-700); font-size: 12px; font-weight: 600; }
    .selected-tag button { padding: 0; border: none; background: transparent; color: inherit; font-size: 13px; cursor: pointer; }

    .attendance-summary { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 9px; margin-bottom: 12px; }
    .attendance-stat { display: flex; align-items: center; justify-content: space-between; gap: 6px; padding: 11px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: #FAFBFA; }
    .attendance-stat span { color: var(--color-neutral-600); font-size: 12px; }
    .attendance-stat strong { font-family: var(--font-heading); font-size: 17px; }
    .green { color: var(--color-success); }
    .yellow { color: #91620C; }
    .blue { color: var(--color-info); }
    .red { color: var(--color-error); }
    .mini-table-wrap { overflow-x: auto; }
    .mini-table { width: 100%; border-collapse: collapse; min-width: 600px; }
    .mini-table th { padding: 11px 10px; background: var(--color-neutral-100); color: var(--color-neutral-700); text-align: left; font-size: 14px; }
    .mini-table td { padding: 10px; border-bottom: 1px solid var(--color-neutral-200); color: var(--color-neutral-800); font-size: 14px; }
    .mini-status { display: inline-block; padding: 4px 7px; border-radius: 20px; background: var(--color-success-bg); color: var(--color-success); font-size: 12px; font-weight: 700; }
    .mini-status.izin { background: var(--color-info-bg); color: var(--color-info); }
    .mini-status.sakit { background: var(--color-warning-bg); color: #91620C; }
    .mini-status.alpa { background: var(--color-error-bg); color: var(--color-error); }
    .btn-view { display: inline-flex; align-items: center; gap: 5px; padding: 7px 10px; border: 1px solid var(--color-neutral-200); border-radius: 7px; background: white; color: var(--color-neutral-800); font-size: 12px; font-weight: 600; text-decoration: none; }

    .journal-footer { position: fixed; right: 0; bottom: 0; left: var(--sidebar-width); z-index: 20; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 11px 25px; border-top: 1px solid var(--color-neutral-200); background: rgba(255,255,255,.96); backdrop-filter: blur(8px); }
    .footer-actions { display: flex; align-items: center; gap: 9px; }
    .btn-footer { display: inline-flex; align-items: center; justify-content: center; gap: 7px; height: 36px; padding: 0 13px; border: 1px solid var(--color-neutral-200); border-radius: 8px; background: white; color: var(--color-neutral-800); font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer; }
    .btn-footer svg { width: 14px; height: 14px; }
    .btn-submit { border-color: var(--color-primary-600); background: var(--color-primary-600); color: white; }
    .btn-submit:hover { background: var(--color-primary-700); }

    @media (max-width: 900px) {
        .session-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .attendance-summary { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 650px) {
        .journal-footer { left: 0; padding: 10px 12px; }
        .field-grid { grid-template-columns: 1fr; }
        .attendance-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .heading-note { display: none; }
        .btn-footer { padding: 0 9px; font-size: 10px; }
    }
@endpush

@section('content')
@php
    // Data contoh sesi pembelajaran.
    $tanggal = now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y');

    $siswa = [
        ['nisn' => '0083102101', 'nama' => 'Aditya Pratama', 'gender' => 'Laki-laki', 'status' => 'Hadir', 'keterangan' => '—'],
        ['nisn' => '0083102102', 'nama' => 'Anisa Rahma Putri', 'gender' => 'Perempuan', 'status' => 'Hadir', 'keterangan' => '—'],
        ['nisn' => '0083102103', 'nama' => 'Bintang Nugroho', 'gender' => 'Laki-laki', 'status' => 'Izin', 'keterangan' => 'Izin keperluan keluarga'],
        ['nisn' => '0083102104', 'nama' => 'Dewi Anggraini', 'gender' => 'Perempuan', 'status' => 'Hadir', 'keterangan' => '—'],
        ['nisn' => '0083102105', 'nama' => 'Fajar Setyawan', 'gender' => 'Laki-laki', 'status' => 'Hadir', 'keterangan' => '—'],
        ['nisn' => '0083102106', 'nama' => 'Intan Permata', 'gender' => 'Perempuan', 'status' => 'Hadir', 'keterangan' => '—'],
        ['nisn' => '0083102107', 'nama' => 'Rizky Maulana', 'gender' => 'Laki-laki', 'status' => 'Hadir', 'keterangan' => '—'],
        ['nisn' => '0083102108', 'nama' => 'Siti Aisyah', 'gender' => 'Perempuan', 'status' => 'Hadir', 'keterangan' => '—'],
        ['nisn' => '0083102109', 'nama' => 'Wahyu Firmansyah', 'gender' => 'Laki-laki', 'status' => 'Hadir', 'keterangan' => '—'],
        ['nisn' => '0083102110', 'nama' => 'Zahra Amelia', 'gender' => 'Perempuan', 'status' => 'Hadir', 'keterangan' => '—'],
    ];

    $jumlah = count($siswa);
    $hadir = collect($siswa)->where('status', 'Hadir')->count();
    $sakit = collect($siswa)->where('status', 'Sakit')->count();
    $izin = collect($siswa)->where('status', 'Izin')->count();
    $alpa = collect($siswa)->where('status', 'Alpa')->count();
@endphp

<div class="journal-page">
    <div class="journal-header">
        <div>
            <h1 class="journal-title">Jurnal Mengajar</h1>
            <p class="journal-subtitle">Lengkapi catatan kegiatan pembelajaran setelah KBM selesai.</p>
        </div>
        <div class="header-tags">
            <span class="semester-tag"><span></span> Semester Ganjil 2026/2027</span>
            <span class="waiting-tag">Menunggu Jurnal</span>
        </div>
    </div>

    <div class="notice">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-9h.01"/>
        </svg>
        Jurnal dapat diisi setelah kegiatan belajar mengajar selesai.
    </div>

    <section class="card journal-card">
        <div class="card-heading">
            <div>
                <h2>Informasi Sesi Pembelajaran</h2>
            </div>
            <span class="heading-note">Terisi otomatis dari jadwal & sesi KBM</span>
        </div>

        <div class="session-grid">
            <div><div class="session-label">Semester / Tahun Ajaran</div><div class="session-value">Ganjil • 2026/2027</div></div>
            <div><div class="session-label">Hari dan Tanggal</div><div class="session-value">{{ $tanggal }}</div></div>
            <div><div class="session-label">Nama Guru</div><div class="session-value">{{ auth()->user()->nama_pengguna ?? 'Budi Santoso, S.Pd.' }}</div></div>
            <div><div class="session-label">Kelas</div><div class="session-value">X A (Ruang 101)</div></div>
            <div><div class="session-label">Jam Pelajaran</div><div class="session-value">Jam 1–2 (07.00–08.30 WIB)</div></div>
            <div><div class="session-label">Mata Pelajaran</div><div class="session-value">Informatika</div></div>
        </div>
    </section>

    <form id="journalForm">
        @csrf

        <section class="card journal-card" style="margin-bottom:16px">
            <div class="card-heading">
                <div>
                    <h2>Capaian Pembelajaran</h2>
                    <p>Pilih Capaian Pembelajaran (CP) dan Tujuan Pembelajaran (TP) dari data master sekolah.</p>
                </div>
            </div>

            <div class="field-stack">
                <div class="field">
                    <label for="cp">Capaian Pembelajaran (CP) <span class="required">*</span></label>
                    <div class="selected-tags">
                        <span class="selected-tag" id="selectedCp">CP-INF-01 — Berpikir Komputasional <button type="button" data-clear="cp">×</button></span>
                    </div>
                    <div class="choice-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                        <input id="cp" name="cp" list="cpOptions" placeholder="Cari dan pilih Capaian Pembelajaran..." required>
                        <datalist id="cpOptions">
                            <option value="CP-INF-01 — Berpikir Komputasional">
                            <option value="CP-INF-02 — Literasi Digital">
                            <option value="CP-INF-03 — Algoritma dan Pemrograman">
                            <option value="CP-INF-04 — Analisis Data">
                        </datalist>
                    </div>
                </div>

                <div class="field">
                    <label for="tp">Tujuan Pembelajaran (TP) <span class="required">*</span></label>
                    <div class="selected-tags">
                        <span class="selected-tag" id="selectedTp">[CP-INF-01] TP 1.1 — Memahami konsep dekomposisi dan pengenalan pola <button type="button" data-clear="tp">×</button></span>
                    </div>
                    <div class="choice-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                        <input id="tp" name="tp" list="tpOptions" placeholder="Cari Tujuan Pembelajaran sesuai CP terpilih..." required>
                        <datalist id="tpOptions">
                            <option value="[CP-INF-01] TP 1.1 — Memahami konsep dekomposisi dan pengenalan pola">
                            <option value="[CP-INF-01] TP 1.2 — Menerapkan abstraksi dalam pemecahan masalah">
                            <option value="[CP-INF-02] TP 2.1 — Memahami keamanan dan etika digital">
                            <option value="[CP-INF-03] TP 3.1 — Menyusun algoritma sederhana">
                        </datalist>
                    </div>
                    <span class="field-help">Opsi TP difilter otomatis berdasarkan CP yang dipilih.</span>
                </div>
            </div>
        </section>

        <section class="card journal-card" style="margin-bottom:16px">
            <div class="card-heading">
                <div>
                    <h2>Pelaksanaan Pembelajaran</h2>
                    <p>Catat materi pokok, kegiatan pembelajaran, model pembelajaran, dan asesmen yang dilaksanakan.</p>
                </div>
            </div>

            <div class="field-stack">
                <div class="field">
                    <label for="materi">Materi Pokok <span class="required">*</span></label>
                    <textarea id="materi" name="materi" placeholder="Tuliskan materi pokok yang diajarkan pada sesi ini..." required></textarea>
                    <span class="field-help">Teks materi pokok ini akan otomatis digunakan pada Jurnal Kelas.</span>
                </div>

                <div class="field">
                    <label for="kegiatan">Kegiatan Pembelajaran <span class="required">*</span></label>
                    <textarea id="kegiatan" name="kegiatan" style="min-height:85px" placeholder="Jelaskan langkah-langkah dan aktivitas pembelajaran yang berlangsung di kelas..." required></textarea>
                </div>

                <div class="field-grid">
                    <div class="field">
                        <label for="model">Model Pembelajaran</label>
                        <div class="selected-tags">
                            <span class="selected-tag" id="selectedModel">Problem Based Learning (PBL) <button type="button" data-clear="model">×</button></span>
                        </div>
                        <div class="choice-input">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                            <input id="model" name="model" list="modelOptions" placeholder="Cari dan pilih Model Pembelajaran...">
                            <datalist id="modelOptions">
                                <option value="Problem Based Learning (PBL)">
                                <option value="Project Based Learning (PjBL)">
                                <option value="Discovery Learning">
                                <option value="Inquiry Learning">
                                <option value="Cooperative Learning">
                            </datalist>
                        </div>
                    </div>

                    <div class="field">
                        <label for="asesmen">Asesmen</label>
                        <select id="asesmen" name="asesmen">
                            <option value="Asesmen Formatif (Kuis / Observasi)">Asesmen Formatif (Kuis / Observasi)</option>
                            <option value="Asesmen Sumatif">Asesmen Sumatif</option>
                            <option value="Asesmen Diagnostik">Asesmen Diagnostik</option>
                            <option value="Penilaian Proyek">Penilaian Proyek</option>
                            <option value="Penilaian Praktik">Penilaian Praktik</option>
                        </select>
                        <span class="field-help">Pilih satu metode asesmen dari data master.</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="card journal-card" style="margin-bottom:16px">
            <div class="card-heading">
                <div>
                    <h2>Penguatan Karakter</h2>
                    <p>Pilih nilai DPL dan Panca Cinta yang diintegrasikan dalam pembelajaran.</p>
                </div>
            </div>

            <div class="field-grid">
                <div class="field">
                    <label for="dpl">DPL (Dimensi Profil Lulusan)</label>
                    <div class="selected-tags">
                        <span class="selected-tag" id="selectedDpl">Penalaran Kritis <button type="button" data-clear="dpl">×</button></span>
                    </div>
                    <div class="choice-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                        <input id="dpl" name="dpl" list="dplOptions" placeholder="Cari dan pilih DPL...">
                        <datalist id="dplOptions">
                            <option value="Keimanan dan Ketakwaan">
                            <option value="Kewargaan">
                            <option value="Penalaran Kritis">
                            <option value="Kreativitas">
                            <option value="Kolaborasi">
                            <option value="Kemandirian">
                            <option value="Kesehatan">
                            <option value="Komunikasi">
                        </datalist>
                    </div>
                </div>

                <div class="field">
                    <label for="panca">Panca Cinta</label>
                    <div class="selected-tags">
                        <span class="selected-tag" id="selectedPanca">Cinta Ilmu <button type="button" data-clear="panca">×</button></span>
                    </div>
                    <div class="choice-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                        <input id="panca" name="panca" list="pancaOptions" placeholder="Cari dan pilih Panca Cinta...">
                        <datalist id="pancaOptions">
                            <option value="Cinta Allah dan Rasul">
                            <option value="Cinta Ilmu">
                            <option value="Cinta Lingkungan">
                            <option value="Cinta Diri dan Sesama">
                            <option value="Cinta Tanah Air">
                        </datalist>
                    </div>
                </div>
            </div>
        </section>
    </form>

    <section class="card journal-card" style="margin-bottom:16px">
        <div class="card-heading">
            <div>
                <h2>Presensi Siswa</h2>
                <p>Data kehadiran diambil otomatis dari presensi sesi KBM yang telah disimpan (baca-saja).</p>
            </div>
            <a href="{{ route('guru.presensi-siswa') }}" class="btn-view">↗ Lihat Presensi Siswa</a>
        </div>

        <div class="attendance-summary">
            <div class="attendance-stat"><span>Total Siswa</span><strong>{{ $jumlah }}</strong></div>
            <div class="attendance-stat"><span>Hadir</span><strong class="green">{{ $hadir }}</strong></div>
            <div class="attendance-stat"><span>Sakit</span><strong class="yellow">{{ $sakit }}</strong></div>
            <div class="attendance-stat"><span>Izin</span><strong class="blue">{{ $izin }}</strong></div>
            <div class="attendance-stat"><span>Alpa</span><strong class="red">{{ $alpa }}</strong></div>
        </div>

        <div class="mini-table-wrap">
            <table class="mini-table">
                <thead>
                    <tr>
                        <th>No.</th><th>NISN</th><th>Nama Siswa</th><th>Jenis Kelamin</th><th>Status Kehadiran</th><th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswa as $index => $item)
                        @php
                            $statusClass = match($item['status']) {
                                'Izin' => 'izin',
                                'Sakit' => 'sakit',
                                'Alpa' => 'alpa',
                                default => ''
                            };
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['nisn'] }}</td>
                            <td>{{ $item['nama'] }}</td>
                            <td>{{ $item['gender'] }}</td>
                            <td><span class="mini-status {{ $statusClass }}">{{ $item['status'] }}</span></td>
                            <td>{{ $item['keterangan'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="card journal-card">
        <div class="card-heading">
            <div>
                <h2>Refleksi Guru</h2>
                <p>Catatan opsional mengenai partisipasi siswa, kendala, atau rencana perbaikan pertemuan berikutnya.</p>
            </div>
        </div>

        <div class="field">
            <label for="refleksi">Refleksi Pembelajaran <span style="font-weight:400;color:var(--color-neutral-500)">(Opsional)</span></label>
            <textarea id="refleksi" name="refleksi" form="journalForm" style="min-height:75px" placeholder="Tuliskan refleksi pembelajaran Anda..."></textarea>
        </div>
    </section>
</div>

<div class="journal-footer">
    <a href="{{ route('guru.jadwal-mengajar') }}" class="btn-footer">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="m15 18-6-6 6-6"/><path d="M9 12h12"/>
        </svg>
        Kembali ke Jadwal
    </a>

    <div class="footer-actions">
        <button type="button" class="btn-footer" id="saveDraft">Simpan Draft</button>
        <button type="button" class="btn-footer btn-submit" id="submitJournal">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>
            </svg>
            Kirim Jurnal
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('journalForm');
    const refleksi = document.getElementById('refleksi');
    const saveButton = document.getElementById('saveDraft');
    const submitButton = document.getElementById('submitJournal');

    if (!form) return;

    // Hapus nilai pilihan contoh dari input dan tag yang terkait.
    document.querySelectorAll('[data-clear]').forEach(button => {
        button.addEventListener('click', function () {
            const field = document.getElementById(this.dataset.clear);
            const tag = this.closest('.selected-tag');
            if (field) field.value = '';
            if (tag) tag.remove();
        });
    });

    // Filter pilihan TP agar hanya menampilkan tujuan sesuai CP terpilih.
    const cpInput = document.getElementById('cp');
    const tpInput = document.getElementById('tp');
    const tpList = document.getElementById('tpOptions');
    if (cpInput && tpInput && tpList) {
        const allTpOptions = Array.from(tpList.options).map(option => ({
            value: option.value,
            text: option.textContent
        }));

        function filterTpOptions() {
            const selectedCp = (cpInput.value.match(/CP-[A-Z]+-\d+/) || [])[0] || '';
            const matching = allTpOptions.filter(option => !selectedCp || option.value.includes('[' + selectedCp + ']'));
            tpList.replaceChildren();
            matching.forEach(option => {
                const element = document.createElement('option');
                element.value = option.value;
                tpList.appendChild(element);
            });
            if (tpInput.value && !matching.some(option => option.value === tpInput.value)) {
                tpInput.value = '';
            }
        }
        cpInput.addEventListener('input', filterTpOptions);
        filterTpOptions();
    }

    function getFormData() {
        const data = {};
        form.querySelectorAll('input, textarea, select').forEach(field => {
            if (field.name) data[field.name] = field.value;
        });
        data.refleksi = refleksi ? refleksi.value : '';
        return data;
    }

    if (saveButton) {
        saveButton.addEventListener('click', function () {
            try {
                localStorage.setItem('m3k-one-jurnal-draft', JSON.stringify(getFormData()));
                alert('Draft jurnal berhasil disimpan di browser ini.');
            } catch (error) {
                alert('Browser tidak dapat menyimpan draft. Periksa pengaturan penyimpanan browser.');
            }
        });
    }

    // Pulihkan draft jika tersedia.
    try {
        const saved = localStorage.getItem('m3k-one-jurnal-draft');
        if (saved) {
            const draft = JSON.parse(saved);
            if (draft && typeof draft === 'object') {
                Object.keys(draft).forEach(key => {
                    const field = key === 'refleksi'
                        ? refleksi
                        : (document.getElementById(key) || form.querySelector('[name="' + key.replace(/"/g, '\\"') + '"]'));
                    if (field && typeof draft[key] === 'string') field.value = draft[key];
                });
                if (cpInput) cpInput.dispatchEvent(new Event('input'));
            }
        }
    } catch (error) {
        console.warn('Draft tidak dapat dibaca atau formatnya tidak valid.');
    }

    if (submitButton) {
        submitButton.addEventListener('click', function () {
            if (!form.reportValidity()) return;
            if (!confirm('Apakah Anda yakin ingin mengirim jurnal mengajar ini?')) return;
            alert('Form jurnal sudah lengkap. Pengiriman permanen perlu dihubungkan ke controller dan database Laravel.');
        });
    }
});
</script>
@endpush