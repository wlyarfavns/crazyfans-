@extends('layouts.public')

@section('title', 'Crazyfans — Sablon, Bordir & Produksi Custom Kota Tegal')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 pt-5 pb-8">
    <div data-hero-slider class="relative rounded-2xl overflow-hidden bg-[#161616] text-white min-h-[340px] sm:min-h-[420px] flex items-center">

        <div data-hero-slide class="relative w-full min-h-[340px] sm:min-h-[420px] flex items-center justify-center px-8 py-14 text-center overflow-hidden">
            <div class="absolute inset-0 grid grid-cols-4 opacity-40 pointer-events-none">
                <img src="{{ asset('assets/mockups/kaos-oversize.jpg') }}" alt="" class="w-full h-full object-cover">
                <img src="{{ asset('assets/mockups/jaket-hoodie.jpg') }}" alt="" class="w-full h-full object-cover">
                <img src="{{ asset('assets/mockups/kemeja-pdh.jpg') }}" alt="" class="w-full h-full object-cover">
                <img src="{{ asset('assets/mockups/kaos-lengan-panjang.jpg') }}" alt="" class="w-full h-full object-cover">
            </div>
            <div class="absolute inset-0 bg-black/55 pointer-events-none"></div>

            <div class="relative z-10 max-w-3xl mx-auto">
                <div class="text-xs font-bold tracking-[0.22em] uppercase text-white/85 mb-3">CRAZYFANS · KOTA TEGAL</div>
                <h1 class="text-3xl sm:text-5xl lg:text-[54px] font-extrabold tracking-tight leading-[1.08] uppercase">
                    Rancang Kaosmu,<br>Kami yang Produksi
                </h1>
                <p class="mt-3 text-sm sm:text-base text-white/85 max-w-xl mx-auto leading-relaxed">
                    Kaos sablon, jaket band, kemeja PDH bordir, polo shirt, bendera kain, dan totebag kanvas.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('desain.index') }}" class="rounded-full bg-white text-[#111111] hover:bg-[#F5F5F5] text-xs sm:text-sm font-bold px-6 py-2.5 transition-colors">Mulai Design Custom</a>
                    <a href="{{ route('produk.index') }}" class="rounded-full border border-white/60 text-white hover:bg-white/10 text-xs sm:text-sm font-semibold px-6 py-2.5 transition-colors">Lihat Katalog</a>
                </div>
            </div>
        </div>

        <div data-hero-slide class="hidden relative w-full min-h-[340px] sm:min-h-[420px] flex items-center justify-center px-8 py-14 text-center overflow-hidden">
            <div class="absolute inset-0 grid grid-cols-3 opacity-40 pointer-events-none">
                <img src="{{ asset('assets/mockups/polo-bordir.jpg') }}" alt="" class="w-full h-full object-cover">
                <img src="{{ asset('assets/mockups/bendera-kain.jpg') }}" alt="" class="w-full h-full object-cover">
                <img src="{{ asset('assets/mockups/totebag-kanvas.jpg') }}" alt="" class="w-full h-full object-cover">
            </div>
            <div class="absolute inset-0 bg-black/55 pointer-events-none"></div>

            <div class="relative z-10 max-w-3xl mx-auto">
                <div class="text-xs font-bold tracking-[0.22em] uppercase text-white/85 mb-3">PRODUKSI TERPANTAU</div>
                <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.08] uppercase">
                    6 Tahap Jelas,<br>Cek Lewat Kode Pesanan
                </h2>
                <p class="mt-3 text-sm sm:text-base text-white/85 max-w-xl mx-auto leading-relaxed">
                    Pantau status Menunggu, Desain, Sablon, Jahit, Finishing, hingga Selesai tanpa menunggu balasan chat.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('lacak') }}" class="rounded-full bg-white text-[#111111] hover:bg-[#F5F5F5] text-xs sm:text-sm font-bold px-6 py-2.5 transition-colors">Lacak Pesanan</a>
                    <a href="{{ route('cara-order') }}" class="rounded-full border border-white/60 text-white hover:bg-white/10 text-xs sm:text-sm font-semibold px-6 py-2.5 transition-colors">Cara Order</a>
                </div>
            </div>
        </div>

        <button type="button" data-hero-prev aria-label="Slide sebelumnya"
                class="hidden sm:flex absolute left-4 top-1/2 -translate-y-1/2 z-20 h-9 w-9 items-center justify-center rounded-full bg-white/95 text-[#111111] shadow-md hover:bg-white cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button type="button" data-hero-next aria-label="Slide berikutnya"
                class="hidden sm:flex absolute right-4 top-1/2 -translate-y-1/2 z-20 h-9 w-9 items-center justify-center rounded-full bg-white/95 text-[#111111] shadow-md hover:bg-white cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>

        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5">
            <button type="button" data-hero-dot aria-label="Slide 1" class="h-2 w-6 rounded-full bg-[#E63946] transition-all cursor-pointer"></button>
            <button type="button" data-hero-dot aria-label="Slide 2" class="h-2 w-2 rounded-full bg-[#D6D3D1] transition-all cursor-pointer"></button>
        </div>
    </div>

    <div class="mt-7 grid md:grid-cols-3 gap-6 px-1">
        <div class="flex items-start gap-3.5">
            <span class="h-10 w-10 rounded-full bg-[#F5F5F5] border border-[#E5E5E5] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-[#111111]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.5 4L3 7l2.5 5 2-1v9a1 1 0 001 1h7a1 1 0 001-1v-9l2 1L21 7l-3.5-3-2.5 1a3 3 0 01-6 0L6.5 4z"/></svg>
            </span>
            <div>
                <h3 class="text-sm font-bold text-[#111111]">Satuan maupun partai besar</h3>
                <p class="mt-0.5 text-xs text-[#525252] leading-relaxed">Layanan custom untuk kaos, jaket band, kemeja PDH bordir, polo, bendera, dan totebag.</p>
            </div>
        </div>
        <div class="flex items-start gap-3.5">
            <span class="h-10 w-10 rounded-full bg-[#F5F5F5] border border-[#E5E5E5] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-[#111111]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </span>
            <div>
                <h3 class="text-sm font-bold text-[#111111]">Desain langsung di browser</h3>
                <p class="mt-0.5 text-xs text-[#525252] leading-relaxed">16 font, clip art, warna bebas, dan unduh hasil dalam format PNG, JPEG, atau WEBP.</p>
            </div>
        </div>
        <div class="flex items-start gap-3.5">
            <span class="h-10 w-10 rounded-full bg-[#F5F5F5] border border-[#E5E5E5] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-[#111111]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </span>
            <div>
                <h3 class="text-sm font-bold text-[#111111]">Progres 6 tahap terpantau</h3>
                <p class="mt-0.5 text-xs text-[#525252] leading-relaxed">Cek status produksi dan sisa tagihan DP/pelunasan kapan saja menggunakan kode CF-xxxx.</p>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
    <div class="flex items-end justify-between gap-4 mb-6">
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#111111]">Produk Berdasarkan Kategori</h2>
        <a href="{{ route('produk.index') }}" class="text-xs sm:text-sm font-semibold text-[#525252] hover:text-[#111111]">Lihat Semua →</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach ($kategoriRingkas as $kat)
            <a href="{{ route('produk.index', ['kategori' => $kat->kategori]) }}" class="group">
                <div class="aspect-square rounded-xl bg-[#F5F5F5] border border-[#EFEFEF] overflow-hidden">
                    <img src="{{ \App\Models\Produk::photoForKategori($kat->kategori) }}" alt="{{ $kat->kategori }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300" loading="lazy">
                </div>
                <div class="mt-2.5 flex items-baseline justify-between gap-2">
                    <span class="text-sm font-semibold text-[#111111] group-hover:underline">{{ $kat->kategori }}</span>
                    <span class="text-xs text-[#737373]">{{ $kat->jumlah }} produk</span>
                </div>
            </a>
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 border-t border-[#EFEFEF]">
    <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#111111] mb-6">Belanja Berdasarkan Warna</h2>
    @php
        $warnaPopuler = [
            ['nama' => 'Hitam Jet', 'hex' => '#14161C'],
            ['nama' => 'Putih Kapas', 'hex' => '#F7F7F5'],
            ['nama' => 'Navy', 'hex' => '#1E2A44'],
            ['nama' => 'Maroon', 'hex' => '#7A1C24'],
            ['nama' => 'Abu Mist', 'hex' => '#6B7280'],
            ['nama' => 'Hijau Botol', 'hex' => '#14532D'],
            ['nama' => 'Krem', 'hex' => '#E8DFD1'],
        ];
    @endphp
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
        @foreach ($warnaPopuler as $w)
            <a href="{{ route('desain.index') }}" class="group rounded-xl border border-[#EFEFEF] bg-white p-2.5 hover:border-[#111111] transition-colors">
                <div class="aspect-[4/3] rounded-lg border border-black/10" style="background-color: {{ $w['hex'] }}"></div>
                <div class="mt-2 text-xs font-semibold text-[#111111] text-center truncate">{{ $w['nama'] }}</div>
            </a>
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 border-t border-[#EFEFEF]">
    <div class="flex items-end justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#111111]">Paling Populer</h2>
            <p class="mt-1 text-xs sm:text-sm text-[#525252]">Harga dasar katalog; harga final dikonfirmasi admin sesuai jumlah dan titik sablon/bordir.</p>
        </div>
        <a href="{{ route('produk.index') }}" class="text-xs sm:text-sm font-semibold text-[#525252] hover:text-[#111111]">Semua Produk →</a>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach ($produk as $item)
            <div class="group flex flex-col">
                <a href="{{ route('produk.show', $item->slug) }}" class="relative aspect-square rounded-xl bg-[#F5F5F5] border border-[#EFEFEF] overflow-hidden block">
                    <img src="{{ $item->mockupPhoto() }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300" loading="lazy">
                    @if ($item->badge)
                        <span class="badge-cf bg-[#DC2626] text-white absolute top-2.5 left-2.5">{{ $item->badge }}</span>
                    @endif
                </a>
                <div class="pt-3 flex flex-col flex-1">
                    <div class="flex flex-wrap gap-1 text-[10px] font-medium text-[#525252] mb-2">
                        <span class="rounded border border-[#E5E5E5] px-1.5 py-0.5">{{ count($item->warna_tersedia ?? []) }} Warna</span>
                        @if ($item->gsm)
                            <span class="rounded border border-[#E5E5E5] px-1.5 py-0.5">{{ $item->gsm }}gsm</span>
                        @endif
                        <span class="rounded border border-[#E5E5E5] px-1.5 py-0.5">{{ $item->kategori }}</span>
                    </div>
                    <h3 class="text-sm font-bold text-[#111111] leading-snug">
                        <a href="{{ route('produk.show', $item->slug) }}" class="hover:underline">{{ $item->nama_produk }}</a>
                    </h3>
                    <p class="mt-1 text-xs text-[#737373] line-clamp-2 flex-1">{{ $item->deskripsi_singkat }}</p>
                    <div class="mt-2.5 flex items-center justify-between gap-2">
                        <span class="text-sm font-bold text-[#111111]">Rp {{ number_format($item->harga_dasar, 0, ',', '.') }}</span>
                        <a href="{{ route('desain.index', ['produk' => $item->slug]) }}" class="text-xs font-semibold text-[#DC2626] hover:underline">Desain →</a>
                    </div>
                </div>
            </div>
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
