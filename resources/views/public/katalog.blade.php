@extends('layouts.public')

@section('title', 'Katalog Produk — Crazyfans')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
    <nav class="text-xs text-[#737373] mb-3" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-[#111111]">Beranda</a>
        <span class="mx-1.5">/</span>
        <span class="text-[#111111] font-medium">Produk</span>
    </nav>

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Katalog Produk Custom</h1>
            <p class="mt-1 text-sm text-[#525252]">
                @if ($q !== '')
                    Hasil untuk <span class="font-semibold text-[#111111]">"{{ $q }}"</span> ({{ $produk->total() }} produk).
                    <a href="{{ route('produk.index') }}" class="text-[#DC2626] underline ml-1">Reset</a>
                @else
                    Menampilkan {{ $produk->firstItem() ?? 0 }}–{{ $produk->lastItem() ?? 0 }} dari {{ $produk->total() }} produk tersedia.
                @endif
            </p>
        </div>

        <form action="{{ route('produk.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            @if ($kategori !== '' && $kategori !== 'Semua')
                <input type="hidden" name="kategori" value="{{ $kategori }}">
            @endif
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau bahan..." class="input-cf !min-h-[38px] !py-1.5 !text-xs w-full sm:w-52">
            <select name="sort" onchange="this.form.submit()" aria-label="Urutkan produk" class="input-cf !min-h-[38px] !py-1.5 !text-xs w-auto">
                <option value="" @selected($sort === '')>Urutan: Standar</option>
                <option value="termurah" @selected($sort === 'termurah')>Harga Termurah</option>
                <option value="termahal" @selected($sort === 'termahal')>Harga Termahal</option>
                <option value="nama" @selected($sort === 'nama')>Nama A–Z</option>
            </select>
            <button type="submit" class="btn-dark !min-h-[38px] !py-1.5 !px-4 !text-xs">Terapkan</button>
        </form>
    </div>

    <div class="flex flex-wrap gap-2 mb-7">
        @foreach ($daftarKategori as $kat => $jumlah)
            @php $active = ($kategori === '' && $kat === 'Semua') || $kategori === $kat; @endphp
            <a href="{{ $kat === 'Semua' ? route('produk.index', array_filter(['q' => $q, 'sort' => $sort])) : route('produk.index', array_filter(['kategori' => $kat, 'q' => $q, 'sort' => $sort])) }}"
               class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-md text-xs font-semibold border transition-colors {{ $active ? 'bg-[#111111] text-white border-[#111111]' : 'bg-white text-[#404040] border-[#E5E5E5] hover:border-[#111111]' }}">
                <span>{{ $kat }}</span>
                <span class="text-[11px] {{ $active ? 'text-white/75' : 'text-[#737373]' }}">{{ $jumlah }}</span>
            </a>
        @endforeach
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse ($produk as $item)
            <div class="border border-[#E5E5E5] rounded-md overflow-hidden bg-white flex flex-col hover:border-[#111111] transition-colors">
                <a href="{{ route('produk.show', $item->slug) }}" class="relative aspect-square bg-[#F5F5F5] overflow-hidden block">
                    <img src="{{ $item->mockupPhoto() }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-cover hover:scale-[1.02] transition-transform duration-300" loading="lazy">
                    @if ($item->badge)
                        <span class="badge-cf bg-[#DC2626] text-white absolute top-2.5 left-2.5">{{ $item->badge }}</span>
                    @endif
                </a>
                <div class="p-4 flex flex-col flex-1">
                    <div class="flex items-center justify-between gap-2 text-[11px] text-[#737373]">
                        <span>{{ $item->kategori }}</span>
                        <span>@if($item->gsm) {{ $item->gsm }} gsm @endif</span>
                    </div>
                    <h2 class="mt-1.5 font-bold text-sm text-[#111111]">{{ $item->nama_produk }}</h2>
                    <p class="mt-1 text-xs text-[#525252] leading-relaxed flex-1">{{ $item->deskripsi_singkat }}</p>

                    <div class="mt-3 pt-3 border-t border-[#E5E5E5]">
                        <div class="flex items-center justify-between gap-2 mb-2.5">
                            <span class="font-bold text-sm text-[#111111]">Rp {{ number_format($item->harga_dasar, 0, ',', '.') }}</span>
                            <div class="flex items-center gap-1">
                                @foreach (array_slice($item->warna_tersedia ?? [], 0, 5) as $w)
                                    <span class="h-3 w-3 rounded-full border border-black/15" style="background-color: {{ $w['hex'] }}" title="{{ $w['nama'] }}"></span>
                                @endforeach
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('produk.show', $item->slug) }}" class="btn-outline !min-h-[34px] !py-1 !px-2 !text-xs">Detail</a>
                            <a href="{{ route('desain.index', ['produk' => $item->slug]) }}" class="btn-primary !min-h-[34px] !py-1 !px-2 !text-xs">Desain</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full border border-[#E5E5E5] rounded-md p-10 text-center text-sm text-[#525252]">Tidak ada produk yang cocok dengan pencarian Anda.</div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $produk->links() }}
    </div>
</div>
@endsection
