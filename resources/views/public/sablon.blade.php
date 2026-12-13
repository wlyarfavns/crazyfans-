@extends('layouts.public')

@section('title', 'Layanan Sablon & Bordir Custom — Crazyfans')

@section('content')
@php
    $cfWaLink = \App\Models\Pengaturan::waUrl('Halo Admin Crazyfans, saya ingin konsultasi gratis mengenai layanan sablon dan bordir.');
    $jenisSablon = [
        [
            'nama' => 'Sablon DTF',
            'sub' => 'Direct Transfer Film',
            'tag' => 'Tanpa Batas Warna',
            'deskripsi' => 'Cocok untuk desain full color, gradasi, dan detail halus pada berbagai jenis kain seperti katun, fleece, hingga kanvas.',
            'keunggulan' => ['Hasil tajam & warna pekat', 'Bisa satuan maupun partai besar', 'Lentur dan tahan dicuci berulang'],
            'gambar' => asset('assets/mockups/kaos-depan.jpg'),
        ],
        [
            'nama' => 'Sablon DTG',
            'sub' => 'Direct to Garment',
            'tag' => 'Tinta Meresap Kain',
            'deskripsi' => 'Tinta langsung disemprotkan ke serat kain sehingga terasa lembut, adem saat dipakai, dan sangat nyaman untuk pemakaian harian.',
            'keunggulan' => ['Permukaan halus menyatu dengan kain', 'Ideal untuk kaos cotton combed', 'Detail ilustrasi & foto sangat rapi'],
            'gambar' => asset('assets/mockups/kaos-oversize.jpg'),
        ],
        [
            'nama' => 'Sablon PNC',
            'sub' => 'Print and Cut',
            'tag' => 'Tegas & Presisi',
            'deskripsi' => 'Menggunakan bahan polyflex cetak yang dipotong presisi mengikuti kontur desain. Cocok untuk logo, nama punggung, dan nomor.',
            'keunggulan' => ['Tampilan solid & kontras tinggi', 'Cocok untuk jersey & seragam event', 'Proses cepat untuk custom satuan'],
            'gambar' => asset('assets/mockups/kaos-lengan-panjang.jpg'),
        ],
        [
            'nama' => 'Sablon Plastisol',
            'sub' => 'Manual Screen Printing',
            'tag' => 'Favorit Distro',
            'deskripsi' => 'Standar sablon manual untuk brand clothing dan komunitas dengan daya rekat sangat kuat, tekstur khas, dan ketahanan jangka panjang.',
            'keunggulan' => ['Sangat awet & tidak mudah retak', 'Ekonomis untuk order lusinan/partai', 'Bisa efek glossy, matte, atau timbul'],
            'gambar' => asset('assets/mockups/jaket-hoodie.jpg'),
        ],
        [
            'nama' => 'Bordir Komputer',
            'sub' => 'Embroidery Machine',
            'tag' => 'Premium & Rapi',
            'deskripsi' => 'Teknik sulam mesin otomatis untuk kemeja PDH, polo shirt, jaket coach, dan topi dengan hasil jahitan padat dan presisi.',
            'keunggulan' => ['Kesan profesional & eksklusif', 'Benang kuat dan tahan lama', 'Presisi tinggi untuk logo perusahaan'],
            'gambar' => asset('assets/mockups/kemeja-pdh.jpg'),
        ],
        [
            'nama' => 'Cetak Bendera Kain',
            'sub' => 'Sublimasi Kain',
            'tag' => 'Full Print',
            'deskripsi' => 'Cetak bendera komunitas, suporter, dan event dengan bahan satin/TC/polyester lengkap dengan jahit neci keliling.',
            'keunggulan' => ['Warna cerah tidak mudah luntur', 'Tersedia berbagai ukuran custom', 'Ringan & kuat untuk indoor/outdoor'],
            'gambar' => asset('assets/mockups/bendera-kain.jpg'),
        ],
    ];
@endphp

