@extends('layouts.public')

@section('title', 'Formulir Pemesanan Kaos — Crazyfans')

@section('content')
@php
    $hasEditor = $editorDesain->isNotEmpty();
    $defaultSumber = old('sumber_desain', request('sumber_desain', $hasEditor ? 'editor' : 'unggah'));
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
    <x-order-steps :active="4" />
    <h1 class="font-display text-3xl font-bold tracking-tight">Formulir Pemesanan Kaos</h1>
    <p class="mt-2 text-sm text-[#66625B]">Pesanan langsung tersimpan di sistem dengan kode pelacakan unik sebelum konfirmasi WhatsApp.</p>

    @if ($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="cf-order-form" action="{{ route('pesan.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 grid lg:grid-cols-12 gap-6 items-start">
        @csrf
        <div class="lg:col-span-8 space-y-5">
            <div class="card-cf p-5 sm:p-6">
                <h2 class="font-display font-bold text-base mb-4">1. Data Pemesan</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama" class="block text-xs font-semibold text-[#44403C] mb-1.5">Nama Lengkap</label>
                        <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required class="input-cf" placeholder="Contoh: Budi Santoso">
                    </div>
                    <div>
                        <label for="nomor_telepon" class="block text-xs font-semibold text-[#44403C] mb-1.5">Nomor WhatsApp</label>
                        <input id="nomor_telepon" name="nomor_telepon" type="tel" value="{{ old('nomor_telepon') }}" required class="input-cf" placeholder="Contoh: 081234567890">
                    </div>
                </div>
            </div>

            <div class="card-cf p-5 sm:p-6">
                <h2 class="font-display font-bold text-base mb-4">2. Detail Kaos</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="id_produk" class="block text-xs font-semibold text-[#44403C] mb-1.5">Pilih Produk / Bahan</label>
                        <select id="id_produk" name="id_produk" required class="input-cf">
                            @foreach ($produkList as $p)
                                <option value="{{ $p->id }}" data-harga="{{ $p->harga_dasar }}" @selected((int) old('id_produk', $selectedProduk?->id) === $p->id)>
                                    {{ $p->nama_produk }} (Rp {{ number_format($p->harga_dasar, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="jumlah" class="block text-xs font-semibold text-[#44403C] mb-1.5">Total Jumlah (pcs)</label>
                        <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', 12) }}" required class="input-cf">
                    </div>
                </div>

                <div class="mt-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold text-[#44403C]">Rincian Jumlah per Ukuran</span>
                        <span id="cf-size-total" class="text-xs font-medium text-[#66625B]">Total ukuran: 12 pcs</span>
                    </div>
                    <div class="grid grid-cols-3 sm:grid-cols-6 gap-2.5">
                        @foreach (['S','M','L','XL','XXL','3XL'] as $u)
                            <div class="rounded-xl border border-[#E5E0D8] bg-[#FAF8F5] p-2 text-center">
                                <label for="ukuran_{{ $u }}" class="block text-xs font-bold mb-1">{{ $u }}</label>
                                <input id="ukuran_{{ $u }}" name="ukuran[{{ $u }}]" type="number" min="0" value="{{ old('ukuran.' . $u, $u === 'L' ? 12 : 0) }}" data-size-qty class="w-full rounded-lg border border-[#E5E0D8] bg-white px-2 py-1 text-center text-sm">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card-cf p-5 sm:p-6">
                <h2 class="font-display font-bold text-base mb-4">3. Desain &amp; Catatan</h2>
                <div class="grid sm:grid-cols-2 gap-3 mb-4">
                    <label class="rounded-xl border border-[#E5E0D8] p-4 cursor-pointer flex flex-col gap-2 has-[:checked]:border-[#E63946] has-[:checked]:bg-[#FEF2F2]/40">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-sm">Pakai hasil editor</span>
                            <input type="radio" name="sumber_desain" value="editor" @checked($defaultSumber === 'editor')>
                        </div>
                        @if ($hasEditor)
                            <div class="flex gap-2">
                                @foreach ($editorDesain as $d)
                                    @if ($d->berkas_pratinjau)
                                        <img src="{{ Storage::disk('public')->url($d->berkas_pratinjau) }}" alt="Desain {{ $d->tampak }}" class="h-14 w-14 object-contain rounded-lg border border-[#E5E0D8] bg-white p-1">
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-[#66625B]">Belum ada desain tersimpan. <a href="{{ route('desain.index') }}" class="text-[#E63946] underline">Buka Editor Desain</a></p>
                        @endif
                    </label>

                    <label class="rounded-xl border border-[#E5E0D8] p-4 cursor-pointer flex flex-col gap-2 has-[:checked]:border-[#E63946] has-[:checked]:bg-[#FEF2F2]/40">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-sm">Unggah berkas desain</span>
                            <input type="radio" name="sumber_desain" value="unggah" @checked($defaultSumber === 'unggah')>
                        </div>
                        <input id="berkas_desain" name="berkas_desain" type="file" accept=".jpg,.jpeg,.png" class="text-xs text-[#57534E] file:mr-2 file:rounded-lg file:border-0 file:bg-[#14161C] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                        <p class="text-[11px] text-[#66625B]">Format JPG atau PNG, maksimal 5 MB.</p>
                    </label>
                </div>

                <div>
                    <label for="catatan" class="block text-xs font-semibold text-[#44403C] mb-1.5">Catatan Tambahan</label>
                    <textarea id="catatan" name="catatan" rows="3" class="input-cf" placeholder="Tulis warna kaos, posisi sablon, atau catatan khusus lainnya...">{{ old('catatan') }}</textarea>
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4 lg:sticky lg:top-24">
            <div class="card-cf p-5 sm:p-6 space-y-4">
                <h2 class="font-display font-bold text-base">Ringkasan Pesanan</h2>
                <div class="space-y-2 text-sm border-b border-[#E5E0D8] pb-4">
                    <div class="flex justify-between gap-2">
                        <span class="text-[#66625B]">Produk</span>
                        <span id="cf-sum-produk" class="font-semibold text-right">{{ $selectedProduk?->nama_produk }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-[#66625B]">Jumlah</span>
                        <span id="cf-sum-qty" class="font-semibold">{{ old('jumlah', 12) }} pcs</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-[#66625B]">Harga dasar</span>
                        <span id="cf-sum-price" class="font-semibold">Rp {{ number_format($selectedProduk?->harga_dasar ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="flex items-baseline justify-between">
                    <span class="text-sm font-medium text-[#66625B]">Estimasi Total</span>
                    <span id="cf-sum-total" class="font-display text-xl font-bold text-[#14161C]">Rp 0</span>
                </div>

                <div class="rounded-xl bg-[#FEF3C7]/70 border border-[#FDE68A] px-3.5 py-2.5 text-xs text-[#92400E]">
                    DP diperlukan sebelum proses sablon dimulai. Harga final akan dikonfirmasi oleh admin.
                </div>

                <button type="submit" class="btn-primary w-full">Kirim Pesanan</button>
            </div>
        </aside>
    </form>
</div>

<script>
    const produkEl = document.getElementById('id_produk');
    const qtyEl = document.getElementById('jumlah');
    const sizeInputs = document.querySelectorAll('[data-size-qty]');
    const sumProduk = document.getElementById('cf-sum-produk');
    const sumQty = document.getElementById('cf-sum-qty');
    const sumPrice = document.getElementById('cf-sum-price');
    const sumTotal = document.getElementById('cf-sum-total');
    const sizeTotalEl = document.getElementById('cf-size-total');

    const formatRp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

    const updateSummary = () => {
        const opt = produkEl.options[produkEl.selectedIndex];
        const harga = Number(opt?.dataset.harga || 0);
        const qty = Number(qtyEl.value || 0);
        const totalSize = Array.from(sizeInputs).reduce((acc, el) => acc + Number(el.value || 0), 0);

        sumProduk.textContent = opt ? opt.text.split(' (')[0] : '-';
        sumQty.textContent = qty + ' pcs';
        sumPrice.textContent = formatRp(harga);
        sumTotal.textContent = formatRp(harga * qty);
        sizeTotalEl.textContent = 'Total ukuran: ' + totalSize + ' pcs';
        sizeTotalEl.className = totalSize === qty
            ? 'text-xs font-semibold text-emerald-700'
            : 'text-xs font-semibold text-[#E63946]';
    };

    produkEl?.addEventListener('change', updateSummary);
    qtyEl?.addEventListener('input', updateSummary);
    sizeInputs.forEach((el) => el.addEventListener('input', updateSummary));
    updateSummary();
</script>
@endsection
