@props(['status'])

@php
    $class = match ($status) {
        'dp' => 'badge-dp',
        'lunas' => 'badge-lunas',
        'web' => 'badge-web',
        'whatsapp' => 'badge-wa',
        'batal' => 'badge-batal',
        default => 'badge-belum',
    };
    $label = match ($status) {
        'dp' => 'DP',
        'lunas' => 'Lunas',
        'web' => 'Web',
        'whatsapp' => 'WhatsApp',
        'batal' => 'Dibatalkan',
        default => 'Belum Bayar',
    };
@endphp

<span class="badge-cf {{ $class }}">{{ $label }}</span>