<section class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 pb-8">
    <div class="relative rounded-2xl overflow-hidden bg-[#111111] text-white min-h-[280px] sm:min-h-[340px] flex items-center">
        <img src="{{ asset('assets/mockups/kaos-belakang.jpg') }}" alt="Workshop Sablon Crazyfans" class="absolute inset-0 w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-r from-[#111111]/95 via-[#111111]/75 to-transparent"></div>
        <div class="relative z-10 p-8 sm:p-12 lg:p-14 max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#FCA5A5]">Pusat Custom Kaos &amp; Sablon</p>
            <h1 class="mt-3 text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.08]">
                Cocok Untuk Semua Momen Pribadi, Acara, Hingga Kantor.
            </h1>
            <p class="mt-3.5 text-sm sm:text-base text-white/80 leading-relaxed max-w-xl">
                Pilih teknik sablon DTF, DTG, PNC, plastisol, hingga bordir komputer dengan kualitas workshop teruji sejak 2016 di Kota Tegal.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ $cfWaLink }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-6 py-2.5 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    <span>Konsultasi Gratis</span>
                </a>
                <a href="{{ route('desain.index') }}"
                   class="inline-flex items-center rounded-full bg-white text-[#111111] hover:bg-[#F5F5F5] text-sm font-semibold px-6 py-2.5 transition-colors">
                    Mulai Design Custom
                </a>
            </div>
        </div>
    </div>

    <div class="mt-8 grid md:grid-cols-3 gap-6 pb-8 border-b border-[#EFEFEF]">
        <div class="flex items-start gap-3.5">
            <div class="h-10 w-10 rounded-xl bg-[#F5F5F5] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-[#111111]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-xs sm:text-[13px] text-[#525252] leading-relaxed"><strong class="text-[#111111]">Semakin banyak order, harga makin hemat!</strong> Cocok untuk seragam komunitas, event, maupun brand distro.</p>
        </div>
        <div class="flex items-start gap-3.5">
            <div class="h-10 w-10 rounded-xl bg-[#F5F5F5] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-[#111111]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <p class="text-xs sm:text-[13px] text-[#525252] leading-relaxed"><strong class="text-[#111111]">Bisa pakai gambar sendiri, tidak ada batasan warna.</strong> Unggah file JPG/PNG atau desain langsung di browser.</p>
        </div>
        <div class="flex items-start gap-3.5">
            <div class="h-10 w-10 rounded-xl bg-[#F5F5F5] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-[#111111]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-xs sm:text-[13px] text-[#525252] leading-relaxed"><strong class="text-[#111111]">Hasil sablon premium, warna tajam, halus &amp; tahan lama.</strong> Melewati pengecekan QC sebelum pengiriman.</p>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#111111]">Jenis Sablon yang Tersedia</h2>
        <p class="mt-1.5 text-sm text-[#525252]">Pilih teknik cetak atau bordir yang paling pas dengan jenis desain dan kebutuhanmu.</p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($jenisSablon as $item)
            <article class="rounded-2xl border border-[#EAEAEA] bg-white overflow-hidden flex flex-col hover:border-[#111111] transition-colors group">
                <div class="relative aspect-[4/3] bg-[#ECECEC] overflow-hidden">
                    <img src="{{ $item['gambar'] }}" alt="{{ $item['nama'] }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300" loading="lazy">
                    <span class="badge-cf bg-[#111111]/85 text-white absolute top-3 left-3">{{ $item['tag'] }}</span>
                </div>
                <div class="p-5 flex flex-col flex-1">
                    <h3 class="text-lg font-bold text-[#111111]">
                        {{ $item['nama'] }}
                        <span class="block text-xs font-medium text-[#737373] mt-0.5">{{ $item['sub'] }}</span>
                    </h3>
                    <p class="mt-3 text-sm text-[#525252] leading-relaxed">{{ $item['deskripsi'] }}</p>
                    <ul class="mt-4 space-y-1.5 text-xs text-[#404040] flex-1">
                        @foreach ($item['keunggulan'] as $k)
                            <li class="flex items-start gap-2">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span>{{ $k }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-5 pt-4 border-t border-[#EFEFEF] flex items-center gap-2">
                        <a href="{{ route('desain.index') }}" class="btn-dark !min-h-[36px] !py-1.5 !px-3.5 !text-xs flex-1">Buat Desain</a>
                        <a href="{{ route('pesan.create') }}" class="btn-outline !min-h-[36px] !py-1.5 !px-3.5 !text-xs flex-1">Pesan Sekarang</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
