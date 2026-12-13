@extends('layouts.public')

@section('title', ($kategori !== '' && $kategori !== 'Semua' ? $kategori . ' — ' : '') . 'Katalog Produk — Crazyfans')

@section('content')
@php
    $judulKategori = ($kategori !== '' && $kategori !== 'Semua') ? $kategori : 'Semua Koleksi';
    $bannerImg = ($kategori !== '' && $kategori !== 'Semua')
        ? \App\Models\Produk::photoForKategori($kategori)
        : asset('assets/mockups/kaos-depan.jpg');
    $hasFilter = ($ukuran !== '') || ($warna !== '') || ($label !== '') || ($q !== '');
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
    <nav class="text-xs text-[#737373] mb-4" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-[#111111]">Beranda</a>
        <span class="mx-1.5">/</span>
        <a href="{{ route('produk.index') }}" class="hover:text-[#111111]">Produk</a>
        @if ($kategori !== '' && $kategori !== 'Semua')
            <span class="mx-1.5">/</span>
            <span class="text-[#111111] font-medium">{{ $kategori }}</span>
        @endif
    </nav>

    <div class="relative rounded-2xl overflow-hidden bg-[#14161C] text-white mb-7 min-h-[190px] sm:min-h-[220px] flex items-center">
        <img src="{{ $bannerImg }}" alt="{{ $judulKategori }}" class="absolute inset-0 w-full h-full object-cover opacity-35">
        <div class="absolute inset-0 bg-gradient-to-r from-[#111111]/90 via-[#111111]/65 to-transparent"></div>
        <div class="relative z-10 p-7 sm:p-10 max-w-2xl">
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#FCA5A5]">Katalog Crazyfans Apparel</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight uppercase leading-none">{{ $judulKategori }}</h1>
            <p class="mt-2.5 text-sm text-white/80 leading-relaxed">
                Pilih warna, ukuran, dan bahan terbaik untuk kebutuhan sablon, bordir, komunitas, maupun seragam kerja Anda.
            </p>
        </div>
    </div>

    <form action="{{ route('produk.index') }}" method="GET" class="flex flex-wrap items-center justify-between gap-4 pb-5 mb-6 border-b border-[#EFEFEF]">
        @if ($kategori !== '' && $kategori !== 'Semua')
            <input type="hidden" name="kategori" value="{{ $kategori }}">
        @endif
        @if ($q !== '')
            <input type="hidden" name="q" value="{{ $q }}">
        @endif

        <div class="flex flex-wrap items-center gap-2.5">
            <span class="text-xs font-medium text-[#525252] mr-1">Saring Berdasarkan:</span>

            <select name="ukuran" onchange="this.form.submit()" aria-label="Filter ukuran"
                    class="rounded-full border border-[#D4D4D4] bg-white px-4 py-1.5 text-xs font-medium text-[#111111] hover:border-[#111111] focus:outline-none cursor-pointer">
                <option value="">Ukuran</option>
                @foreach ($daftarUkuran as $u)
                    <option value="{{ $u }}" @selected($ukuran === $u)>{{ $u }}</option>
                @endforeach
            </select>

            <select name="warna" onchange="this.form.submit()" aria-label="Filter warna"
                    class="rounded-full border border-[#D4D4D4] bg-white px-4 py-1.5 text-xs font-medium text-[#111111] hover:border-[#111111] focus:outline-none cursor-pointer">
                <option value="">Warna</option>
                @foreach ($daftarWarna as $w)
                    <option value="{{ $w }}" @selected($warna === $w)>{{ $w }}</option>
                @endforeach
            </select>

            <select name="label" onchange="this.form.submit()" aria-label="Filter label"
                    class="rounded-full border border-[#D4D4D4] bg-white px-4 py-1.5 text-xs font-medium text-[#111111] hover:border-[#111111] focus:outline-none cursor-pointer">
                <option value="">Label</option>
                @foreach ($daftarLabel as $l)
                    <option value="{{ $l }}" @selected($label === $l)>{{ $l }}</option>
                @endforeach
            </select>

            @if ($hasFilter)
                <a href="{{ route('produk.index', array_filter(['kategori' => ($kategori !== 'Semua' ? $kategori : null)])) }}"
                   class="text-xs font-semibold text-[#DC2626] hover:underline ml-1">Reset</a>
            @endif
        </div>

        <div class="flex items-center gap-2.5 text-xs text-[#525252]">
            <span><strong class="text-[#111111]">{{ $produk->total() }}</strong> Produk &bull; Urutkan</span>
            <select name="sort" onchange="this.form.submit()" aria-label="Urutkan produk"
                    class="rounded-full border border-[#D4D4D4] bg-white px-4 py-1.5 text-xs font-medium text-[#111111] hover:border-[#111111] focus:outline-none cursor-pointer">
                <option value="" @selected($sort === '')>Paling Populer</option>
                <option value="termurah" @selected($sort === 'termurah')>Harga Termurah</option>
                <option value="termahal" @selected($sort === 'termahal')>Harga Termahal</option>
                <option value="nama" @selected($sort === 'nama')>Nama A–Z</option>
            </select>
        </div>
    </form>

    <div class="flex flex-wrap gap-2 mb-7">
        @foreach ($daftarKategori as $kat => $jumlah)
            @php $active = ($kategori === '' && $kat === 'Semua') || $kategori === $kat; @endphp
            <a href="{{ $kat === 'Semua' ? route('produk.index', array_filter(['q' => $q, 'sort' => $sort, 'ukuran' => $ukuran, 'warna' => $warna, 'label' => $label])) : route('produk.index', array_filter(['kategori' => $kat, 'q' => $q, 'sort' => $sort, 'ukuran' => $ukuran, 'warna' => $warna, 'label' => $label])) }}"
               class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-colors {{ $active ? 'bg-[#111111] text-white border-[#111111]' : 'bg-white text-[#404040] border-[#E5E5E5] hover:border-[#111111]' }}">
                <span>{{ $kat }}</span>
                <span class="text-[11px] {{ $active ? 'text-white/75' : 'text-[#737373]' }}">{{ $jumlah }}</span>
            </a>
        @endforeach
    </div>

    @if ($q !== '')
        <p class="mb-5 text-sm text-[#525252]">
            Menampilkan hasil pencarian untuk <span class="font-semibold text-[#111111]">"{{ $q }}"</span>.
        </p>
    @endif

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse ($produk as $item)
            <article class="rounded-xl border border-[#EAEAEA] overflow-hidden bg-white flex flex-col hover:border-[#111111] transition-colors group">
                <a href="{{ route('produk.show', $item->slug) }}" class="relative aspect-square bg-[#ECECEC] overflow-hidden block">
                    <img src="{{ $item->mockupPhoto() }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300" loading="lazy">
                    @if ($item->badge)
                        <span class="badge-cf bg-[#DC2626] text-white absolute top-3 left-3">{{ strtoupper($item->badge) }}</span>
                    @endif
                </a>
                <div class="p-4 flex flex-col flex-1">
                    <div class="flex items-center justify-between gap-2 text-[11px] text-[#737373]">
                        <span>{{ $item->kategori }}</span>
                        <span>@if($item->gsm) {{ $item->gsm }} gsm @endif</span>
                    </div>
                    <h2 class="mt-1.5 font-bold text-sm text-[#111111]">
                        <a href="{{ route('produk.show', $item->slug) }}" class="hover:underline">{{ $item->nama_produk }}</a>
                    </h2>
                    <p class="mt-1 text-xs text-[#525252] leading-relaxed flex-1 line-clamp-2">{{ $item->deskripsi_singkat }}</p>

                    <div class="mt-3 pt-3 border-t border-[#EFEFEF]">
                        <div class="flex items-center justify-between gap-2 mb-2.5">
                            <span class="font-bold text-sm text-[#111111]">Rp {{ number_format($item->harga_dasar, 0, ',', '.') }}</span>
                            <div class="flex items-center gap-1">
                                @foreach (array_slice($item->warna_tersedia ?? [], 0, 5) as $w)
                                    <span class="h-3.5 w-3.5 rounded-full border border-black/15" style="background-color: {{ $w['hex'] }}" title="{{ $w['nama'] }}"></span>
                                @endforeach
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('produk.show', $item->slug) }}" class="btn-outline !min-h-[34px] !py-1 !px-2 !text-xs">Detail</a>
                            <a href="{{ route('desain.index', ['produk' => $item->slug]) }}" class="btn-primary !min-h-[34px] !py-1 !px-2 !text-xs">Desain</a>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full border border-[#E5E5E5] rounded-xl p-12 text-center text-sm text-[#525252]">
                Tidak ada produk yang cocok dengan filter Anda.
                <a href="{{ route('produk.index') }}" class="text-[#DC2626] font-semibold underline ml-1">Lihat semua produk</a>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $produk->links() }}
    </div>
</div>
@endsection
