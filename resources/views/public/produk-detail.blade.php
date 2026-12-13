@extends('layouts.public')

@section('title', $produk->nama_produk . ' — Crazyfans')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
    <x-order-steps :active="2" />
    <a href="{{ route('produk.index') }}" class="text-sm font-medium text-[#525252] hover:text-[#111111]">← Kembali ke Katalog</a>

    <div class="mt-6 grid md:grid-cols-2 gap-10 items-start">
        <div class="bg-[#F5F5F5] rounded-lg border border-[#E5E5E5] overflow-hidden aspect-square">
            <img src="{{ $produk->mockupPhoto() }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
        </div>

        <div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-[#737373]">{{ $produk->kategori }}</span>
                @if ($produk->badge)
                    <span class="badge-cf bg-[#DC2626] text-white">{{ $produk->badge }}</span>
                @endif
            </div>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">{{ $produk->nama_produk }}</h1>
            <p class="mt-3 text-sm sm:text-base text-[#525252] leading-relaxed">{{ $produk->deskripsi_singkat }}</p>

            <div class="mt-6 pt-5 border-t border-[#E5E5E5]">
                <div class="text-xs text-[#737373]">Estimasi harga dasar</div>
                <div class="mt-1 text-2xl font-bold">Rp {{ number_format($produk->harga_dasar, 0, ',', '.') }} <span class="text-sm font-normal text-[#737373]">/ pcs</span></div>
                <p class="mt-1 text-xs text-[#737373]">Harga final dikonfirmasi admin sesuai jumlah pesanan dan area sablon.</p>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3 text-sm">
                <div class="border border-[#E5E5E5] rounded-md p-3.5">
                    <div class="text-xs text-[#737373]">Bahan</div>
                    <div class="font-semibold mt-0.5">{{ $produk->bahan }}</div>
                </div>
                <div class="border border-[#E5E5E5] rounded-md p-3.5">
                    <div class="text-xs text-[#737373]">Ketebalan</div>
                    <div class="font-semibold mt-0.5">{{ $produk->gsm ? $produk->gsm . ' gsm' : '-' }}</div>
                </div>
            </div>

            <div class="mt-6">
                <div class="text-xs font-semibold text-[#404040] mb-2">Pilihan Warna</div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($produk->warna_tersedia ?? [] as $w)
                        <span class="inline-flex items-center gap-2 rounded-md border border-[#E5E5E5] bg-white px-2.5 py-1 text-xs">
                            <span class="h-3 w-3 rounded-full border border-black/15" style="background-color: {{ $w['hex'] }}"></span>
                            {{ $w['nama'] }}
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="mt-6">
                <div class="text-xs font-semibold text-[#404040] mb-2">Ukuran Tersedia</div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($produk->ukuran_tersedia ?? [] as $u)
                        <span class="rounded-md border border-[#E5E5E5] bg-white px-3 py-1 text-xs font-semibold">{{ $u }}</span>
                    @endforeach
                </div>
            </div>

            @php
                $waProdukUrl = \App\Models\Pengaturan::waUrl('Halo Admin Crazyfans, saya tertarik dengan produk ' . $produk->nama_produk . ' (estimasi Rp ' . number_format($produk->harga_dasar, 0, ',', '.') . '/pcs). Boleh info lebih lanjut?');
            @endphp
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('desain.index', ['produk' => $produk->slug]) }}" class="btn-primary">Desain Produk Ini</a>
                <a href="{{ route('pesan.create', ['produk' => $produk->id]) }}" class="btn-dark">Pesan Sekarang</a>
                <a href="{{ $waProdukUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm px-4 min-h-[40px]">Chat Admin WA</a>
            </div>
        </div>
    </div>
</div>
@endsection
