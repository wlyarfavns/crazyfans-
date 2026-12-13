@extends('layouts.admin')

@section('title', 'Dashboard Produksi — Admin Crazyfans')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight">Dashboard Produksi</h1>
        <p class="mt-1 text-sm text-[#66625B]">Ringkasan jumlah pesanan aktif per tahap, status pembayaran, dan akses cepat modul.</p>
    </div>
    <span class="rounded-full bg-[#FEF3C7] border border-[#FDE68A] px-3.5 py-1.5 text-xs font-semibold text-[#92400E]">
        {{ now()->translatedFormat('d M Y') }}
    </span>
</div>

<section class="grid sm:grid-cols-3 gap-4 mb-7">
    <div class="rounded-lg bg-[#DC2626] text-white p-5">
        <div class="text-xs font-medium text-white/85">Pesanan Aktif</div>
        <div class="mt-2 text-3xl font-bold">{{ $totalAktif }}</div>
        <a href="{{ route('admin.pesanan.index') }}" class="mt-3 inline-block text-xs font-semibold underline">Kelola Pesanan →</a>
    </div>
    <div class="card-cf p-5">
        <div class="text-xs font-medium text-[#525252]">Data Pelanggan</div>
        <div class="mt-2 text-3xl font-bold text-[#111111]">{{ $totalPelanggan }}</div>
        <a href="{{ route('admin.pelanggan.index') }}" class="mt-3 inline-block text-xs font-semibold text-[#DC2626] hover:underline">Lihat Pelanggan →</a>
    </div>
    <div class="card-cf p-5">
        <div class="text-xs font-medium text-[#525252]">Produk Aktif</div>
        <div class="mt-2 text-3xl font-bold text-[#111111]">{{ $totalProduk }}</div>
        <a href="{{ route('admin.pengaturan.index') }}" class="mt-3 inline-block text-xs font-semibold text-[#DC2626] hover:underline">Atur Katalog →</a>
    </div>
</section>

<section class="mb-7">
    <h2 class="text-xs font-semibold uppercase tracking-wider text-[#66625B] mb-3">Pesanan per Tahap Produksi</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @foreach ($jumlahPerTahap as $item)
            <a href="{{ route('admin.pesanan.index', ['tahap' => $item['id']]) }}"
               class="card-cf p-4 hover:border-[#14161C] transition-colors {{ $item['urutan'] === 3 ? '!border-[#E63946]' : ($item['urutan'] === 6 ? '!border-emerald-300' : '') }}">
                <div class="text-xs font-medium text-[#66625B]">{{ $item['nama'] }}</div>
                <div class="mt-2 font-display text-3xl font-bold {{ $item['urutan'] === 3 ? 'text-[#E63946]' : ($item['urutan'] === 6 ? 'text-emerald-700' : 'text-[#14161C]') }}">
                    {{ $item['jumlah'] }}
                </div>
            </a>
        @endforeach
    </div>
</section>

<section class="mb-7">
    <h2 class="text-xs font-semibold uppercase tracking-wider text-[#66625B] mb-3">Kontrol Cepat</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <a href="{{ route('admin.pesanan.create') }}" class="card-cf p-4 hover:border-[#14161C] transition-colors">
            <div class="font-display font-bold text-sm">+ Pesanan WhatsApp</div>
            <div class="mt-1 text-xs text-[#66625B]">Input order masuk dari chat WA</div>
        </a>
        <a href="{{ route('admin.pelanggan.index') }}" class="card-cf p-4 hover:border-[#14161C] transition-colors">
            <div class="font-display font-bold text-sm">Data Pelanggan</div>
            <div class="mt-1 text-xs text-[#66625B]">Cari dan perbarui kontak</div>
        </a>
        <a href="{{ route('admin.pengetahuan.index') }}" class="card-cf p-4 hover:border-[#14161C] transition-colors">
            <div class="font-display font-bold text-sm">Basis Pengetahuan</div>
            <div class="mt-1 text-xs text-[#66625B]">Kelola FAQ &amp; indeks RAG</div>
        </a>
        <a href="{{ route('admin.log-chat.index') }}" class="card-cf p-4 hover:border-[#14161C] transition-colors">
            <div class="font-display font-bold text-sm">Log Chatbot</div>
            <div class="mt-1 text-xs text-[#66625B]">Pantau pertanyaan pelanggan</div>
        </a>
    </div>
</section>

<div class="grid lg:grid-cols-12 gap-5 items-start">
    <section class="lg:col-span-4 card-cf p-5">
        <h2 class="font-display font-bold text-base mb-4">Status Pembayaran</h2>
        @php
            $bars = [
                ['label' => 'Belum Bayar', 'count' => $pembayaranCounts['belum_bayar'], 'color' => 'bg-stone-400'],
                ['label' => 'DP', 'count' => $pembayaranCounts['dp'], 'color' => 'bg-amber-500'],
                ['label' => 'Lunas', 'count' => $pembayaranCounts['lunas'], 'color' => 'bg-emerald-600'],
            ];
            $denom = max(1, $totalAktif);
        @endphp
        <div class="space-y-4">
            @foreach ($bars as $bar)
                @php $pct = (int) round(($bar['count'] / $denom) * 100); @endphp
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span>{{ $bar['label'] }}</span>
                        <span class="text-[#66625B]">{{ $bar['count'] }} pesanan ({{ $pct }}%)</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-[#EFECE6] overflow-hidden">
                        <div class="h-full rounded-full {{ $bar['color'] }}" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="lg:col-span-8 card-cf p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display font-bold text-base">Pesanan Terbaru</h2>
            <a href="{{ route('admin.pesanan.index') }}" class="text-xs font-semibold text-[#E63946] hover:underline">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-[#E5E0D8] text-xs font-semibold text-[#66625B]">
                        <th class="pb-2.5 pr-3">Kode</th>
                        <th class="pb-2.5 pr-3">Pelanggan</th>
                        <th class="pb-2.5 pr-3">Pembayaran</th>
                        <th class="pb-2.5 pr-3">Tahap</th>
                        <th class="pb-2.5 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E0D8]">
                    @forelse ($pesananTerbaru as $p)
                        <tr class="hover:bg-[#FAF8F5]">
                            <td class="py-3 pr-3 font-display font-bold text-xs">
                                <a href="{{ route('admin.pesanan.show', $p) }}" class="text-[#E63946] hover:underline">{{ $p->kode_pesanan }}</a>
                            </td>
                            <td class="py-3 pr-3 font-medium">{{ $p->pelanggan->nama }}</td>
                            <td class="py-3 pr-3">
                                @if ($p->dibatalkan_pada)
                                    <x-status-badge status="batal" />
                                @else
                                    <x-status-badge :status="$p->status_pembayaran" />
                                @endif
                            </td>
                            <td class="py-3 pr-3 text-xs font-medium text-[#57534E]">{{ $p->tahapanSaatIni?->nama_tahapan ?? '-' }}</td>
                            <td class="py-3 text-right font-semibold text-xs">Rp {{ number_format($p->total_tagihan, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-xs text-[#66625B]">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
