@extends('layouts.public')

@section('title', 'FAQ — Crazyfans')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-12">
    <nav class="text-xs text-[#737373] mb-3" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-[#111111]">Beranda</a>
        <span class="mx-1.5">/</span>
        <span class="text-[#111111] font-medium">FAQ</span>
    </nav>

    <h1 class="text-3xl font-bold tracking-tight">Pertanyaan yang Sering Diajukan</h1>
    <p class="mt-1.5 text-sm text-[#525252]">Seluruh informasi diambil langsung dari basis pengetahuan resmi yang dikelola admin Crazyfans.</p>

    <form action="{{ route('faq') }}" method="GET" class="mt-6 flex gap-2">
        @if ($kategori !== '' && $kategori !== 'Semua')
            <input type="hidden" name="kategori" value="{{ $kategori }}">
        @endif
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari topik harga, DP, bahan, atau desain..." class="input-cf">
        <button type="submit" class="btn-dark shrink-0">Cari</button>
    </form>

    <div class="mt-4 flex flex-wrap gap-2">
        @foreach ($daftarKategori as $kat)
            @php $active = ($kategori === '' && $kat === 'Semua') || $kategori === $kat; @endphp
            <a href="{{ $kat === 'Semua' ? route('faq', array_filter(['q' => $q])) : route('faq', array_filter(['kategori' => $kat, 'q' => $q])) }}"
               class="px-3 py-1.5 rounded-md text-xs font-semibold border transition-colors {{ $active ? 'bg-[#111111] text-white border-[#111111]' : 'bg-white text-[#404040] border-[#E5E5E5] hover:border-[#111111]' }}">
                {{ $kat }}
            </a>
        @endforeach
    </div>

    <div class="mt-8 space-y-8">
        @forelse ($dokumen as $kat => $items)
            <section>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-[#DC2626] mb-3">{{ $kat }}</h2>
                <div class="divide-y divide-[#E5E5E5] border-t border-b border-[#E5E5E5]">
                    @foreach ($items as $row)
                        <details class="py-4 group">
                            <summary class="font-semibold text-sm sm:text-base cursor-pointer flex items-center justify-between gap-4 list-none">
                                <span>{{ $row->judul }}</span>
                                <span class="text-[#737373] group-open:rotate-45 transition-transform text-lg leading-none">+</span>
                            </summary>
                            <p class="mt-2.5 text-sm text-[#525252] leading-relaxed whitespace-pre-line">{{ $row->isi }}</p>
                        </details>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="border border-[#E5E5E5] rounded-md p-10 text-center text-sm text-[#525252]">Tidak ada informasi FAQ yang cocok dengan filter tersebut.</div>
        @endforelse
    </div>
</div>
@endsection
