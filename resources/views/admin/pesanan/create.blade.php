@extends('layouts.admin')

@section('title', 'Tambah Pesanan WhatsApp — Admin Crazyfans')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.pesanan.index') }}" class="text-sm font-medium text-[#66625B] hover:text-[#14161C]">← Kembali ke Daftar Pesanan</a>
    <h1 class="mt-2 font-display text-2xl font-bold">Tambah Pesanan WhatsApp</h1>
    <p class="mt-1 text-sm text-[#66625B]">Pesanan ini akan ditandai dengan sumber <strong>WhatsApp</strong> dan otomatis mendapat kode CF-xxxx.</p>
</div>

<form action="{{ route('admin.pesanan.store') }}" method="POST" class="card-cf p-6 max-w-3xl space-y-5">
    @csrf
    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label for="nama" class="block text-xs font-semibold text-[#44403C] mb-1.5">Nama Pelanggan</label>
            <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required class="input-cf">
        </div>
        <div>
            <label for="nomor_telepon" class="block text-xs font-semibold text-[#44403C] mb-1.5">Nomor WhatsApp</label>
            <input id="nomor_telepon" name="nomor_telepon" type="text" value="{{ old('nomor_telepon') }}" required class="input-cf">
        </div>
    </div>

    <div class="grid sm:grid-cols-3 gap-4">
        <div class="sm:col-span-2">
            <label for="id_produk" class="block text-xs font-semibold text-[#44403C] mb-1.5">Produk</label>
            <select id="id_produk" name="id_produk" required class="input-cf">
                @foreach ($produkList as $p)
                    <option value="{{ $p->id }}" @selected((int) old('id_produk') === $p->id)>{{ $p->nama_produk }} (Rp {{ number_format($p->harga_dasar, 0, ',', '.') }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="jumlah" class="block text-xs font-semibold text-[#44403C] mb-1.5">Jumlah (pcs)</label>
            <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', 10) }}" required class="input-cf">
        </div>
    </div>

    <div>
        <span class="block text-xs font-semibold text-[#44403C] mb-2">Rincian Ukuran (total harus sama dengan jumlah)</span>
        <div class="grid grid-cols-3 sm:grid-cols-6 gap-2.5">
            @foreach (['S','M','L','XL','XXL','3XL'] as $u)
                <div class="rounded-xl border border-[#E5E0D8] bg-[#FAF8F5] p-2 text-center">
                    <label for="ukuran_{{ $u }}" class="block text-xs font-bold mb-1">{{ $u }}</label>
                    <input id="ukuran_{{ $u }}" name="ukuran[{{ $u }}]" type="number" min="0" value="{{ old('ukuran.' . $u, $u === 'L' ? 10 : 0) }}" class="w-full rounded-lg border border-[#E5E0D8] bg-white px-2 py-1 text-center text-sm">
                </div>
            @endforeach
        </div>
    </div>

    <div>
        <label for="total_tagihan" class="block text-xs font-semibold text-[#44403C] mb-1.5">Total Tagihan (kosongkan untuk hitung otomatis)</label>
        <input id="total_tagihan" name="total_tagihan" type="number" min="0" value="{{ old('total_tagihan') }}" class="input-cf" placeholder="Opsional">
    </div>

    <div>
        <label for="catatan" class="block text-xs font-semibold text-[#44403C] mb-1.5">Catatan</label>
        <textarea id="catatan" name="catatan" rows="3" class="input-cf">{{ old('catatan') }}</textarea>
    </div>

    <div class="flex justify-end gap-3 pt-2">
        <a href="{{ route('admin.pesanan.index') }}" class="btn-outline">Batal</a>
        <button type="submit" class="btn-primary">Simpan Pesanan</button>
    </div>
</form>
@endsection
