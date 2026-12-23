@props([
    'status',
    'dot' => false,
    'tone' => null,
])

@php
    $map = [
        // KBM Status
        'Belum Dimulai' => 'badge--neutral',
        'Kosong' => 'badge--warning',
        'Berlangsung' => 'badge--info',
        'Selesai' => 'badge--success',
        'Tidak Terlaksana' => 'badge--error',
        'Izin Disetujui' => 'badge--emerald',

        // Status Jurnal
        'Belum Tersedia' => 'badge--neutral',
        'Menunggu Jurnal' => 'badge--warning',
        'Jurnal Tercatat' => 'badge--success',

        // Status Pengajuan Izin
        'Menunggu Persetujuan' => 'badge--warning',
        'Disetujui' => 'badge--success',
        'Ditolak' => 'badge--error',

        // Status Akun / Umum
        'Aktif' => 'badge--success',
        'Tidak Aktif' => 'badge--neutral',
    ];

    $variant = $tone ? "badge--{$tone}" : ($map[$status] ?? 'badge--neutral');
@endphp

<span {{ $attributes->merge(['class' => "status-badge {$variant}"]) }}>
    @if ($dot)
        <span class="status-badge__dot" aria-hidden="true"></span>
    @endif
    <span>{{ $status }}</span>
</span>
