@extends('layouts.admin')

@section('title', 'Detail ' . $pesanan->kode_pesanan . ' — Admin Crazyfans')

@section('content')
<div class="flex flex-wrap items-start justify-between gap-4 mb-6">
    <div>
        <a href="{{ route('admin.pesanan.index') }}" class="text-sm font-medium text-[#66625B] hover:text-[#14161C]">← Daftar Pesanan</a>
        <div class="mt-2 flex flex-wrap items-center gap-2.5">
            <h1 class="font-display text-2xl sm:text-3xl font-bold">{{ $pesanan->kode_pesanan }}</h1>
            <x-status-badge :status="$pesanan->sumber_pesanan" />
            @if ($pesanan->dibatalkan_pada)
                <x-status-badge status="batal" />
            @else
                <x-status-badge :status="$pesanan->status_pembayaran" />
            @endif
        </div>
        <p class="mt-1 text-xs text-[#66625B]">Masuk pada {{ $pesanan->created_at->format('d M Y · H:i') }}</p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        @php
            $waPelangganUrl = \App\Models\Pengaturan::waCustomerUrl(
                $pesanan->pelanggan->nomor_telepon,
                'Halo ' . $pesanan->pelanggan->nama . ', update pesanan ' . $pesanan->kode_pesanan . ' (' . $pesanan->produk->nama_produk . '): tahap saat ini ' . ($pesanan->tahapanSaatIni?->nama_tahapan ?? '-') . ', sisa tagihan Rp ' . number_format($pesanan->sisa_tagihan, 0, ',', '.') . '. Cek progres di ' . route('lacak', $pesanan->kode_pesanan)
            );
        @endphp
        <a href="{{ $waPelangganUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3.5 min-h-[38px]">Chat Pelanggan WA</a>
        @if (! $pesanan->dibatalkan_pada)
            <form action="{{ route('admin.pesanan.batalkan', $pesanan) }}" method="POST" onsubmit="return confirm('Batalkan pesanan {{ $pesanan->kode_pesanan }}? Pesanan akan ditandai batal dan tidak dihitung di dashboard aktif.');">
                @csrf
                <button type="submit" class="btn-outline !text-[#DC2626] hover:!border-[#DC2626] !min-h-[38px] !py-1.5 !text-xs">Batalkan Pesanan</button>
            </form>
        @endif
    </div>
</div>

@if (! $pesanan->dibatalkan_pada && $pesanan->tahapanSaatIni?->urutan === 6 && $pesanan->status_pembayaran !== 'lunas')
    <div class="mb-5 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-900">
        Pengingat: Pesanan sudah di tahap Selesai tetapi belum lunas. Segera catat pelunasan.
    </div>
@endif

