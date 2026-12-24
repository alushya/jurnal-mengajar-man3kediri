@extends('layouts.guru', ['activeMenu' => 'dashboard'])

@section('title', 'Scan QR Code')
@section('breadcrumb', 'Dashboard / Scan QR Code')

@push('styles')
    .scan-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .scan-title {
        font-family: var(--font-heading);
        font-size: 28px;
        font-weight: 700;
        line-height: 1.2;
    }

    .scan-subtitle {
        margin-top: 6px;
        font-size: 14px;
        font-weight: 600;
        color: var(--color-neutral-600);
    }

    .scan-layout {
        display: grid;
        grid-template-columns: 1.25fr 0.9fr;
        gap: 24px;
        align-items: start;
        margin-top: 24px;
    }

    .scan-card {
        padding: 24px;
    }

    .scan-card__header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .scan-card__title {
        font-family: var(--font-heading);
        font-size: 20px;
        font-weight: 600;
    }

    .scan-card__desc {
        font-size: 12px;
        font-weight: 600;
        color: var(--color-neutral-600);
    }

    .camera-box {
        width: 100%;
        min-height: 320px;
        background: #14251d;
        border-radius: 12px;
        overflow: hidden;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #reader {
        width: 100%;
        border: none !important;
    }

    #reader video {
        width: 100% !important;
        object-fit: cover;
    }

    #reader__scan_region {
        background: transparent !important;
    }

    #reader__dashboard,
    #reader__status_span {
        display: none !important;
    }

    .camera-placeholder {
        text-align: center;
        color: white;
        padding: 24px;
    }

    .camera-frame {
        width: 225px;
        height: 225px;
        border: 2px solid #329c76;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }

    .camera-frame svg {
        width: 42px;
        height: 42px;
        color: #329c76;
    }

    .camera-placeholder p {
        font-size: 13px;
        font-weight: 600;
    }

    .camera-actions {
        margin-top: 16px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .camera-status {
        font-size: 13px;
        font-weight: 600;
        color: var(--color-neutral-600);
        margin-top: 12px;
    }

    .simulation {
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid var(--color-neutral-200);
    }

    .simulation__title {
        font-size: 13px;
        font-weight: 600;
        color: var(--color-neutral-600);
        margin-bottom: 10px;
    }

    .simulation__buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .simulation__btn {
        border: 1px solid var(--color-neutral-200);
        border-radius: 8px;
        background: white;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .simulation__btn:hover {
        border-color: var(--color-primary-600);
        color: var(--color-primary-700);
    }

    .simulation__btn.active {
        border-color: var(--color-primary-600);
        background: var(--color-primary-50);
        color: var(--color-primary-700);
    }

    .result-card {
        min-height: 150px;
        background: var(--color-neutral-100);
        border: 1px solid var(--color-neutral-200);
        border-radius: 8px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 10px;
    }

    .result-card svg {
        width: 32px;
        height: 32px;
        color: #a0aaa5;
    }

    .result-card__title {
        font-size: 14px;
        font-weight: 700;
        color: var(--color-neutral-800);
    }

    .result-card__desc {
        font-size: 12px;
        font-weight: 600;
        color: var(--color-neutral-600);
    }

    .result-card.success {
        background: var(--color-success-bg);
        border-color: var(--color-success-border);
    }

    .result-card.success svg {
        color: var(--color-success);
    }

    .result-card.error {
        background: var(--color-warning-bg);
        border-color: var(--color-warning-border);
    }

    .result-card.error svg {
        color: var(--color-warning);
    }

    .result-details {
        width: 100%;
        margin-top: 16px;
        display: none;
    }

    .result-details.show {
        display: block;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--color-neutral-200);
        font-size: 13px;
    }

    .detail-row span:first-child {
        color: var(--color-neutral-600);
    }

    .detail-row strong {
        text-align: right;
    }

    @media (max-width: 900px) {
        .scan-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .scan-title {
            font-size: 23px;
        }

        .scan-card {
            padding: 16px;
        }

        .camera-box {
            min-height: 260px;
        }

        .camera-frame {
            width: 180px;
            height: 180px;
        }
    }
@endpush

@section('content')

    <section class="scan-header">
        <div>
            <h1 class="scan-title">Scan QR Code Kelas</h1>
            <p class="scan-subtitle">
                Pindai QR Code yang terpasang di ruang kelas untuk memvalidasi dan memulai sesi KBM.
            </p>
        </div>

        <a href="{{ route('guru.dashboard') }}" class="btn btn--outline">
            ← Kembali ke Dashboard
        </a>
    </section>

    <div class="scan-layout">

        {{-- AREA PEMINDAIAN --}}
        <section class="card scan-card">

            <div class="scan-card__header">
                <div>
                    <h2 class="scan-card__title">Area Pemindaian Kamera</h2>
                    <p class="scan-card__desc">
                        Arahkan kamera ke QR Code di ruang kelas.
                    </p>
                </div>

                <button type="button" class="btn btn--primary btn--sm"
                    id="startCamera">
                    Aktifkan Kamera
                </button>
            </div>

            <div class="camera-box">

                <div id="cameraPlaceholder" class="camera-placeholder">
                    <div class="camera-frame">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 8V5a1 1 0 0 1 1-1h3"/>
                            <path d="M16 4h3a1 1 0 0 1 1 1v3"/>
                            <path d="M20 16v3a1 1 0 0 1-1 1h-3"/>
                            <path d="M8 20H5a1 1 0 0 1-1-1v-3"/>
                            <path d="M8 12h8"/>
                        </svg>
                    </div>

                    <p>Arahkan kamera ke QR Code di<br>ruang kelas.</p>
                </div>

                <div id="reader" style="display:none"></div>

            </div>

            <p class="camera-status" id="cameraStatus">
                Kamera belum diaktifkan.
            </p>

            <div class="camera-actions">
                <button type="button" class="btn btn--outline btn--sm"
                    id="stopCamera" disabled>
                    Matikan Kamera
                </button>
            </div>

            <div class="simulation">
                <p class="simulation__title">
                    Simulasi Kondisi Pemindaian:
                </p>

                <div class="simulation__buttons">
                    <button class="simulation__btn active"
                        data-condition="success">QR Sesuai (X A)</button>

                    <button class="simulation__btn"
                        data-condition="wrong-room">Salah Ruang Kelas</button>

                    <button class="simulation__btn"
                        data-condition="no-schedule">Tidak Ada Jadwal</button>

                    <button class="simulation__btn"
                        data-condition="invalid">QR Tidak Valid</button>

                    <button class="simulation__btn"
                        data-condition="outside-hours">Di Luar Jam</button>

                    <button class="simulation__btn"
                        data-condition="permission">Izin Kamera Ditolak</button>

                    <button class="simulation__btn"
                        data-condition="unavailable">Kamera Tidak Tersedia</button>
                </div>
            </div>

        </section>

        {{-- HASIL PEMINDAIAN --}}
        <section class="card scan-card">

            <div class="scan-card__header">
                <div>
                    <h2 class="scan-card__title">
                        Hasil Pemindaian & Validasi
                    </h2>

                    <p class="scan-card__desc">
                        KBM hanya dapat dimulai setelah seluruh syarat validasi berhasil dan dikonfirmasi.
                    </p>
                </div>
            </div>

            <div class="result-card" id="resultCard">

                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <path d="M14 14h3v3h-3z"/>
                    <path d="M20 14v2"/>
                    <path d="M14 20h2"/>
                    <path d="M20 20h.01"/>
                </svg>

                <p class="result-card__title" id="resultTitle">
                    Menunggu Pemindaian QR Code
                </p>

                <p class="result-card__desc" id="resultDesc">
                    Pindai QR Code kelas untuk menampilkan detail kelas dan jadwal aktif.
                </p>

            </div>

            <div class="result-details" id="resultDetails">

                <div class="detail-row">
                    <span>Mata Pelajaran</span>
                    <strong id="detailMapel">-</strong>
                </div>

                <div class="detail-row">
                    <span>Kelas</span>
                    <strong id="detailKelas">-</strong>
                </div>

                <div class="detail-row">
                    <span>Ruang Kelas</span>
                    <strong id="detailRuang">-</strong>
                </div>

                <div class="detail-row">
                    <span>Jadwal</span>
                    <strong id="detailJadwal">-</strong>
                </div>

                <div class="detail-row">
                    <span>Status Validasi</span>
                    <strong id="detailStatus">-</strong>
                </div>

            </div>

        </section>

    </div>

@endsection

<script src="https://unpkg.com/html5-qrcode"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const startButton = document.getElementById('startCamera');
    const stopButton = document.getElementById('stopCamera');

    const placeholder = document.getElementById('cameraPlaceholder');
    const reader = document.getElementById('reader');

    const cameraStatus = document.getElementById('cameraStatus');

    const resultCard = document.getElementById('resultCard');
    const resultTitle = document.getElementById('resultTitle');
    const resultDesc = document.getElementById('resultDesc');
    const resultDetails = document.getElementById('resultDetails');

    if (!startButton || !stopButton || !placeholder || !reader || !cameraStatus || !resultCard || !resultTitle || !resultDesc || !resultDetails) return;

    let scanner = null;
    let scanning = false;
    let starting = false;

    function showResult(type, title, description, details = null) {

        resultCard.className = 'result-card';

        if (type === 'success') {
            resultCard.classList.add('success');
        } else if (type === 'error') {
            resultCard.classList.add('error');
        }

        resultTitle.textContent = title;
        resultDesc.textContent = description;

        if (details) {
            document.getElementById('detailMapel').textContent = details.mapel || '-';
            document.getElementById('detailKelas').textContent = details.kelas || '-';
            document.getElementById('detailRuang').textContent = details.ruang || '-';
            document.getElementById('detailJadwal').textContent = details.jadwal || '-';
            document.getElementById('detailStatus').textContent = details.status || '-';

            resultDetails.classList.add('show');
        } else {
            resultDetails.classList.remove('show');
        }
    }

    async function stopScanning() {

        const activeScanner = scanner;
        scanner = null;
        scanning = false;
        starting = false;

        if (activeScanner) {
            try {
                if (activeScanner.getState && activeScanner.getState() === 2) {
                    await activeScanner.stop();
                }
                await activeScanner.clear();
            } catch (error) {
                console.error(error);
            }
        }

        reader.style.display = 'none';
        placeholder.style.display = 'block';

        startButton.disabled = false;
        stopButton.disabled = true;
    }

    async function startScanning() {

        if (starting || scanning) return;

        if (typeof Html5Qrcode === 'undefined') {
            showResult('error', 'Library Kamera Tidak Tersedia',
                'Gagal memuat library pemindaian QR Code.');
            return;
        }

        starting = true;
        startButton.disabled = true;
        cameraStatus.textContent = 'Menghubungkan kamera...';

        placeholder.style.display = 'none';
        reader.style.display = 'block';

        scanner = new Html5Qrcode('reader');

        try {

            await scanner.start(
                { facingMode: 'environment' },
                {
                    fps: 10,
                    qrbox: { width: 220, height: 220 }
                },

                async function (decodedText) {

                    await stopScanning();

                    document.querySelectorAll('.simulation__btn')
                        .forEach(btn => btn.classList.remove('active'));

                    try {

                        const data = JSON.parse(decodedText);

                        if (
                            data.type !== 'classroom' ||
                            !data.kelas ||
                            !data.ruang
                        ) {
                            throw new Error('Format QR tidak valid');
                        }

                        showResult(
                            'success',
                            'QR Code Berhasil Dipindai',
                            'QR Code terbaca. Data kelas berhasil dikenali. Validasi jadwal server masih diperlukan.',
                            {
                                mapel: data.mapel || 'Menunggu validasi',
                                kelas: data.kelas,
                                ruang: data.ruang,
                                jadwal: 'Menunggu validasi',
                                status: 'QR Terbaca'
                            }
                        );

                    } catch (error) {

                        showResult(
                            'error',
                            'QR Code Tidak Valid',
                            'Format QR Code tidak sesuai dengan format yang diharapkan.'
                        );

                    }

                    cameraStatus.textContent = 'Pemindaian selesai.';
                },

                function () {
                    // Callback ketika belum menemukan QR.
                }
            );

            scanning = true;
            starting = false;

            cameraStatus.textContent = 'Kamera aktif. Arahkan ke QR Code kelas.';
            stopButton.disabled = false;

        } catch (error) {

            reader.style.display = 'none';
            placeholder.style.display = 'block';

            scanner = null;
            scanning = false;
            starting = false;

            startButton.disabled = false;
            stopButton.disabled = true;

            cameraStatus.textContent = 'Kamera gagal diaktifkan.';

            showResult(
                'error',
                'Kamera Tidak Dapat Diakses',
                'Pastikan izin kamera diberikan dan browser menggunakan koneksi HTTPS atau localhost.'
            );
        }
    }

    if (startButton) startButton.addEventListener('click', startScanning);

    if (stopButton) stopButton.addEventListener('click', async function () {
        await stopScanning();
        cameraStatus.textContent = 'Kamera telah dimatikan.';
    });

    // SIMULASI KONDISI PEMINDAIAN

    const conditions = {

        success: {
            type: 'success',
            title: 'QR Code Berhasil Dipindai',
            desc: 'QR Code sesuai dengan jadwal mengajar Anda.',
            details: {
                mapel: 'Informatika',
                kelas: 'X A',
                ruang: 'Ruang 101',
                jadwal: '07.00 – 08.30 WIB',
                status: 'Valid'
            }
        },

        'wrong-room': {
            type: 'error',
            title: 'QR Code Tidak Sesuai',
            desc: 'QR Code berasal dari ruang kelas yang berbeda dengan jadwal mengajar Anda.'
        },

        'no-schedule': {
            type: 'error',
            title: 'Tidak Ada Jadwal Mengajar',
            desc: 'Anda tidak memiliki jadwal mengajar aktif pada kelas ini.'
        },

        invalid: {
            type: 'error',
            title: 'QR Code Tidak Valid',
            desc: 'QR Code tidak terdaftar atau tidak dapat dikenali oleh sistem.'
        },

        'outside-hours': {
            type: 'error',
            title: 'Di Luar Jam Mengajar',
            desc: 'Pemindaian dilakukan di luar waktu jadwal mengajar yang ditentukan.'
        },

        permission: {
            type: 'error',
            title: 'Izin Kamera Ditolak',
            desc: 'Izinkan akses kamera melalui pengaturan browser untuk melakukan pemindaian.'
        },

        unavailable: {
            type: 'error',
            title: 'Kamera Tidak Tersedia',
            desc: 'Perangkat tidak memiliki kamera atau kamera sedang digunakan aplikasi lain.'
        }

    };

    document.querySelectorAll('.simulation__btn').forEach(button => {

        button.addEventListener('click', async function () {

            if (scanning || starting) {
                await stopScanning();
            }

            document.querySelectorAll('.simulation__btn')
                .forEach(btn => btn.classList.remove('active'));

            this.classList.add('active');

            const condition = conditions[this.dataset.condition];
            if (!condition) return;

            showResult(
                condition.type,
                condition.title,
                condition.desc,
                condition.details || null
            );

            cameraStatus.textContent = 'Mode simulasi: ' + condition.title;

        });

    });

});
</script>