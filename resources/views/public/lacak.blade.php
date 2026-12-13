@extends('layouts.public')

@section('title', 'Lacak Pesanan — Crazyfans')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-12">
    <div class="text-center">
        <h1 class="font-display text-3xl font-bold tracking-tight">Lacak Progres Produksi</h1>
        <p class="mt-2 text-sm text-[#66625B]">Masukkan kode pesanan Anda (contoh: CF-0001) untuk melihat tahap pengerjaan dan sisa tagihan.</p>
    </div>

    <form action="{{ route('lacak') }}" method="GET" class="mt-7 max-w-lg mx-auto flex gap-2.5">
        <input type="text" name="kode" value="{{ $kodeInput }}" placeholder="Contoh: CF-0001" class="input-cf font-semibold uppercase tracking-wide" aria-label="Kode pesanan" required>
        <button type="submit" class="btn-primary shrink-0 px-6">Lacak</button>
    </form>

    @if ($tidakDitemukan)
        <div class="mt-8 card-cf p-8 text-center">
            <p class="font-display font-bold text-base text-[#14161C]">Pesanan tidak ditemukan</p>
            <p class="mt-1.5 text-sm text-[#66625B]">Kode <strong>{{ $kodeInput }}</strong> belum terdaftar. Periksa kembali penulisan kode Anda.</p>
        </div>
    @elseif ($pesanan)
        <div class="mt-8 card-cf p-6 sm:p-8 space-y-7">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#E5E0D8] pb-5">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="rounded-lg bg-[#14161C] text-white font-display font-bold text-xs px-3 py-1.5">{{ $pesanan->kode_pesanan }}</span>
                        <h2 class="font-display text-lg font-bold">{{ $pesanan->nama_disamarkan }}</h2>
                        @if ($pesanan->dibatalkan_pada)
                            <x-status-badge status="batal" />
                        @endif
                    </div>
                    <p class="mt-1.5 text-sm text-[#66625B]">{{ $pesanan->produk->nama_produk }} · {{ $pesanan->jumlah }} pcs</p>
                </div>

                <div class="text-left sm:text-right">
                    <div class="mb-1"><x-status-badge :status="$pesanan->status_pembayaran" /></div>
                    <div class="text-xs text-[#66625B]">Sisa tagihan</div>
                    <div class="font-display font-bold text-lg">Rp {{ number_format($pesanan->sisa_tagihan, 0, ',', '.') }}</div>
                    @php
                        $waLacakUrl = \App\Models\Pengaturan::waUrl('Halo Admin Crazyfans, saya ingin menanyakan progres pesanan ' . $pesanan->kode_pesanan . ' (' . ($pesanan->tahapanSaatIni?->nama_tahapan ?? '-') . ').');
                    @endphp
                    <a href="{{ $waLacakUrl }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center justify-center rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5">Tanya Admin WA</a>
                </div>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-[#66625B] mb-3">Tahap Produksi Saat Ini</h3>
                @php $currentUrutan = $pesanan->tahapanSaatIni?->urutan ?? 0; @endphp
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-2.5">
                    @foreach ($tahapan as $t)
                        @php
                            $isDone = ! $pesanan->dibatalkan_pada && $t->urutan < $currentUrutan;
                            $isActive = ! $pesanan->dibatalkan_pada && $t->urutan === $currentUrutan;
                            $boxClass = $isActive
                                ? 'border-[#E63946] bg-[#FEF2F2] text-[#991B1B]'
                                : ($isDone
                                    ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
                                    : 'border-[#E5E0D8] bg-[#FAF8F5] text-[#66625B]');
                        @endphp
                        <div class="rounded-xl border px-3 py-2.5 {{ $boxClass }}">
                            <div class="text-[11px] font-bold">0{{ $t->urutan }}</div>
                            <div class="text-xs font-semibold mt-0.5">{{ $t->nama_tahapan }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid md:grid-cols-12 gap-6 pt-2 border-t border-[#E5E0D8]">
                <div class="md:col-span-7">
                    <h3 class="font-display font-bold text-sm mb-3">Riwayat Perubahan Tahap</h3>
                    <ol class="space-y-3">
                        @forelse ($pesanan->riwayatTahapan as $r)
                            <li class="flex items-start gap-3 text-sm">
                                <span class="mt-1.5 h-2.5 w-2.5 rounded-full {{ $loop->first ? 'bg-[#E63946]' : 'bg-emerald-500' }} shrink-0"></span>
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap justify-between gap-1">
                                        <span class="font-semibold">{{ $r->tahapan->nama_tahapan }}</span>
                                        <span class="text-xs text-[#66625B]">{{ $r->waktu->format('d M Y · H:i') }}</span>
                                    </div>
                                    @if ($r->catatan)
                                        <p class="text-xs text-[#66625B] mt-0.5">{{ $r->catatan }}</p>
                                    @endif
                                </div>
                            </li>
                        @empty
                            <li class="text-xs text-[#66625B]">Belum ada riwayat perubahan.</li>
                        @endforelse
                    </ol>
                </div>

                <div class="md:col-span-5">
                    <h3 class="font-display font-bold text-sm mb-3">Pratinjau Desain</h3>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach (['depan' => 'Depan', 'belakang' => 'Belakang'] as $tampak => $label)
                            @php $desain = $pesanan->desain->firstWhere('tampak', $tampak); @endphp
                            <div class="rounded-xl border border-[#E5E0D8] bg-[#FAF8F5] p-2.5 text-center">
                                <div class="h-24 flex items-center justify-center bg-white rounded-lg border border-[#E5E0D8] overflow-hidden">
                                    @if ($desain?->berkas_pratinjau)
                                        <img src="{{ Storage::disk('public')->url($desain->berkas_pratinjau) }}" alt="Desain {{ $label }}" class="max-h-full max-w-full object-contain">
                                    @else
                                        <span class="text-[11px] text-[#66625B]">Kosong</span>
                                    @endif
                                </div>
                                <span class="block mt-1.5 text-xs font-medium text-[#57534E]">{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
