@props(['status'])

@php
    $statuses = [
        'menunggu_pembayaran' => ['label' => 'Menunggu Pembayaran', 'class' => 'text-bg-warning'],
        'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'class' => 'text-bg-warning'],
        'lunas' => ['label' => 'Lunas', 'class' => 'text-bg-success'],
    ];

    $meta = $statuses[$status] ?? [
        'label' => ucfirst(str_replace('_', ' ', (string) $status)),
        'class' => 'text-bg-secondary',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'badge ' . $meta['class']]) }}>{{ $meta['label'] }}</span>
