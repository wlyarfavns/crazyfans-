@extends('layouts.public')

@section('title', 'Crazyfans — Sablon, Bordir & Produksi Custom Kota Tegal')

@section('content')
<section class="bg-[#F5F5F5] border-b border-[#E5E5E5]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 lg:py-14 grid lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-6 space-y-5">
            <div class="text-xs font-semibold uppercase tracking-[0.14em] text-[#525252]">Workshop Produksi Custom · Kota Tegal · Sejak 2016</div>
            <h1 class="text-4xl sm:text-5xl lg:text-[56px] font-extrabold tracking-tight leading-[1.04] text-[#111111]">
                Rancang Kaosmu,<br>
                <span class="text-[#DC2626]">Kami yang Produksi.</span>
            </h1>
            <p class="text-sm sm:text-base text-[#525252] max-w-lg leading-relaxed">
                Dari kaos sablon, jaket band, kemeja PDH bordir, polo shirt, bendera kain, hingga totebag kanvas. Desain langsung dari browser dan pantau 6 tahap produksi lewat kode pesanan unik.
            </p>
            <div class="flex flex-wrap gap-3 pt-1">
                <a href="{{ route('desain.index') }}" class="btn-primary !px-6 !min-h-[44px]">Buka Studio Desain</a>
                <a href="{{ route('produk.index') }}" class="btn-outline !bg-white !px-6 !min-h-[44px]">Jelajahi Katalog</a>
            </div>
        </div>

        <div class="lg:col-span-6 grid grid-cols-2 gap-3">
            <a href="{{ route('produk.index', ['kategori' => 'Oversize']) }}" class="group relative aspect-square bg-white rounded-md border border-[#E5E5E5] overflow-hidden">
                <img src="{{ asset('assets/mockups/kaos-oversize.jpg') }}" alt="Kaos Oversize" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                <span class="absolute bottom-2.5 left-2.5 bg-[#111111]/85 text-white text-[11px] font-semibold px-2.5 py-1 rounded-sm">Kaos &amp; Oversize</span>
            </a>
            <a href="{{ route('produk.index', ['kategori' => 'Jaket']) }}" class="group relative aspect-square bg-white rounded-md border border-[#E5E5E5] overflow-hidden">
                <img src="{{ asset('assets/mockups/jaket-hoodie.jpg') }}" alt="Jaket Hoodie" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                <span class="absolute bottom-2.5 left-2.5 bg-[#111111]/85 text-white text-[11px] font-semibold px-2.5 py-1 rounded-sm">Jaket &amp; Hoodie</span>
            </a>
            <a href="{{ route('produk.index', ['kategori' => 'Kemeja Bordir']) }}" class="group relative aspect-square bg-white rounded-md border border-[#E5E5E5] overflow-hidden">
                <img src="{{ asset('assets/mockups/kemeja-pdh.jpg') }}" alt="Kemeja PDH Bordir" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                <span class="absolute bottom-2.5 left-2.5 bg-[#111111]/85 text-white text-[11px] font-semibold px-2.5 py-1 rounded-sm">Kemeja PDH Bordir</span>
            </a>
            <a href="{{ route('produk.index', ['kategori' => 'Bendera']) }}" class="group relative aspect-square bg-white rounded-md border border-[#E5E5E5] overflow-hidden">
                <img src="{{ asset('assets/mockups/bendera-kain.jpg') }}" alt="Bendera Kain Custom" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                <span class="absolute bottom-2.5 left-2.5 bg-[#111111]/85 text-white text-[11px] font-semibold px-2.5 py-1 rounded-sm">Bendera Kain</span>
            </a>
        </div>
    </div>
</section>

<div class="bg-[#111111] text-white border-b border-[#262626]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-x-6 gap-y-2 text-xs font-medium tracking-wide">
        <a href="{{ route('produk.index', ['kategori' => 'Kaos']) }}" class="hover:text-[#DC2626] transition-colors">Kaos Sablon</a>
        <a href="{{ route('produk.index', ['kategori' => 'Oversize']) }}" class="hover:text-[#DC2626] transition-colors">Heavyweight Boxy</a>
        <a href="{{ route('produk.index', ['kategori' => 'Jaket']) }}" class="hover:text-[#DC2626] transition-colors">Jaket Band &amp; Hoodie</a>
        <a href="{{ route('produk.index', ['kategori' => 'Kemeja Bordir']) }}" class="hover:text-[#DC2626] transition-colors">Kemeja PDH Bordir</a>
        <a href="{{ route('produk.index', ['kategori' => 'Polo Bordir']) }}" class="hover:text-[#DC2626] transition-colors">Polo Bordir</a>
        <a href="{{ route('produk.index', ['kategori' => 'Bendera']) }}" class="hover:text-[#DC2626] transition-colors">Bendera Kain</a>
        <a href="{{ route('produk.index', ['kategori' => 'Aksesori']) }}" class="hover:text-[#DC2626] transition-colors">Totebag Kanvas</a>
    </div>
