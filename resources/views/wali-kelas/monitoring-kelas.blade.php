@extends('layouts.wali-kelas', ['activeMenu' => 'monitoring-kelas'])

@section('title', 'Monitoring Kelas')
@section('breadcrumb', 'Monitoring Kelas')

@push('styles')
<style>
    .mk-page { --mk-text:var(--color-neutral-950); --mk-muted:var(--color-neutral-600); --mk-border:var(--color-neutral-200); color:var(--mk-text); }
    .mk-page * { box-sizing:border-box; }
    .mk-heading { display:flex; justify-content:space-between; align-items:flex-start; gap:20px; margin-bottom:22px; }
    .mk-heading h1 { margin:0 0 5px; font-size:28px; line-height:1.2; font-weight:750; letter-spacing:-.7px; }
    .mk-heading p { margin:0; color:var(--mk-muted); font-size:14px; max-width:540px; line-height:1.5; }
    .mk-heading-meta { display:flex; gap:12px; flex-wrap:wrap; }
    .mk-meta { display:inline-flex; align-items:center; gap:8px; padding:9px 13px; border:1px solid var(--mk-border); border-radius:10px; background:#fff; color:var(--color-neutral-800); font-size:13px; white-space:nowrap; }
    .mk-meta svg { width:16px; height:16px; color:var(--color-primary-700); }
    .mk-meta--semester { background:var(--color-primary-50); color:var(--color-primary-700); }
    .mk-dot { width:8px; height:8px; border-radius:50%; background:var(--color-success); }
    .mk-stats { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:12px; margin-bottom:20px; }
    .mk-stat { min-height:110px; background:#fff; border:1px solid var(--mk-border); border-radius:13px; padding:16px; box-shadow:0 1px 2px rgba(20,40,28,.04); }
    .mk-stat-top { display:flex; align-items:center; justify-content:space-between; gap:8px; color:var(--mk-muted); font-size:13px; }
    .mk-stat-icon { width:34px; height:34px; display:grid; place-items:center; border-radius:10px; background:var(--color-primary-50); color:var(--color-primary-700); flex:0 0 auto; }
    .mk-stat-icon svg { width:18px; height:18px; }
    .mk-stat-icon.blue { background:var(--color-info-bg); color:var(--color-info); }
    .mk-stat-icon.green { background:var(--color-success-bg); color:var(--color-success); }
    .mk-stat-icon.red { background:var(--color-error-bg); color:var(--color-error); }
    .mk-stat-icon.amber { background:var(--color-warning-bg); color:var(--color-warning); }
    .mk-stat strong { display:block; margin-top:5px; font-size:29px; line-height:1; font-weight:750; }
    .mk-panel { background:#fff; border:1px solid var(--mk-border); border-radius:14px; overflow:hidden; box-shadow:0 1px 2px rgba(20,40,28,.04); }
    .mk-panel-head { padding:18px 20px 15px; display:flex; justify-content:space-between; align-items:center; gap:16px; border-bottom:1px solid var(--mk-border); }
    .mk-panel-head h2 { margin:0 0 3px; font-size:19px; font-weight:700; }
    .mk-panel-head p { margin:0; color:var(--mk-muted); font-size:12px; }
    .mk-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:38px; padding:8px 13px; border:1px solid var(--mk-border); border-radius:9px; background:#fff; color:var(--color-neutral-800); font-size:12px; font-weight:600; cursor:pointer; text-decoration:none; }
    .mk-btn:hover { background:var(--color-neutral-100); }
    .mk-btn svg { width:15px; height:15px; }
    .mk-filters { padding:12px 20px; border-bottom:1px solid var(--mk-border); }
    .mk-filter-top { display:grid; grid-template-columns:minmax(220px,1fr) auto auto; gap:10px; align-items:center; margin-bottom:11px; }
    .mk-search { position:relative; }
    .mk-search svg { position:absolute; left:12px; top:50%; transform:translateY(-50%); width:16px; height:16px; color:var(--mk-muted); }
    .mk-control { width:100%; min-width:0; height:35px; border:1px solid #DDE4DE; border-radius:8px; padding:7px 10px; background:#fff; color:var(--color-neutral-800); font:inherit; font-size:12px; outline:none; }
    .mk-search .mk-control { padding-left:36px; }
    .mk-control:focus { border-color:var(--color-primary-500); box-shadow:0 0 0 3px rgba(45,154,104,.10); }
    .mk-filter-grid { display:grid; grid-template-columns:1fr 1fr 1fr 1fr 1.1fr 1.1fr; gap:8px; }
    .mk-filter-grid label { display:block; min-width:0; }
    .mk-filter-grid label span { display:none; }
    .mk-table-wrap { overflow-x:auto; }
    .mk-table { width:100%; border-collapse:collapse; min-width:900px; font-size:12px; }
    .mk-table th { background:#F7F9F8; color:var(--mk-muted); text-align:left; font-weight:650; padding:13px 12px; border-bottom:1px solid var(--mk-border); white-space:nowrap; }
    .mk-table td { padding:13px 12px; border-bottom:1px solid #E9EEEA; vertical-align:middle; line-height:1.4; }
    .mk-table tbody tr:hover { background:#FBFCFB; }
    .mk-table tbody tr:last-child td { border-bottom:0; }
    .mk-table .num { width:42px; color:var(--mk-muted); }
    .mk-table .teacher { font-weight:650; color:var(--color-neutral-950); }
    .mk-status { display:inline-flex; align-items:center; white-space:nowrap; border-radius:20px; padding:5px 9px; font-size:11px; font-weight:600; background:var(--color-neutral-100); color:var(--color-neutral-800); }
    .mk-status--blue { background:var(--color-info-bg); color:var(--color-info); }
    .mk-status--green { background:var(--color-success-bg); color:var(--color-success); }
    .mk-status--red { background:var(--color-error-bg); color:#B83D3D; }
    .mk-status--amber { background:var(--color-warning-bg); color:#94640D; }
    .mk-detail { padding:7px 10px; min-height:30px; white-space:nowrap; }
    .mk-empty { display:none; padding:30px 15px; text-align:center; color:var(--mk-muted); font-size:13px; }
    .mk-table-foot { padding:11px 20px; border-top:1px solid var(--mk-border); color:var(--mk-muted); font-size:11px; }
    .mk-modal-backdrop { position:fixed; inset:0; z-index:1000; display:none; align-items:center; justify-content:center; padding:20px; background:rgba(4,24,16,.48); }
    .mk-modal-backdrop.is-open { display:flex; }
    .mk-modal { width:min(540px,100%); background:#fff; border-radius:15px; box-shadow:0 20px 60px rgba(0,0,0,.2); overflow:hidden; }
    .mk-modal-head { padding:18px 20px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid var(--mk-border); }
    .mk-modal-head h3 { margin:0; font-size:18px; }
    .mk-modal-close { border:0; background:transparent; cursor:pointer; font-size:24px; color:var(--mk-muted); }
    .mk-modal-body { padding:20px; display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .mk-detail-item small { display:block; margin-bottom:5px; color:var(--mk-muted); font-size:11px; }
    .mk-detail-item strong { font-size:13px; font-weight:650; line-height:1.45; }
    .mk-detail-item.full { grid-column:1/-1; }
    @media(max-width:1050px) { .mk-stats { grid-template-columns:repeat(3,minmax(0,1fr)); } .mk-filter-grid { grid-template-columns:repeat(3,minmax(0,1fr)); } }
    @media(max-width:700px) { .mk-heading { flex-direction:column; } .mk-heading h1 { font-size:23px; } .mk-heading-meta { width:100%; } .mk-stats { grid-template-columns:repeat(2,minmax(0,1fr)); } .mk-filter-top { grid-template-columns:1fr auto; } .mk-search { grid-column:1/-1; } .mk-filter-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } .mk-panel-head { align-items:flex-start; } .mk-panel-head h2 { font-size:17px; } .mk-modal-body { grid-template-columns:1fr; } .mk-detail-item.full { grid-column:auto; } }
</style>
@endpush

@section('content')
@php
    // Data contoh untuk tampilan awal. Nantinya dapat diganti dengan data dari database.
    $kelasPerwalian = 'X A';
    $tanggalMonitoring = \Carbon\Carbon::create(2026, 12, 23)->locale('id');
    $monitoring = [
        ['tanggal'=>'2026-12-23','hari'=>'Rabu, 23 Des 2026','waktu'=>'07:00–08:30','jam'=>'Jam ke-1–2','mapel'=>'Bahasa Indonesia','guru'=>'Siti Aminah, M.Pd.','kbm'=>'Izin Disetujui','jurnal'=>'Belum Tersedia','ruang'=>'Ruang 04','catatan'=>'Guru izin kedinasan. Tugas mandiri tersedia untuk siswa.'],
        ['tanggal'=>'2026-12-23','hari'=>'Rabu, 23 Des 2026','waktu'=>'08:30–10:00','jam'=>'Jam ke-3–4','mapel'=>'Matematika','guru'=>'Ahmad Fauzi, S.Pd.','kbm'=>'Selesai','jurnal'=>'Menunggu Jurnal','ruang'=>'Ruang 12','catatan'=>'KBM telah selesai, jurnal mengajar belum dikirim.'],
        ['tanggal'=>'2026-12-23','hari'=>'Rabu, 23 Des 2026','waktu'=>'10:15–11:45','jam'=>'Jam ke-5–6','mapel'=>'Fisika','guru'=>'Drs. Hendra Wijaya','kbm'=>'Kosong','jurnal'=>'Belum Tersedia','ruang'=>'Ruang 08','catatan'=>'Guru belum memindai QR Code kelas.'],
        ['tanggal'=>'2026-12-23','hari'=>'Rabu, 23 Des 2026','waktu'=>'11:45–12:30','jam'=>'Jam ke-7','mapel'=>'Sejarah Indonesia','guru'=>'Laila Rahmawati, S.Pd.','kbm'=>'Selesai','jurnal'=>'Jurnal Tercatat','ruang'=>'Ruang 03','catatan'=>'Jurnal pembelajaran sudah tercatat.'],
        ['tanggal'=>'2026-12-23','hari'=>'Rabu, 23 Des 2026','waktu'=>'12:45–13:30','jam'=>'Jam ke-8','mapel'=>'Informatika','guru'=>'Budi Santoso, S.Pd.','kbm'=>'Berlangsung','jurnal'=>'Belum Tersedia','ruang'=>'Lab Komputer','catatan'=>'KBM sedang berlangsung.'],
        ['tanggal'=>'2026-12-23','hari'=>'Rabu, 23 Des 2026','waktu'=>'13:30–15:00','jam'=>'Jam ke-9–10','mapel'=>'Bahasa Inggris','guru'=>'Dewi Lestari, S.Pd.','kbm'=>'Belum Dimulai','jurnal'=>'Belum Tersedia','ruang'=>'Ruang 06','catatan'=>'Jadwal belum dimulai.'],
    ];
    $total = count($monitoring);
    $berlangsung = collect($monitoring)->where('kbm','Berlangsung')->count();
    $selesai = collect($monitoring)->where('kbm','Selesai')->count();
    $kosong = collect($monitoring)->where('kbm','Kosong')->count();
    $menunggu = collect($monitoring)->where('jurnal','Menunggu Jurnal')->count();
    $statusClass = fn($status) => match($status) {
        'Izin Disetujui' => 'blue',
        'Selesai', 'Jurnal Tercatat' => 'green',
        'Kosong' => 'red',
        'Menunggu Jurnal' => 'amber',
        default => '',
    };
@endphp

<div class="mk-page">
    <div class="mk-heading">
        <div>
            <h1>Monitoring Kelas</h1>
            <p>Pantau pelaksanaan kegiatan belajar mengajar pada kelas yang menjadi tanggung jawab Anda.</p>
        </div>
        <div class="mk-heading-meta">
            <span class="mk-meta">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg>
                Kelas {{ $kelasPerwalian }}
            </span>
            <span class="mk-meta mk-meta--semester"><span class="mk-dot"></span> Semester Ganjil 2026/2027</span>
        </div>
    </div>

    <div class="mk-stats">
        <div class="mk-stat"><div class="mk-stat-top">Total Jadwal <span class="mk-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span></div><strong>{{ $total }}</strong></div>
        <div class="mk-stat"><div class="mk-stat-top">KBM Berlangsung <span class="mk-stat-icon blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="m10 8 6 4-6 4z"/></svg></span></div><strong>{{ $berlangsung }}</strong></div>
        <div class="mk-stat"><div class="mk-stat-top">KBM Selesai <span class="mk-stat-icon green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg></span></div><strong>{{ $selesai }}</strong></div>
        <div class="mk-stat"><div class="mk-stat-top">Kelas Kosong <span class="mk-stat-icon red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3 2.8 20h18.4L12 3Z"/><path d="M12 9v5m0 3h.01"/></svg></span></div><strong>{{ $kosong }}</strong></div>
        <div class="mk-stat"><div class="mk-stat-top">Menunggu Jurnal <span class="mk-stat-icon amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span></div><strong>{{ $menunggu }}</strong></div>
    </div>

    <section class="mk-panel">
        <div class="mk-panel-head">
            <div>
                <h2>Riwayat Monitoring KBM</h2>
                <p>Menampilkan jadwal dan pelaksanaan KBM khusus untuk Kelas {{ $kelasPerwalian }} (tampilan hanya-baca).</p>
            </div>
            <button type="button" class="mk-btn" id="mkExport">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v12m-4-4 4 4 4-4"/><path d="M4 17v3h16v-3"/></svg>
                Unduh Excel
            </button>
        </div>

        <div class="mk-filters">
            <div class="mk-filter-top">
                <div class="mk-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                    <input class="mk-control" id="mkSearch" type="search" placeholder="Cari mata pelajaran atau guru pengajar...">
                </div>
                <span id="mkCount" style="font-size:12px;color:var(--color-neutral-600);white-space:nowrap;">Menampilkan {{ $total }} dari {{ $total }} jadwal</span>
                <button type="button" class="mk-btn" id="mkReset">↻ Reset Filter</button>
            </div>
            <div class="mk-filter-grid">
                <label><span>Dari tanggal</span><input class="mk-control" type="date" id="mkFrom" aria-label="Dari tanggal" value="2026-12-23"></label>
                <label><span>Sampai tanggal</span><input class="mk-control" type="date" id="mkTo" aria-label="Sampai tanggal" value="2026-12-23"></label>
                <label><span>Mata pelajaran</span><select class="mk-control" id="mkSubject"><option value="">Semua Mapel</option>@foreach($monitoring as $item)<option value="{{ $item['mapel'] }}">{{ $item['mapel'] }}</option>@endforeach</select></label>
                <label><span>Guru</span><select class="mk-control" id="mkTeacher"><option value="">Semua Guru</option>@foreach($monitoring as $item)<option value="{{ $item['guru'] }}">{{ $item['guru'] }}</option>@endforeach</select></label>
                <label><span>Status KBM</span><select class="mk-control" id="mkKbm"><option value="">Semua Status KBM</option>@foreach(collect($monitoring)->pluck('kbm')->unique() as $status)<option value="{{ $status }}">{{ $status }}</option>@endforeach</select></label>
                <label><span>Status Jurnal</span><select class="mk-control" id="mkJournal"><option value="">Semua Status Jurnal</option>@foreach(collect($monitoring)->pluck('jurnal')->unique() as $status)<option value="{{ $status }}">{{ $status }}</option>@endforeach</select></label>
            </div>
        </div>

        <div class="mk-table-wrap">
            <table class="mk-table">
                <thead><tr><th>No.</th><th>Hari / Tanggal</th><th>Waktu</th><th>Jam Ke</th><th>Mata Pelajaran</th><th>Guru Pengajar</th><th>Status KBM</th><th>Status Jurnal</th><th>Aksi</th></tr></thead>
                <tbody id="mkRows">
                @foreach($monitoring as $i => $item)
                    <tr data-date="{{ $item['tanggal'] }}" data-subject="{{ strtolower($item['mapel']) }}" data-teacher="{{ strtolower($item['guru']) }}" data-kbm="{{ $item['kbm'] }}" data-journal="{{ $item['jurnal'] }}" data-search="{{ strtolower($item['mapel'].' '.$item['guru'].' '.$item['hari']) }}">
                        <td class="num">{{ $i+1 }}</td>
                        <td>{{ $item['hari'] }}</td>
                        <td><strong>{{ $item['waktu'] }}</strong></td>
                        <td>{{ $item['jam'] }}</td>
                        <td>{{ $item['mapel'] }}</td>
                        <td class="teacher">{{ $item['guru'] }}</td>
                        <td><span class="mk-status mk-status--{{ $statusClass($item['kbm']) }}">{{ $item['kbm'] }}</span></td>
                        <td><span class="mk-status mk-status--{{ $statusClass($item['jurnal']) }}">{{ $item['jurnal'] }}</span></td>
                        <td><button type="button" class="mk-btn mk-detail" data-index="{{ $i }}">◎ Lihat Detail</button></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="mk-empty" id="mkEmpty">Tidak ada jadwal yang sesuai dengan filter.</div>
        </div>
        <div class="mk-table-foot">Data monitoring kelas {{ $kelasPerwalian }} ditampilkan dalam mode hanya-baca.</div>
    </section>
</div>

<div class="mk-modal-backdrop" id="mkModal" role="dialog" aria-modal="true" aria-labelledby="mkModalTitle">
    <div class="mk-modal">
        <div class="mk-modal-head"><h3 id="mkModalTitle">Detail Monitoring KBM</h3><button type="button" class="mk-modal-close" id="mkClose" aria-label="Tutup">&times;</button></div>
        <div class="mk-modal-body" id="mkModalBody"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const rows = [...document.querySelectorAll('#mkRows tr')];
    const controls = ['mkSearch','mkFrom','mkTo','mkSubject','mkTeacher','mkKbm','mkJournal'].map(id => document.getElementById(id));
    const count = document.getElementById('mkCount');
    const empty = document.getElementById('mkEmpty');
    const data = @json($monitoring);

    function filterRows() {
        const [search, from, to, subject, teacher, kbm, journal] = controls.map(el => el.value.trim().toLowerCase());
        let visible = 0;
        rows.forEach(row => {
            const date = row.dataset.date;
            const ok = (!search || row.dataset.search.includes(search))
                && (!from || date >= from) && (!to || date <= to)
                && (!subject || row.dataset.subject === subject)
                && (!teacher || row.dataset.teacher === teacher)
                && (!kbm || row.dataset.kbm.toLowerCase() === kbm)
                && (!journal || row.dataset.journal.toLowerCase() === journal);
            row.hidden = !ok;
            if (ok) { visible++; row.cells[0].textContent = visible; }
        });
        count.textContent = `Menampilkan ${visible} dari ${rows.length} jadwal`;
        empty.style.display = visible ? 'none' : 'block';
    }
    controls.forEach(el => el.addEventListener('input', filterRows));
    document.getElementById('mkReset').addEventListener('click', () => {
        controls.forEach(el => el.value = '');
        filterRows();
    });

    const modal = document.getElementById('mkModal');
    const modalBody = document.getElementById('mkModalBody');
    const escapeHtml = value => String(value).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
    document.querySelectorAll('.mk-detail').forEach(button => button.addEventListener('click', () => {
        const item = data[Number(button.dataset.index)];
        const fields = [
            ['Mata Pelajaran', item.mapel], ['Guru Pengajar', item.guru],
            ['Hari / Tanggal', item.hari], ['Waktu', item.waktu],
            ['Jam Pelajaran', item.jam], ['Ruang Kelas', item.ruang],
            ['Status KBM', item.kbm], ['Status Jurnal', item.jurnal],
            ['Catatan', item.catatan, true]
        ];
        modalBody.innerHTML = fields.map(([label,value,full]) => `<div class="mk-detail-item ${full?'full':''}"><small>${escapeHtml(label)}</small><strong>${escapeHtml(value)}</strong></div>`).join('');
        modal.classList.add('is-open');
    }));
    function closeModal(){ modal.classList.remove('is-open'); }
    document.getElementById('mkClose').addEventListener('click', closeModal);
    modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

    document.getElementById('mkExport').addEventListener('click', () => {
        const visibleRows = rows.filter(row => !row.hidden);
        const headers = ['No','Hari / Tanggal','Waktu','Jam Ke','Mata Pelajaran','Guru Pengajar','Status KBM','Status Jurnal'];
        const csvRows = [headers, ...visibleRows.map(row => [...row.cells].slice(0,8).map(cell => cell.innerText.trim()))];
        const csv = '\uFEFF' + csvRows.map(row => row.map(value => `"${String(value).replace(/"/g,'""')}"`).join(';')).join('\r\n');
        const blob = new Blob([csv], {type:'text/csv;charset=utf-8;'});
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url; link.download = 'monitoring-kelas.csv'; link.click();
        URL.revokeObjectURL(url);
    });
    filterRows();
})();
</script>
@endpush