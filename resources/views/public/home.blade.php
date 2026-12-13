@extends('layouts.public')

@section('title', 'Crazyfans — Sablon, Bordir & Produksi Custom Kota Tegal')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 pt-5 pb-8">
    <div data-hero-slider class="relative rounded-xl overflow-hidden bg-[#F4F4F4] border border-[#EAEAEA]">

        <div data-hero-slide class="grid lg:grid-cols-12 items-center min-h-[360px] lg:min-h-[420px]">
            <div class="lg:col-span-6 p-8 sm:p-12 lg:pl-14">
                <p class="text-xs font-semibold text-[#525252] tracking-wide">Workshop Produksi Custom · Kota Tegal</p>
                <h1 class="mt-3 text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.08] text-[#111111]">
                    Rancang Kaosmu,<br>Kami yang Produksi.
                </h1>
                <p class="mt-3.5 text-sm sm:text-base text-[#525252] max-w-md leading-relaxed">
                    Sablon kaos, jaket band, kemeja PDH bordir, polo shirt, bendera kain, dan totebag kanvas dengan progres produksi yang terpantau.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('desain.index') }}" class="inline-flex items-center rounded-full bg-[#111111] hover:bg-[#262626] text-white text-xs sm:text-sm font-semibold px-6 py-2.5 transition-colors">Mulai Design Custom</a>
                    <a href="{{ route('produk.index') }}" class="inline-flex items-center rounded-full border border-[#D4D4D4] bg-white hover:border-[#111111] text-[#111111] text-xs sm:text-sm font-semibold px-6 py-2.5 transition-colors">Lihat Katalog</a>
                </div>
            </div>
            <div class="lg:col-span-6 h-full min-h-[260px] flex items-center justify-center p-6 lg:p-10 gap-3">
                <div class="w-1/2 aspect-square rounded-lg bg-[#EAEAEA] overflow-hidden">
                    <img src="{{ asset('assets/mockups/kaos-depan.jpg') }}" alt="Kaos Polos Cotton Combed" class="w-full h-full object-cover">
                </div>
                <div class="w-1/2 aspect-square rounded-lg bg-[#EAEAEA] overflow-hidden">
                    <img src="{{ asset('assets/mockups/jaket-hoodie.jpg') }}" alt="Jaket Hoodie Custom" class="w-full h-full object-cover">
                </div>
            </div>
        </div>

        <div data-hero-slide class="hidden grid lg:grid-cols-12 items-center min-h-[360px] lg:min-h-[420px]">
            <div class="lg:col-span-6 p-8 sm:p-12 lg:pl-14">
                <p class="text-xs font-semibold text-[#525252] tracking-wide">Bukan Hanya Kaos</p>
                <h2 class="mt-3 text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.08] text-[#111111]">
                    Kemeja Bordir, Jaket,<br>Hingga Bendera Kain.
                </h2>
                <p class="mt-3.5 text-sm sm:text-base text-[#525252] max-w-md leading-relaxed">
                    Cukup satu tempat untuk seragam kerja, merchandise komunitas, atau kebutuhan event. Lacak setiap tahap produksi lewat kode pesanan.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('produk.index') }}" class="inline-flex items-center rounded-full bg-[#111111] hover:bg-[#262626] text-white text-xs sm:text-sm font-semibold px-6 py-2.5 transition-colors">Jelajahi Produk</a>
                    <a href="{{ route('lacak') }}" class="inline-flex items-center rounded-full border border-[#D4D4D4] bg-white hover:border-[#111111] text-[#111111] text-xs sm:text-sm font-semibold px-6 py-2.5 transition-colors">Lacak Pesanan</a>
                </div>
            </div>
            <div class="lg:col-span-6 h-full min-h-[260px] flex items-center justify-center p-6 lg:p-10 gap-3">
                <div class="w-1/2 aspect-square rounded-lg bg-[#EAEAEA] overflow-hidden">
                    <img src="{{ asset('assets/mockups/kemeja-pdh.jpg') }}" alt="Kemeja PDH Bordir" class="w-full h-full object-cover">
                </div>
                <div class="w-1/2 aspect-square rounded-lg bg-[#EAEAEA] overflow-hidden">
                    <img src="{{ asset('assets/mockups/bendera-kain.jpg') }}" alt="Bendera Kain Custom" class="w-full h-full object-cover">
                </div>
            </div>
        </div>

        <button type="button" data-hero-prev aria-label="Slide sebelumnya"
                class="hidden sm:flex absolute left-3 top-1/2 -translate-y-1/2 z-20 h-9 w-9 items-center justify-center rounded-full bg-white border border-[#E5E5E5] text-[#111111] shadow-xs hover:bg-[#FAFAFA] cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button type="button" data-hero-next aria-label="Slide berikutnya"
                class="hidden sm:flex absolute right-3 top-1/2 -translate-y-1/2 z-20 h-9 w-9 items-center justify-center rounded-full bg-white border border-[#E5E5E5] text-[#111111] shadow-xs hover:bg-[#FAFAFA] cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>

        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5">
            <button type="button" data-hero-dot aria-label="Slide 1" class="h-1.5 w-6 rounded-full bg-[#111111] transition-all cursor-pointer"></button>
            <button type="button" data-hero-dot aria-label="Slide 2" class="h-1.5 w-2 rounded-full bg-[#D4D4D4] transition-all cursor-pointer"></button>
        </div>
    </div>

    <div class="mt-8 grid md:grid-cols-3 gap-6 pb-8 border-b border-[#EFEFEF]">
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-[#111111] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.5 4L3 7l2.5 5 2-1v9a1 1 0 001 1h7a1 1 0 001-1v-9l2 1L21 7l-3.5-3-2.5 1a3 3 0 01-6 0L6.5 4z"/></svg>
            <p class="text-xs sm:text-[13px] text-[#525252] leading-relaxed"><strong class="text-[#111111]">Satuan hingga partai besar.</strong> Melayani kaos, jaket, kemeja bordir, polo, bendera, dan totebag.</p>
        </div>
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-[#111111] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            <p class="text-xs sm:text-[13px] text-[#525252] leading-relaxed"><strong class="text-[#111111]">Studio desain di browser.</strong> Lengkap 16 font, clip art, warna bebas, dan unduh PNG/JPEG/WEBP.</p>
        </div>
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-[#111111] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <p class="text-xs sm:text-[13px] text-[#525252] leading-relaxed"><strong class="text-[#111111]">6 tahap terpantau.</strong> Cek progres dan sisa tagihan DP/pelunasan lewat kode CF-xxxx.</p>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
    <div class="flex items-center justify-between gap-4 mb-5">
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#111111]">Produk Berdasarkan Kategori</h2>
        <a href="{{ route('produk.index') }}" class="text-xs font-semibold text-[#525252] hover:text-[#111111] underline">Lihat Semua</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        @foreach ($kategoriRingkas as $kat)
            <a href="{{ route('produk.index', ['kategori' => $kat->kategori]) }}" class="group">
                <div class="aspect-square rounded-lg bg-[#ECECEC] overflow-hidden">
                    <img src="{{ \App\Models\Produk::photoForKategori($kat->kategori) }}" alt="{{ $kat->kategori }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300" loading="lazy">
                </div>
                <div class="mt-2.5 text-sm font-medium text-[#111111]">{{ $kat->kategori }}</div>
            </a>
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10" data-scroll-row>
    <div class="flex items-center justify-between gap-4 mb-5">
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#111111]">Paling Populer</h2>
        <div class="flex items-center gap-3">
            <a href="{{ route('produk.index') }}" class="text-xs font-semibold text-[#111111] underline">Lihat Semua</a>
            <div class="hidden sm:flex items-center gap-1">
                <button type="button" data-scroll-left aria-label="Geser kiri" class="h-8 w-8 rounded-full border border-[#E5E5E5] bg-white hover:border-[#111111] flex items-center justify-center cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" data-scroll-right aria-label="Geser kanan" class="h-8 w-8 rounded-full border border-[#E5E5E5] bg-white hover:border-[#111111] flex items-center justify-center cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>
    </div>

    <div data-scroll-track class="flex gap-4 overflow-x-auto pb-3 snap-x snap-mandatory">
        @foreach ($produk as $item)
            @php
                $mask = $item->mockupConfig()['front'];
                $defaultHex = $item->warna_tersedia[0]['hex'] ?? '#14161C';
            @endphp
            <article data-product-card class="w-[240px] sm:w-[255px] shrink-0 snap-start flex flex-col">
                <a href="{{ route('produk.show', $item->slug) }}" class="relative aspect-square rounded-lg bg-[#ECECEC] overflow-hidden block">
                    <div data-card-tint
                         class="absolute inset-0 transition-colors duration-150"
                         style="background-color: {{ $defaultHex }}; -webkit-mask-image: url('{{ $mask }}'); mask-image: url('{{ $mask }}'); -webkit-mask-size: contain; mask-size: contain; -webkit-mask-repeat: no-repeat; mask-repeat: no-repeat; -webkit-mask-position: center; mask-position: center;">
                    </div>
                    <img src="{{ $mask }}" alt="{{ $item->nama_produk }}" class="absolute inset-0 w-full h-full object-contain mix-blend-multiply" style="filter: brightness(1.62) contrast(1.08);" loading="lazy">
                    @if ($item->badge)
                        <span class="badge-cf bg-[#DC2626] text-white absolute top-2.5 left-2.5 z-10">{{ $item->badge }}</span>
                    @endif
                </a>

                <div class="mt-2.5 flex items-center gap-1.5">
                    @foreach (array_slice($item->warna_tersedia ?? [], 0, 6) as $idx => $w)
                        <button type="button"
                                data-card-swatch="{{ $w['hex'] }}"
                                title="{{ $w['nama'] }}"
                                aria-label="Pilih warna {{ $w['nama'] }}"
                                class="h-4 w-4 rounded-full border border-black/15 cursor-pointer {{ $idx === 0 ? 'ring-1 ring-[#111111] ring-offset-1' : '' }}"
                                style="background-color: {{ $w['hex'] }}"></button>
                    @endforeach
                </div>

                <div class="mt-2 flex flex-wrap gap-1 text-[10px] text-[#525252]">
                    <span class="rounded bg-[#F5F5F5] px-1.5 py-0.5">{{ count($item->warna_tersedia ?? []) }} Warna</span>
                    @if ($item->gsm)
                        <span class="rounded bg-[#F5F5F5] px-1.5 py-0.5">{{ $item->gsm }}gsm</span>
                    @endif
                    <span class="rounded bg-[#F5F5F5] px-1.5 py-0.5">{{ $item->kategori }}</span>
                </div>

                <h3 class="mt-2 text-sm font-semibold text-[#111111] leading-snug">
                    <a href="{{ route('produk.show', $item->slug) }}" class="hover:underline">{{ $item->nama_produk }}</a>
                </h3>
                <p class="mt-0.5 text-xs text-[#737373] line-clamp-2 flex-1">{{ $item->deskripsi_singkat }}</p>

                <div class="mt-2 flex items-center justify-between gap-2">
                    <span class="text-sm font-bold text-[#111111]">Rp {{ number_format($item->harga_dasar, 0, ',', '.') }}</span>
                    <a data-design-link href="{{ route('desain.index', ['produk' => $item->slug, 'warna' => $defaultHex]) }}" class="text-xs font-semibold text-[#111111] underline hover:text-[#DC2626]">Desain</a>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 border-t border-[#EFEFEF]" data-scroll-row>
    <div class="flex items-center justify-between gap-4 mb-5">
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#111111]">Belanja Berdasarkan Warna</h2>
        <div class="hidden sm:flex items-center gap-1">
            <button type="button" data-scroll-left aria-label="Geser kiri" class="h-8 w-8 rounded-full border border-[#E5E5E5] bg-white hover:border-[#111111] flex items-center justify-center cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button type="button" data-scroll-right aria-label="Geser kanan" class="h-8 w-8 rounded-full border border-[#E5E5E5] bg-white hover:border-[#111111] flex items-center justify-center cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>

    @php
        $kaosMask = asset('assets/mockups/kaos-base-shading.png');
        $warnaShowcase = [
            ['nama' => 'Butter', 'hex' => '#EDE0A6'],
            ['nama' => 'Gold', 'hex' => '#E5A12B'],
            ['nama' => 'White', 'hex' => '#F7F7F5'],
            ['nama' => 'Black', 'hex' => '#1A1A1D'],
            ['nama' => 'Lilac', 'hex' => '#B6A2D4'],
            ['nama' => 'Red', 'hex' => '#B91C1C'],
            ['nama' => 'Navy', 'hex' => '#1E2A44'],
            ['nama' => 'Sage', 'hex' => '#9CA986'],
            ['nama' => 'Maroon', 'hex' => '#6B1A22'],
        ];
    @endphp

    <div data-scroll-track class="flex gap-4 overflow-x-auto pb-3 snap-x snap-mandatory">
        @foreach ($warnaShowcase as $wc)
            <a href="{{ route('desain.index', ['warna' => $wc['hex']]) }}" class="w-[185px] sm:w-[205px] shrink-0 snap-start rounded-lg border border-[#EAEAEA] bg-white overflow-hidden hover:border-[#111111] transition-colors group">
                <div class="relative aspect-square bg-[#ECECEC] overflow-hidden">
                    <div class="absolute inset-0"
                         style="background-color: {{ $wc['hex'] }}; -webkit-mask-image: url('{{ $kaosMask }}'); mask-image: url('{{ $kaosMask }}'); -webkit-mask-size: contain; mask-size: contain; -webkit-mask-repeat: no-repeat; mask-repeat: no-repeat; -webkit-mask-position: center; mask-position: center;">
                    </div>
                    <img src="{{ $kaosMask }}" alt="Kaos warna {{ $wc['nama'] }}" class="absolute inset-0 w-full h-full object-contain mix-blend-multiply group-hover:scale-[1.03] transition-transform duration-300" style="filter: brightness(1.62) contrast(1.08);" loading="lazy">
                </div>
                <div class="px-3.5 py-2.5 flex items-center gap-2 text-xs font-medium text-[#111111]">
                    <span class="h-2.5 w-2.5 rounded-full border border-black/15 shrink-0" style="background-color: {{ $wc['hex'] }}"></span>
                    <span>{{ $wc['nama'] }}</span>
                </div>
            </a>
        @endforeach
    </div>
</section>

<section class="bg-[#111111] text-white py-14 mt-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">6 Tahap Pengerjaan Terpantau</h2>
                <p class="mt-1 text-sm text-[#A3A3A3]">Waktu setiap perubahan tahap dicatat otomatis di sistem.</p>
            </div>
            <a href="{{ route('lacak') }}" class="text-sm font-semibold text-white underline">Cek Kode Pesanan →</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach ($tahapan as $t)
                <div class="rounded-lg border {{ $t->urutan === 3 ? 'border-[#DC2626] bg-[#DC2626]/15' : 'border-white/15 bg-white/5' }} p-4">
                    <div class="text-xs font-medium text-[#A3A3A3] tabular-nums">0{{ $t->urutan }}</div>
                    <div class="mt-1 font-bold text-sm">{{ $t->nama_tahapan }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="faq" class="max-w-3xl mx-auto px-4 sm:px-6 py-14">
    <div class="mb-8">
        <h2 class="text-2xl font-bold tracking-tight">Pertanyaan yang Sering Diajukan</h2>
        <p class="mt-1 text-sm text-[#525252]">Diambil langsung dari basis pengetahuan resmi Crazyfans.</p>
    </div>
    <div class="divide-y divide-[#E5E5E5] border-t border-b border-[#E5E5E5]">
        @foreach ($faq as $row)
            <details class="py-4 group">
                <summary class="font-semibold text-sm sm:text-base cursor-pointer flex items-center justify-between gap-4 list-none">
                    <span>{{ $row->judul }}</span>
                    <span class="text-[#737373] group-open:rotate-45 transition-transform text-lg leading-none">+</span>
                </summary>
                <p class="mt-2.5 text-sm text-[#525252] leading-relaxed">{{ $row->isi }}</p>
            </details>
        @endforeach
    </div>
    <div class="mt-6">
        <a href="{{ route('faq') }}" class="text-sm font-semibold text-[#DC2626] hover:underline">Lihat semua pertanyaan →</a>
    </div>
</section>
@endsection
