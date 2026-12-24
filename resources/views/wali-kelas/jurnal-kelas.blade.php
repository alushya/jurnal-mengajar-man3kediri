@extends('layouts.wali-kelas', ['activeMenu' => 'jurnal-kelas'])

@section('title', 'Jurnal Kelas')
@section('breadcrumb', 'Jurnal Kelas')

@push('styles')
<style>
    .jk-page { --jk-text:var(--color-neutral-950); --jk-muted:var(--color-neutral-600); --jk-border:var(--color-neutral-200); color:var(--jk-text); }
    .jk-page * { box-sizing:border-box; }
    .jk-heading { display:flex; justify-content:space-between; align-items:flex-start; gap:18px; margin-bottom:20px; }
    .jk-heading h1 { margin:0 0 5px; font-size:28px; line-height:1.2; font-weight:750; letter-spacing:-.7px; }
    .jk-heading p { margin:0; color:var(--jk-muted); font-size:14px; line-height:1.5; }
    .jk-semester { display:inline-flex; align-items:center; gap:8px; padding:9px 13px; border:1px solid var(--jk-border); border-radius:10px; background:var(--color-primary-50); color:var(--color-primary-700); font-size:13px; white-space:nowrap; }
    .jk-dot { width:8px; height:8px; border-radius:50%; background:var(--color-success); }
    .jk-identity { display:flex; align-items:center; gap:0; flex-wrap:wrap; min-height:52px; padding:10px 20px; margin-bottom:20px; background:#fff; border:1px solid var(--jk-border); border-radius:12px; box-shadow:0 1px 2px rgba(20,40,28,.04); }
    .jk-identity-item { display:flex; align-items:center; gap:10px; padding:0 20px; border-right:1px solid var(--jk-border); font-size:12px; }
    .jk-identity-item:first-child { padding-left:0; }
    .jk-identity-item:last-of-type { border-right:0; }
    .jk-identity-item span { color:var(--jk-muted); }
    .jk-identity-item strong { font-size:13px; font-weight:700; color:var(--jk-text); }
    .jk-readonly { margin-left:auto; display:inline-flex; align-items:center; gap:7px; padding:6px 11px; border-radius:20px; background:var(--color-success-bg); color:var(--color-success); font-size:11px; font-weight:650; white-space:nowrap; }
    .jk-readonly svg { width:15px; height:15px; }
    .jk-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; margin-bottom:20px; }
    .jk-stat { min-height:92px; padding:15px 16px; background:#fff; border:1px solid var(--jk-border); border-radius:13px; box-shadow:0 1px 2px rgba(20,40,28,.04); }
    .jk-stat-top { display:flex; justify-content:space-between; align-items:center; gap:8px; color:var(--jk-muted); font-size:13px; }
    .jk-stat-icon { width:36px; height:36px; display:grid; place-items:center; border-radius:10px; background:var(--color-primary-50); color:var(--color-primary-700); flex:0 0 auto; }
    .jk-stat-icon svg { width:19px; height:19px; }
    .jk-stat-icon.green { background:var(--color-success-bg); color:var(--color-success); }
    .jk-stat-icon.amber { background:var(--color-warning-bg); color:var(--color-warning); }
    .jk-stat-icon.blue { background:var(--color-info-bg); color:var(--color-info); }
    .jk-stat strong { display:block; margin-top:3px; font-size:29px; line-height:1.1; font-weight:750; }
    .jk-panel { background:#fff; border:1px solid var(--jk-border); border-radius:14px; overflow:hidden; box-shadow:0 1px 2px rgba(20,40,28,.04); }
    .jk-panel-head { display:flex; justify-content:space-between; align-items:center; gap:14px; padding:17px 20px 15px; border-bottom:1px solid var(--jk-border); }
    .jk-panel-head h2 { margin:0 0 3px; font-size:19px; font-weight:700; }
    .jk-panel-head p { margin:0; color:var(--jk-muted); font-size:12px; }
    .jk-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:36px; padding:7px 12px; border:1px solid var(--jk-border); border-radius:9px; background:#fff; color:var(--color-neutral-800); font-size:12px; font-weight:600; cursor:pointer; white-space:nowrap; }
    .jk-btn:hover { background:var(--color-neutral-100); }
    .jk-btn svg { width:15px; height:15px; }
    .jk-filters { padding:11px 20px 12px; border-bottom:1px solid var(--jk-border); }
    .jk-filter-top { display:grid; grid-template-columns:minmax(220px,1fr) auto auto; align-items:center; gap:10px; margin-bottom:11px; }
    .jk-search { position:relative; }
    .jk-search svg { position:absolute; top:50%; left:12px; transform:translateY(-50%); width:16px; height:16px; color:var(--jk-muted); }
    .jk-control { width:100%; min-width:0; height:35px; padding:7px 10px; border:1px solid #DDE4DE; border-radius:8px; background:#fff; color:var(--color-neutral-800); font:inherit; font-size:12px; outline:none; }
    .jk-search .jk-control { padding-left:36px; }
    .jk-control:focus { border-color:var(--color-primary-500); box-shadow:0 0 0 3px rgba(45,154,104,.10); }
    .jk-count { color:var(--jk-muted); font-size:12px; white-space:nowrap; }
    .jk-filter-grid { display:grid; grid-template-columns:1fr 1fr 1.1fr 1.1fr 1.1fr; gap:10px; }
    .jk-table-wrap { overflow-x:auto; }
    .jk-table { width:100%; min-width:1000px; border-collapse:collapse; font-size:12px; }
    .jk-table th { padding:13px 12px; background:#F7F9F8; color:var(--jk-muted); text-align:left; font-weight:650; border-bottom:1px solid var(--jk-border); white-space:nowrap; }
    .jk-table td { padding:13px 12px; border-bottom:1px solid #E9EEEA; vertical-align:middle; line-height:1.4; }
    .jk-table tbody tr:hover { background:#FBFCFB; }
    .jk-table tbody tr:last-child td { border-bottom:0; }
    .jk-num { width:45px; color:var(--jk-muted); }
    .jk-teacher { color:var(--color-neutral-950); font-weight:650; }
    .jk-material { max-width:180px; }
    .jk-status { display:inline-flex; align-items:center; padding:5px 9px; border-radius:20px; background:var(--color-neutral-100); color:var(--color-neutral-800); font-size:11px; font-weight:600; white-space:nowrap; }
    .jk-status--green { background:var(--color-success-bg); color:var(--color-success); }
    .jk-status--amber { background:var(--color-warning-bg); color:#94640D; }
    .jk-action { min-height:30px; padding:5px 9px; }
    .jk-empty { display:none; padding:30px 15px; text-align:center; color:var(--jk-muted); font-size:13px; }
    .jk-foot { padding:11px 20px; border-top:1px solid var(--jk-border); color:var(--jk-muted); font-size:11px; }
    .jk-modal-backdrop { position:fixed; inset:0; z-index:1000; display:none; align-items:center; justify-content:center; padding:20px; background:rgba(4,24,16,.48); }
    .jk-modal-backdrop.is-open { display:flex; }
    .jk-modal { width:min(600px,100%); max-height:90vh; overflow:auto; background:#fff; border-radius:15px; box-shadow:0 20px 60px rgba(0,0,0,.2); }
    .jk-modal-head { display:flex; justify-content:space-between; align-items:center; padding:17px 20px; border-bottom:1px solid var(--jk-border); }
    .jk-modal-head h3 { margin:0; font-size:18px; }
    .jk-close { border:0; background:transparent; color:var(--jk-muted); font-size:24px; cursor:pointer; }
    .jk-modal-body { display:grid; grid-template-columns:1fr 1fr; gap:16px; padding:20px; }
    .jk-detail small { display:block; margin-bottom:5px; color:var(--jk-muted); font-size:11px; }
    .jk-detail strong { font-size:13px; line-height:1.5; font-weight:650; }
    .jk-detail.full { grid-column:1/-1; }
    @media(max-width:1000px) { .jk-stats { grid-template-columns:repeat(2,minmax(0,1fr)); } .jk-filter-grid { grid-template-columns:repeat(3,minmax(0,1fr)); } }
    @media(max-width:680px) { .jk-heading { flex-direction:column; } .jk-heading h1 { font-size:23px; } .jk-identity { gap:10px; } .jk-identity-item { padding:0 10px 0 0; border:0; } .jk-readonly { margin-left:0; } .jk-stats { gap:9px; } .jk-stat { padding:12px; } .jk-filter-top { grid-template-columns:1fr auto; } .jk-search { grid-column:1/-1; } .jk-filter-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } .jk-panel-head { align-items:flex-start; } .jk-modal-body { grid-template-columns:1fr; } .jk-detail.full { grid-column:auto; } }
</style>
@endpush

@section('content')
@php
    // Data contoh untuk rancangan awal. Sumber data nantinya dihubungkan ke Jurnal Mengajar.
    $kelasPerwalian = 'X-A';
    $namaWali = auth()->user()?->nama_pengguna ?? 'Budi Santoso, S.Pd.';
    $jurnalKelas = [
        ['tanggal'=>'2026-12-23','hari'=>'Rabu, 23 Des 2026','jam'=>'7','mapel'=>'Sejarah Indonesia','guru'=>'Laila Rahmawati, S.Pd.','materi'=>'Peristiwa Sekitar Proklamasi Kemerdekaan 1945','waktuIsi'=>'23 Des 2026, 12:35','status'=>'Jurnal Tercatat','metode'=>'Diskusi dan tanya jawab','catatan'=>'Siswa mempelajari peristiwa sekitar proklamasi kemerdekaan.'],
        ['tanggal'=>'2026-12-23','hari'=>'Rabu, 23 Des 2026','jam'=>'3–4','mapel'=>'Matematika','guru'=>'Ahmad Fauzi, S.Pd.','materi'=>'—','waktuIsi'=>'—','status'=>'Menunggu Jurnal','metode'=>'—','catatan'=>'KBM selesai, jurnal mengajar belum dikirim.'],
        ['tanggal'=>'2026-12-23','hari'=>'Rabu, 23 Des 2026','jam'=>'8','mapel'=>'Informatika','guru'=>'Budi Santoso, S.Pd.','materi'=>'—','waktuIsi'=>'—','status'=>'Belum Tersedia','metode'=>'—','catatan'=>'Jadwal KBM belum memiliki jurnal.'],
        ['tanggal'=>'2026-12-23','hari'=>'Rabu, 23 Des 2026','jam'=>'9–10','mapel'=>'Bahasa Inggris','guru'=>'Dewi Lestari, S.Pd.','materi'=>'—','waktuIsi'=>'—','status'=>'Belum Tersedia','metode'=>'—','catatan'=>'Jadwal belum dimulai.'],
        ['tanggal'=>'2026-12-22','hari'=>'Selasa, 22 Des 2026','jam'=>'1–2','mapel'=>'Kimia','guru'=>'Drs. M. Ridwan','materi'=>'Hukum Dasar Kimia & Stoikiometri','waktuIsi'=>'22 Des 2026, 08:40','status'=>'Jurnal Tercatat','metode'=>'Ceramah interaktif dan latihan soal','catatan'=>'Pembahasan hukum dasar kimia dan stoikiometri.'],
        ['tanggal'=>'2026-12-22','hari'=>'Selasa, 22 Des 2026','jam'=>'3–4','mapel'=>'Informatika','guru'=>'Budi Santoso, S.Pd.','materi'=>'Algoritma Pemrograman & Struktur Percabangan','waktuIsi'=>'22 Des 2026, 10:12','status'=>'Jurnal Tercatat','metode'=>'Praktik dan demonstrasi','catatan'=>'Siswa berlatih menyusun algoritma dan struktur percabangan.'],
        ['tanggal'=>'2026-12-21','hari'=>'Senin, 21 Des 2026','jam'=>'5–6','mapel'=>'Bahasa Inggris','guru'=>'Dewi Lestari, S.Pd.','materi'=>'Analytical Exposition Text: Structure & Language Features','waktuIsi'=>'21 Des 2026, 11:52','status'=>'Jurnal Tercatat','metode'=>'Membaca dan diskusi kelompok','catatan'=>'Mengidentifikasi struktur dan unsur kebahasaan analytical exposition.'],
    ];
    $total = count($jurnalKelas);
    $tercatat = collect($jurnalKelas)->where('status','Jurnal Tercatat')->count();
    $menunggu = collect($jurnalKelas)->where('status','Menunggu Jurnal')->count();
    $kbmSelesai = 5;
@endphp

<div class="jk-page">
    <div class="jk-heading">
        <div>
            <h1>Jurnal Kelas</h1>
            <p>Lihat rekap jurnal pembelajaran dari seluruh guru pada kelas yang menjadi tanggung jawab Anda.</p>
        </div>
        <span class="jk-semester"><span class="jk-dot"></span> Semester Ganjil 2026/2027</span>
    </div>

    <div class="jk-identity">
        <div class="jk-identity-item"><span>Kelas:</span><strong>{{ $kelasPerwalian }}</strong></div>
        <div class="jk-identity-item"><span>Tingkat:</span><strong>X</strong></div>
        <div class="jk-identity-item"><span>Wali Kelas:</span><strong>{{ $namaWali }}</strong></div>
        <span class="jk-readonly">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg>
            Akses Hanya-Baca • Kelas {{ $kelasPerwalian }}
        </span>
    </div>

    <div class="jk-stats">
        <div class="jk-stat"><div class="jk-stat-top">Total Jadwal <span class="jk-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span></div><strong>{{ $total }}</strong></div>
        <div class="jk-stat"><div class="jk-stat-top">Jurnal Tercatat <span class="jk-stat-icon green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h12a3 3 0 0 1 3 3v13H7a3 3 0 0 1-3-3V4Z"/><path d="M7 20V7a3 3 0 0 1 3-3M10 11l2 2 4-4"/></svg></span></div><strong>{{ $tercatat }}</strong></div>
        <div class="jk-stat"><div class="jk-stat-top">Menunggu Jurnal <span class="jk-stat-icon amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span></div><strong>{{ $menunggu }}</strong></div>
        <div class="jk-stat"><div class="jk-stat-top">KBM Selesai <span class="jk-stat-icon blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg></span></div><strong>{{ $kbmSelesai }}</strong></div>
    </div>

    <section class="jk-panel">
        <div class="jk-panel-head">
            <div><h2>Rekap Jurnal Kelas {{ $kelasPerwalian }}</h2><p>Data diambil otomatis dari Jurnal Mengajar yang diisi oleh guru pengajar.</p></div>
            <button type="button" class="jk-btn" id="jkExport">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v12m-4-4 4 4 4-4"/><path d="M4 17v3h16v-3"/></svg>
                Unduh Excel
            </button>
        </div>
        <div class="jk-filters">
            <div class="jk-filter-top">
                <div class="jk-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                    <input class="jk-control" id="jkSearch" type="search" placeholder="Cari nama guru atau materi pokok...">
                </div>
                <span class="jk-count" id="jkCount">Menampilkan {{ $total }} dari {{ $total }} data</span>
                <button type="button" class="jk-btn" id="jkReset">↻ Reset Filter</button>
            </div>
            <div class="jk-filter-grid">
                <label><input class="jk-control" type="date" id="jkFrom" aria-label="Dari tanggal"></label>
                <label><input class="jk-control" type="date" id="jkTo" aria-label="Sampai tanggal"></label>
                <label><select class="jk-control" id="jkSubject"><option value="">Semua Mata Pelajaran</option>@foreach(collect($jurnalKelas)->pluck('mapel')->unique() as $mapel)<option value="{{ $mapel }}">{{ $mapel }}</option>@endforeach</select></label>
                <label><select class="jk-control" id="jkTeacher"><option value="">Semua Guru</option>@foreach(collect($jurnalKelas)->pluck('guru')->unique() as $guru)<option value="{{ $guru }}">{{ $guru }}</option>@endforeach</select></label>
                <label><select class="jk-control" id="jkStatus"><option value="">Semua Status</option>@foreach(collect($jurnalKelas)->pluck('status')->unique() as $status)<option value="{{ $status }}">{{ $status }}</option>@endforeach</select></label>
            </div>
        </div>

        <div class="jk-table-wrap">
            <table class="jk-table">
                <thead><tr><th>No.</th><th>Tanggal KBM</th><th>Jam Ke</th><th>Mata Pelajaran</th><th>Guru Pengajar</th><th>Materi Pokok</th><th>Waktu Pengisian</th><th>Status Jurnal</th><th>Aksi</th></tr></thead>
                <tbody id="jkRows">
                @foreach($jurnalKelas as $i => $item)
                    <tr data-date="{{ $item['tanggal'] }}" data-subject="{{ strtolower($item['mapel']) }}" data-teacher="{{ strtolower($item['guru']) }}" data-status="{{ $item['status'] }}" data-search="{{ strtolower($item['guru'].' '.$item['materi'].' '.$item['mapel'].' '.$item['hari']) }}">
                        <td class="jk-num">{{ $i+1 }}</td>
                        <td>{{ $item['hari'] }}</td>
                        <td>{{ $item['jam'] }}</td>
                        <td>{{ $item['mapel'] }}</td>
                        <td class="jk-teacher">{{ $item['guru'] }}</td>
                        <td class="jk-material">{{ $item['materi'] }}</td>
                        <td style="color:var(--color-neutral-600);white-space:nowrap;">{{ $item['waktuIsi'] }}</td>
                        <td><span class="jk-status {{ $item['status']==='Jurnal Tercatat'?'jk-status--green':($item['status']==='Menunggu Jurnal'?'jk-status--amber':'') }}">{{ $item['status'] }}</span></td>
                        <td>
                            @if($item['status']==='Jurnal Tercatat')
                                <button type="button" class="jk-btn jk-action" data-index="{{ $i }}">▣ Lihat Jurnal</button>
                            @else
                                <span style="color:var(--jk-muted);">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="jk-empty" id="jkEmpty">Tidak ada jurnal yang sesuai dengan filter.</div>
        </div>
        <div class="jk-foot">Rekap jurnal kelas {{ $kelasPerwalian }} bersifat hanya-baca. Perubahan jurnal dilakukan oleh guru pengajar melalui menu Jurnal Mengajar.</div>
    </section>
</div>

<div class="jk-modal-backdrop" id="jkModal" role="dialog" aria-modal="true" aria-labelledby="jkModalTitle">
    <div class="jk-modal">
        <div class="jk-modal-head"><h3 id="jkModalTitle">Detail Jurnal Mengajar</h3><button type="button" class="jk-close" id="jkClose" aria-label="Tutup">&times;</button></div>
        <div class="jk-modal-body" id="jkModalBody"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const rows = [...document.querySelectorAll('#jkRows tr')];
    const controls = ['jkSearch','jkFrom','jkTo','jkSubject','jkTeacher','jkStatus'].map(id => document.getElementById(id));
    const count = document.getElementById('jkCount');
    const empty = document.getElementById('jkEmpty');
    const data = @json($jurnalKelas);

    function filterRows() {
        const [search, from, to, subject, teacher, status] = controls.map(el => el.value.trim().toLowerCase());
        let visible = 0;
        rows.forEach(row => {
            const date = row.dataset.date;
            const ok = (!search || row.dataset.search.includes(search))
                && (!from || date >= from) && (!to || date <= to)
                && (!subject || row.dataset.subject === subject)
                && (!teacher || row.dataset.teacher === teacher)
                && (!status || row.dataset.status.toLowerCase() === status);
            row.hidden = !ok;
            if (ok) { visible++; row.cells[0].textContent = visible; }
        });
        count.textContent = `Menampilkan ${visible} dari ${rows.length} data`;
        empty.style.display = visible ? 'none' : 'block';
    }
    controls.forEach(el => el.addEventListener('input', filterRows));
    document.getElementById('jkReset').addEventListener('click', () => {
        controls.forEach(el => el.value = '');
        filterRows();
    });

    const modal = document.getElementById('jkModal');
    const modalBody = document.getElementById('jkModalBody');
    const esc = value => String(value).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
    document.querySelectorAll('.jk-action').forEach(button => button.addEventListener('click', () => {
        const item = data[Number(button.dataset.index)];
        const fields = [
            ['Mata Pelajaran',item.mapel],['Guru Pengajar',item.guru],
            ['Tanggal KBM',item.hari],['Jam Pelajaran',item.jam],
            ['Materi Pokok',item.materi,true],['Waktu Pengisian',item.waktuIsi],
            ['Metode Pembelajaran',item.metode,true],['Catatan Pembelajaran',item.catatan,true],
            ['Status Jurnal',item.status]
        ];
        modalBody.innerHTML = fields.map(([label,value,full]) => `<div class="jk-detail ${full?'full':''}"><small>${esc(label)}</small><strong>${esc(value)}</strong></div>`).join('');
        modal.classList.add('is-open');
    }));
    const close = () => modal.classList.remove('is-open');
    document.getElementById('jkClose').addEventListener('click', close);
    modal.addEventListener('click', e => { if (e.target === modal) close(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });

    document.getElementById('jkExport').addEventListener('click', () => {
        const visibleRows = rows.filter(row => !row.hidden);
        const headers = ['No','Tanggal KBM','Jam Ke','Mata Pelajaran','Guru Pengajar','Materi Pokok','Waktu Pengisian','Status Jurnal'];
        const csvRows = [headers, ...visibleRows.map(row => [...row.cells].slice(0,8).map(cell => cell.innerText.trim()))];
        const csv = '\uFEFF' + csvRows.map(row => row.map(value => `"${String(value).replace(/"/g,'""')}"`).join(';')).join('\r\n');
        const blob = new Blob([csv], {type:'text/csv;charset=utf-8;'});
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url; link.download = 'jurnal-kelas.csv'; link.click();
        URL.revokeObjectURL(url);
    });
    filterRows();
})();
</script>
@endpush