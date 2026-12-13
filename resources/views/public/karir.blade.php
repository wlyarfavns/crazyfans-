@extends('layouts.public')

@section('title', 'Karir — Gabung Keluarga Crazyfans')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-5 pb-12">
    @if (session('sukses_lamaran'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800 flex items-start justify-between gap-4">
            <span>{{ session('sukses_lamaran') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 font-bold cursor-pointer">&times;</button>
        </div>
    @endif

    <section class="relative rounded-2xl overflow-hidden bg-[#14161C] text-white min-h-[360px] sm:min-h-[430px] flex items-end">
        <img src="{{ asset('assets/mockups/kemeja-pdh.jpg') }}" alt="Tim Crazyfans" class="absolute inset-0 w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-t from-[#111111]/85 via-[#111111]/40 to-transparent"></div>
        <div class="relative z-10 m-4 sm:m-8 lg:m-10 bg-white text-[#111111] rounded-2xl p-6 sm:p-9 max-w-xl shadow-xl">
            <p class="text-xs font-medium text-[#525252]">Temukan jalur karier ideal Anda.</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                Gabung keluarga Crazyfans.
            </h1>
            <p class="mt-3 text-sm text-[#525252] leading-relaxed">
                Mari kita kembangkan potensi dalam suasana kolaboratif. Dengan bekerja sama, kita dapat saling mendukung dan berbagi ide-ide kreatif untuk produk custom terbaik.
            </p>
            <a href="#posisi-terbuka"
               class="mt-5 inline-flex items-center rounded-xl bg-[#111111] hover:bg-[#262626] text-white text-sm font-semibold overflow-hidden transition-colors">
                <span class="px-5 py-3">Temukan lowongan pekerjaan kami</span>
                <span class="bg-[#FACC15] text-[#111111] px-4 py-3 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </span>
            </a>
        </div>
    </section>

    <section class="py-14 sm:py-16">
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#737373]">Kultur</p>
        <h2 class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight text-[#111111] max-w-2xl">
            Lingkungan kerja kami bertujuan untuk memberikan pengalaman yang luar biasa.
        </h2>

        <div class="mt-8 grid md:grid-cols-3 gap-6">
            @foreach ([
                [
                    'no' => '01',
                    'judul' => 'Kolaborasi Kreatif',
                    'isi' => 'Temukan keseruan bekerja sama selama brainstorming untuk menemukan konsep desain dan produksi kreatif baru.',
                ],
                [
                    'no' => '02',
                    'judul' => 'Pola Pikir Berkembang',
                    'isi' => 'Terus berusaha berkembang untuk belajar dan mau memahami agar menjadi pribadi yang lebih baik dalam segala hal.',
                ],
                [
                    'no' => '03',
                    'judul' => 'Lingkungan Terbuka',
                    'isi' => 'Kami membangun lingkungan kerja yang terbuka dan seimbang untuk bertumbuh bersama dalam membangun karier.',
                ],
            ] as $kultur)
                <div class="rounded-xl border border-[#EAEAEA] border-t-4 border-t-[#FACC15] bg-white p-7 text-center shadow-xs">
                    <div class="h-14 w-14 mx-auto rounded-2xl bg-[#FAFAFA] border border-[#EFEFEF] flex items-center justify-center font-extrabold text-xl text-[#B45309]">
                        {{ $kultur['no'] }}
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-[#111111]">{{ $kultur['judul'] }}</h3>
                    <p class="mt-2 text-sm text-[#525252] leading-relaxed">{{ $kultur['isi'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section id="posisi-terbuka" class="py-10 sm:py-12 border-t border-[#EFEFEF]">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#111111]">Posisi yang Terbuka</h2>
            <p class="mt-1.5 text-sm text-[#525252]">Persiapkan dirimu untuk menjadi bagian dari semua pengalaman menarik dan menyenangkan setiap hari.</p>

            <div class="mt-7 space-y-3.5">
                @forelse ($lowongan as $job)
                    <a href="{{ route('karir.lamar', $job->slug) }}"
                       class="block rounded-xl border border-[#E5E5E5] bg-white px-6 py-5 hover:border-[#111111] hover:shadow-sm transition-all group">
                        <div class="flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-[#737373]">{{ $job->departemen }}</div>
                                <h3 class="mt-1 text-lg font-bold text-[#111111] group-hover:text-[#DC2626] transition-colors">{{ $job->judul }}</h3>
                                <div class="mt-1.5 flex items-center gap-1.5 text-xs text-[#525252]">
                                    <svg class="w-3.5 h-3.5 text-[#EAB308] shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"/></svg>
                                    <span>{{ $job->lokasi }}</span>
                                </div>
                            </div>
                            <span class="shrink-0 inline-flex items-center gap-1.5 text-sm font-semibold text-[#525252] group-hover:text-[#111111]">
                                <span>Lamar</span>
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="rounded-xl border border-[#E5E5E5] bg-[#FAFAFA] p-10 text-center text-sm text-[#525252]">
                        Saat ini belum ada lowongan terbuka. Silakan cek kembali beberapa waktu mendatang.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-12 sm:py-16 border-t border-[#EFEFEF]">
        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#111111] mb-10">Crazyfans adalah sebuah tempat untuk terus berkembang</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
            @foreach ([
                ['judul' => 'Berorientasi pada Pelanggan', 'isi' => 'Menjadi solusi untuk kebutuhan pelanggan dalam penyediaan kualitas kaos dan sablon custom dengan harga bersahabat.'],
                ['judul' => 'Pertumbuhan Karir', 'isi' => 'Membuka kesempatan lebih luas untuk kamu belajar langsung di industri apparel dan berinovasi dalam jangka panjang.'],
                ['judul' => 'Kompensasi Kompetitif', 'isi' => 'Dalam perjalanan tumbuh bersama Crazyfans, setiap kontribusi dihargai dengan tunjangan dan benefit yang kompetitif.'],
                ['judul' => 'Bangun Merek Berkualitas', 'isi' => 'Ikut berkontribusi menghadirkan produksi apparel custom berkualitas tinggi untuk komunitas, event, dan brand lokal.'],
            ] as $b)
                <div class="px-2">
                    <h3 class="text-base font-bold text-[#111111] inline-block border-b-[3px] border-[#FACC15] pb-1">{{ $b['judul'] }}</h3>
                    <p class="mt-3 text-sm text-[#525252] leading-relaxed">{{ $b['isi'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
