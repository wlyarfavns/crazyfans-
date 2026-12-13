@extends('layouts.public')

@section('title', 'Hubungi Kami — Crazyfans')

@section('content')
@php
    $wa = \App\Models\Pengaturan::ambil('whatsapp', config('crazyfans.whatsapp'));
    $waLink = \App\Models\Pengaturan::ambil('whatsapp_link', config('crazyfans.whatsapp_link'));
    $alamat = \App\Models\Pengaturan::ambil('alamat', config('crazyfans.alamat'));
    $jam = \App\Models\Pengaturan::ambil('jam_layanan', '[ISI OLEH PEMILIK]');
@endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 py-12">
    <nav class="text-xs text-[#737373] mb-3" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-[#111111]">Beranda</a>
        <span class="mx-1.5">/</span>
        <span class="text-[#111111] font-medium">Hubungi Kami</span>
    </nav>

    <h1 class="text-3xl font-bold tracking-tight">Hubungi Workshop Crazyfans</h1>
    <p class="mt-2 text-sm text-[#525252] max-w-xl">Punya pertanyaan seputar bahan, revisi desain, atau harga partai besar? Hubungi admin kami secara langsung.</p>

    <div class="mt-8 grid md:grid-cols-2 gap-6">
        <div class="border border-[#E5E5E5] rounded-md bg-white p-7 flex flex-col justify-between gap-6">
            <div>
                <span class="badge-cf bg-emerald-50 text-emerald-800">Respon Cepat</span>
                <h2 class="mt-3 text-xl font-bold">Layanan WhatsApp Admin</h2>
                <p class="mt-2 text-sm text-[#525252] leading-relaxed">Konsultasikan jumlah pesanan, pilihan warna, serta jadwal pengerjaan langsung dengan tim produksi kami.</p>
                <div class="mt-4 text-lg font-bold text-[#111111]">{{ $wa }}</div>
            </div>
            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center justify-center rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm px-5 py-2.5 min-h-[40px]">
                Chat WhatsApp Sekarang →
            </a>
        </div>

        <div class="border border-[#E5E5E5] rounded-md bg-[#F5F5F5] p-7 space-y-5">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-[#525252]">Alamat Workshop</div>
                <p class="mt-1.5 text-sm text-[#111111] leading-relaxed">{{ $alamat }}</p>
            </div>
            <div class="border-t border-[#E5E5E5] pt-4">
                <div class="text-xs font-semibold uppercase tracking-wider text-[#525252]">Jam Layanan</div>
                <p class="mt-1.5 text-sm text-[#111111]">{{ $jam }}</p>
            </div>
            <div class="border-t border-[#E5E5E5] pt-4">
                <div class="text-xs font-semibold uppercase tracking-wider text-[#525252]">Lacak Pesanan Mandiri</div>
                <p class="mt-1.5 text-xs text-[#525252] mb-3">Sudah punya kode CF-xxxx? Pantau status produksi kapan saja tanpa menunggu chat.</p>
                <a href="{{ route('lacak') }}" class="btn-outline !bg-white !text-xs">Buka Halaman Lacak</a>
            </div>
        </div>
    </div>
</div>
@endsection
