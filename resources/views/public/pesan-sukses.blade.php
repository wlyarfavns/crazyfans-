@extends('layouts.public')

@section('title', 'Pesanan Tersimpan — Crazyfans')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
    <x-order-steps :active="5" />
    <div class="card-cf p-8 text-center">
        <div class="mx-auto h-12 w-12 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h1 class="mt-4 font-display text-2xl font-bold">Pesanan Berhasil Disimpan</h1>
        <p class="mt-2 text-sm text-[#57534E]">Simpan kode pesanan di bawah ini untuk memantau progres produksi dan pembayaran Anda.</p>

        <div class="mt-6 rounded-2xl bg-[#FAF8F5] border border-[#E5E0D8] p-5">
            <div class="text-xs font-semibold uppercase tracking-wider text-[#66625B]">Kode Pesanan</div>
            <div id="cf-order-code" class="mt-1 font-display text-4xl font-bold tracking-wide text-[#14161C]">{{ $pesanan->kode_pesanan }}</div>
            <button type="button" onclick="navigator.clipboard.writeText('{{ $pesanan->kode_pesanan }}'); this.textContent='Kode Disalin';" class="mt-3 btn-outline !min-h-[36px] !py-1.5 !px-3.5 !text-xs">
                Salin Kode
            </button>
        </div>

        <div class="mt-6 text-left text-sm space-y-2 border-t border-b border-[#E5E0D8] py-4">
            <div class="flex justify-between"><span class="text-[#66625B]">Produk</span><span class="font-semibold">{{ $pesanan->produk->nama_produk }}</span></div>
            <div class="flex justify-between"><span class="text-[#66625B]">Jumlah</span><span class="font-semibold">{{ $pesanan->jumlah }} pcs</span></div>
            <div class="flex justify-between"><span class="text-[#66625B]">Estimasi Tagihan</span><span class="font-semibold">Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</span></div>
            <div class="flex justify-between"><span class="text-[#66625B]">Status Pembayaran</span><x-status-badge :status="$pesanan->status_pembayaran" /></div>
        </div>

        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="{{ route('lacak', $pesanan->kode_pesanan) }}" class="btn-dark">Lacak Pesanan</a>
            <a href="{{ $waLink }}?text={{ $pesanWa }}" target="_blank" rel="noopener noreferrer" class="btn-primary">Konfirmasi via WhatsApp</a>
        </div>
    </div>
</div>
@endsection