<div class="grid lg:grid-cols-12 gap-5 items-start">
    <div class="lg:col-span-5 space-y-5">
        <section class="card-cf p-5 space-y-3 text-sm">
            <h2 class="font-display font-bold text-base">Data Pelanggan &amp; Pesanan</h2>
            <div class="space-y-1.5">
                <div><span class="text-[#66625B]">Nama:</span> <strong>{{ $pesanan->pelanggan->nama }}</strong></div>
                <div><span class="text-[#66625B]">WhatsApp:</span> <strong>{{ $pesanan->pelanggan->nomor_telepon }}</strong></div>
                <div><span class="text-[#66625B]">Produk:</span> <strong>{{ $pesanan->produk->nama_produk }}</strong> ({{ $pesanan->jumlah }} pcs)</div>
                <div>
                    <span class="text-[#66625B]">Ukuran:</span>
                    @foreach ($pesanan->ukuran ?? [] as $u => $qty)
                        <span class="inline-block rounded bg-[#F3EFE9] px-1.5 py-0.5 text-xs font-semibold mr-1">{{ $u }}: {{ $qty }}</span>
                    @endforeach
                </div>
                <div><span class="text-[#66625B]">Catatan:</span> {{ $pesanan->catatan ?: '-' }}</div>
            </div>

            @if (! $pesanan->dibatalkan_pada)
                <form action="{{ route('admin.pesanan.update', $pesanan) }}" method="POST" class="pt-4 mt-4 border-t border-[#E5E0D8] space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="total_tagihan" class="block text-xs font-semibold text-[#44403C] mb-1">Sesuaikan Total Tagihan (Rp)</label>
                        <input id="total_tagihan" name="total_tagihan" type="number" min="0" value="{{ $pesanan->total_tagihan }}" class="input-cf !min-h-[40px]">
                    </div>
                    <div>
                        <label for="catatan_edit" class="block text-xs font-semibold text-[#44403C] mb-1">Catatan</label>
                        <textarea id="catatan_edit" name="catatan" rows="2" class="input-cf !text-xs">{{ $pesanan->catatan }}</textarea>
                    </div>
                    <button type="submit" class="btn-dark !py-2 !text-xs w-full">Simpan Perubahan Data</button>
                </form>
            @endif
        </section>

        <section class="card-cf p-5">
            <h2 class="font-display font-bold text-base mb-3">Pratinjau Desain</h2>
            <div class="grid grid-cols-2 gap-3">
                @foreach (['depan' => 'Depan', 'belakang' => 'Belakang'] as $tampak => $label)
                    @php $desain = $pesanan->desain->firstWhere('tampak', $tampak); @endphp
                    <div class="rounded-xl border border-[#E5E0D8] bg-[#FAF8F5] p-2.5 text-center">
                        <div class="h-32 flex items-center justify-center bg-white rounded-lg border border-[#E5E0D8] overflow-hidden">
                            @if ($desain?->berkas_pratinjau)
                                <img src="{{ Storage::disk('public')->url($desain->berkas_pratinjau) }}" alt="Desain {{ $label }}" class="max-h-full max-w-full object-contain">
                            @else
                                <span class="text-xs text-[#66625B]">Kosong</span>
                            @endif
                        </div>
                        <div class="mt-2 flex items-center justify-between text-xs px-1">
                            <span class="font-semibold">{{ $label }}</span>
                            @if ($desain?->berkas_pratinjau)
                                <a href="{{ Storage::disk('public')->url($desain->berkas_pratinjau) }}" download class="text-[#E63946] font-semibold hover:underline">Unduh</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <div class="lg:col-span-7 space-y-5">
        <section class="card-cf p-5">
            <h2 class="font-display font-bold text-base mb-4">Pembayaran</h2>
            <div class="grid grid-cols-3 gap-3 mb-5">
                <div class="rounded-xl bg-[#F3EFE9] p-3.5">
                    <div class="text-[11px] font-semibold text-[#66625B]">Total Tagihan</div>
                    <div class="mt-1 font-display font-bold text-base">Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</div>
                </div>
                <div class="rounded-xl bg-emerald-50 p-3.5">
                    <div class="text-[11px] font-semibold text-emerald-700">Total Masuk</div>
                    <div class="mt-1 font-display font-bold text-base text-emerald-800">Rp {{ number_format($pesanan->total_masuk, 0, ',', '.') }}</div>
                </div>
                <div class="rounded-xl bg-amber-50 p-3.5">
                    <div class="text-[11px] font-semibold text-amber-800">Sisa Tagihan</div>
                    <div class="mt-1 font-display font-bold text-base text-amber-900">Rp {{ number_format($pesanan->sisa_tagihan, 0, ',', '.') }}</div>
                </div>
            </div>

            @if (! $pesanan->dibatalkan_pada && $pesanan->sisa_tagihan > 0)
                <form action="{{ route('admin.pesanan.pembayaran', $pesanan) }}" method="POST" class="rounded-xl border border-[#E5E0D8] bg-[#FAF8F5] p-4 mb-5 grid sm:grid-cols-2 gap-3">
                    @csrf
                    <div>
                        <label for="jenis" class="block text-xs font-semibold text-[#44403C] mb-1">Jenis Pembayaran</label>
                        <select id="jenis" name="jenis" class="input-cf !min-h-[40px] !text-sm">
                            <option value="dp">DP</option>
                            <option value="pelunasan">Pelunasan</option>
                        </select>
                    </div>
                    <div>
                        <label for="jumlah_bayar" class="block text-xs font-semibold text-[#44403C] mb-1">Nominal (maks Rp {{ number_format($pesanan->sisa_tagihan, 0, ',', '.') }})</label>
                        <input id="jumlah_bayar" name="jumlah" type="number" min="1" max="{{ $pesanan->sisa_tagihan }}" value="{{ $pesanan->status_pembayaran === 'belum_bayar' ? (int) ceil($pesanan->sisa_tagihan / 2) : $pesanan->sisa_tagihan }}" required class="input-cf !min-h-[40px]">
                    </div>
                    <div>
                        <label for="tanggal" class="block text-xs font-semibold text-[#44403C] mb-1">Tanggal</label>
                        <input id="tanggal" name="tanggal" type="date" value="{{ now()->toDateString() }}" required class="input-cf !min-h-[40px]">
                    </div>
                    <div>
                        <label for="catatan_bayar" class="block text-xs font-semibold text-[#44403C] mb-1">Catatan (opsional)</label>
                        <input id="catatan_bayar" name="catatan" type="text" class="input-cf !min-h-[40px]" placeholder="Transfer bank / tunai">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="btn-primary w-full">Catat Pembayaran</button>
                    </div>
                </form>
            @endif

            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#66625B] mb-2">Riwayat Pembayaran</h3>
            <div class="divide-y divide-[#E5E0D8] text-sm">
                @forelse ($pesanan->pembayaran as $b)
                    <div class="py-2.5 flex items-center justify-between gap-2">
                        <div>
                            <x-status-badge :status="$b->jenis === 'pelunasan' ? 'lunas' : 'dp'" />
                            <span class="ml-2 text-xs text-[#66625B]">{{ $b->tanggal->format('d M Y') }}@if($b->catatan) · {{ $b->catatan }}@endif</span>
                        </div>
                        <span class="font-display font-bold text-sm">Rp {{ number_format($b->jumlah, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <p class="py-3 text-xs text-[#66625B]">Belum ada pembayaran tercatat.</p>
                @endforelse
            </div>
        </section>

        <section class="card-cf p-5">
            <h2 class="font-display font-bold text-base mb-4">Pembaruan Tahap Produksi</h2>
            @php $currentUrutan = $pesanan->tahapanSaatIni?->urutan ?? 0; @endphp
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                @foreach ($stageStatus as $s)
                    @php
                        $t = $s['model'];
                        $isDone = $t->urutan < $currentUrutan;
                        $isActive = $t->urutan === $currentUrutan;
                    @endphp
                    <form action="{{ route('admin.pesanan.tahap', $pesanan) }}" method="POST">
                        @csrf
                        <input type="hidden" name="id_tahapan" value="{{ $t->id }}">
                        <button type="submit" @disabled(! $s['allowed'])
                                title="{{ $s['reason'] ?? 'Pindahkan ke tahap ' . $t->nama_tahapan }}"
                                class="w-full text-left rounded-xl border p-3 transition-colors {{ $isActive ? 'border-[#E63946] bg-[#FEF2F2] text-[#991B1B]' : ($isDone ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-[#E5E0D8] bg-[#FAF8F5] text-[#44403C]') }} {{ $s['allowed'] ? 'hover:border-[#14161C] cursor-pointer' : 'opacity-65 cursor-not-allowed' }}">
                            <div class="text-[11px] font-bold">0{{ $t->urutan }}. {{ $t->nama_tahapan }}</div>
                            <div class="text-[10px] mt-1 opacity-80">
                                @if ($isActive)
                                    Tahap saat ini
                                @elseif ($s['allowed'])
                                    Klik untuk pindah
                                @else
                                    {{ $s['reason'] }}
                                @endif
                            </div>
                        </button>
                    </form>
                @endforeach
            </div>

            <div class="mt-5 pt-4 border-t border-[#E5E0D8]">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-[#66625B] mb-2">Riwayat Tahapan</h3>
                <ol class="space-y-2 text-xs">
                    @foreach ($pesanan->riwayatTahapan as $r)
                        <li class="flex justify-between gap-2">
                            <span><strong>{{ $r->tahapan->nama_tahapan }}</strong>@if($r->catatan) — {{ $r->catatan }}@endif</span>
                            <span class="text-[#66625B] shrink-0">{{ $r->waktu->format('d M Y · H:i') }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    </div>
</div>
@endsection