</div>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-12 border-b border-[#E5E5E5]">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-7">
        <div>
            <h2 class="text-2xl font-bold tracking-tight">Kategori Lengkap</h2>
            <p class="mt-1 text-sm text-[#525252]">Satu workshop untuk kebutuhan komunitas, acara, band, hingga seragam kerja.</p>
        </div>
        <a href="{{ route('produk.index') }}" class="text-sm font-semibold text-[#111111] hover:text-[#DC2626]">Semua Katalog →</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach ($kategoriRingkas as $kat)
            <a href="{{ route('produk.index', ['kategori' => $kat->kategori]) }}" class="group">
                <div class="aspect-square bg-[#F5F5F5] rounded-md border border-[#E5E5E5] overflow-hidden">
                    <img src="{{ \App\Models\Produk::photoForKategori($kat->kategori) }}" alt="{{ $kat->kategori }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300" loading="lazy">
                </div>
                <div class="mt-2.5 flex items-baseline justify-between gap-2">
                    <span class="font-semibold text-sm text-[#111111] group-hover:text-[#DC2626] transition-colors">{{ $kat->kategori }}</span>
                    <span class="text-xs text-[#737373]">{{ $kat->jumlah }} item</span>
                </div>
            </a>
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-14">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-7">
        <div>
            <h2 class="text-2xl font-bold tracking-tight">Produk Pilihan</h2>
            <p class="mt-1 text-sm text-[#525252]">Estimasi harga dasar katalog; harga final dikonfirmasi admin sesuai jumlah dan titik sablon/bordir.</p>
        </div>
        <a href="{{ route('produk.index') }}" class="btn-outline !min-h-[36px] !py-1.5 !px-3.5 !text-xs">Lihat Semua Produk</a>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach ($produk as $item)
            <div class="flex flex-col border border-[#E5E5E5] rounded-md overflow-hidden bg-white hover:border-[#111111] transition-colors">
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
                    <h3 class="mt-1.5 font-bold text-sm text-[#111111]">{{ $item->nama_produk }}</h3>
                    <div class="mt-2 flex items-center gap-1">
                        @foreach (array_slice($item->warna_tersedia ?? [], 0, 6) as $w)
                            <span class="h-3 w-3 rounded-full border border-black/15" style="background-color: {{ $w['hex'] }}" title="{{ $w['nama'] }}"></span>
                        @endforeach
                    </div>
                    <div class="mt-auto pt-4 flex items-center justify-between gap-2 border-t border-[#E5E5E5] mt-3">
                        <span class="font-bold text-sm text-[#111111]">Rp {{ number_format($item->harga_dasar, 0, ',', '.') }}</span>
                        <div class="flex gap-1.5">
                            <a href="{{ route('produk.show', $item->slug) }}" class="btn-outline !min-h-[30px] !py-1 !px-2.5 !text-[11px]">Detail</a>
                            <a href="{{ route('desain.index', ['produk' => $item->slug]) }}" class="btn-primary !min-h-[30px] !py-1 !px-2.5 !text-[11px]">Desain</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="bg-[#F5F5F5] border-t border-b border-[#E5E5E5] py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-2 gap-8">
        <div class="bg-white border border-[#E5E5E5] rounded-md p-7 flex flex-col justify-between gap-6">
            <div>
                <div class="text-xs font-semibold text-[#DC2626] uppercase tracking-wider">Editor 2D Langsung</div>
                <h2 class="mt-2 text-2xl font-bold tracking-tight">Rancang Sendiri &amp; Unduh Hasilnya</h2>
                <p class="mt-2 text-sm text-[#525252] leading-relaxed">
                    Pilih model produk (kaos, hoodie, jaket coach, kemeja PDH, polo, bendera, totebag), ganti warna kain bebas, tambah 16 pilihan font &amp; clip art, lalu unduh dalam format PNG, JPEG, atau WEBP.
                </p>
            </div>
            <div>
                <a href="{{ route('desain.index') }}" class="btn-dark">Mulai Desain Sekarang →</a>
            </div>
        </div>
        <div class="bg-white border border-[#E5E5E5] rounded-md p-7 flex flex-col justify-between gap-6">
            <div>
                <div class="text-xs font-semibold text-[#111111] uppercase tracking-wider">Transparan &amp; Terpantau</div>
                <h2 class="mt-2 text-2xl font-bold tracking-tight">Lacak Progres dengan Kode Pesanan</h2>
                <p class="mt-2 text-sm text-[#525252] leading-relaxed">
                    Setiap pesanan web maupun WhatsApp mendapatkan kode unik (mis. CF-0001). Riwayat pembayaran DP hingga pelunasan dan 6 tahap pengerjaan tampil kapan saja tanpa menunggu balasan chat.
                </p>
            </div>
            <div>
                <a href="{{ route('lacak') }}" class="btn-outline">Cek Status Pesanan →</a>
            </div>
        </div>
    </div>
</section>

<section class="bg-[#111111] text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">6 Tahap Pengerjaan Terpantau</h2>
                <p class="mt-1 text-sm text-[#A3A3A3]">Waktu setiap perubahan tahap dicatat otomatis di sistem.</p>
            </div>
            <a href="{{ route('cara-order') }}" class="text-sm font-semibold text-white underline">Pelajari Cara Order →</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach ($tahapan as $t)
                <div class="rounded-md border {{ $t->urutan === 3 ? 'border-[#DC2626] bg-[#DC2626]/15' : 'border-white/15 bg-white/5' }} p-4">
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
