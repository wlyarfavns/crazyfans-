@extends('layouts.admin')

@section('title', 'Pengaturan — Admin Crazyfans')

@section('content')
<div class="mb-6">
    <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight">Pengaturan Ringan</h1>
    <p class="mt-1 text-sm text-[#66625B]">Ubah informasi toko, harga katalog produk, dan label tahapan produksi tanpa mengubah kode.</p>
</div>

<div class="space-y-6">
    <section class="card-cf p-5">
        <h2 class="font-display font-bold text-base mb-4">Informasi Toko</h2>
        <form action="{{ route('admin.pengaturan.toko') }}" method="POST" class="space-y-4 max-w-2xl">
            @csrf
            <div>
                <label for="alamat" class="block text-xs font-semibold text-[#44403C] mb-1">Alamat Workshop</label>
                <input id="alamat" name="alamat" type="text" value="{{ $info['alamat'] }}" required class="input-cf">
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="whatsapp" class="block text-xs font-semibold text-[#44403C] mb-1">Nomor WhatsApp</label>
                    <input id="whatsapp" name="whatsapp" type="text" value="{{ $info['whatsapp'] }}" required class="input-cf">
                </div>
                <div>
                    <label for="jam_layanan" class="block text-xs font-semibold text-[#44403C] mb-1">Jam Layanan</label>
                    <input id="jam_layanan" name="jam_layanan" type="text" value="{{ $info['jam_layanan'] }}" required class="input-cf">
                </div>
            </div>
            <button type="submit" class="btn-dark !py-2">Simpan Informasi Toko</button>
        </form>
    </section>

    <section class="card-cf p-5">
        <h2 class="font-display font-bold text-base mb-4">Tahapan Produksi</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach ($tahapan as $t)
                <form action="{{ route('admin.pengaturan.tahapan.update', $t) }}" method="POST" class="flex gap-2 items-center">
                    @csrf
                    @method('PUT')
                    <span class="text-xs font-bold text-[#66625B] w-6">0{{ $t->urutan }}</span>
                    <input name="nama_tahapan" type="text" value="{{ $t->nama_tahapan }}" required class="input-cf !min-h-[38px] !text-sm">
                    <button type="submit" class="btn-outline !min-h-[38px] !py-1 !px-3 !text-xs shrink-0">Simpan</button>
                </form>
            @endforeach
        </div>
    </section>

    <section class="card-cf p-5">
        <h2 class="font-display font-bold text-base mb-4">Daftar Produk Katalog</h2>
        <div class="space-y-3 mb-6">
            @foreach ($produk as $item)
                <form action="{{ route('admin.pengaturan.produk.update', $item) }}" method="POST" enctype="multipart/form-data" class="rounded-xl border border-[#E5E0D8] bg-[#FAF8F5] p-3.5 grid sm:grid-cols-12 gap-3 items-center">
                    @csrf
                    @method('PUT')
                    <div class="sm:col-span-4">
                        <input name="nama_produk" type="text" value="{{ $item->nama_produk }}" required class="input-cf !min-h-[38px] !text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <input name="harga_dasar" type="number" value="{{ $item->harga_dasar }}" required class="input-cf !min-h-[38px] !text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <input name="badge" type="text" value="{{ $item->badge }}" placeholder="Badge" class="input-cf !min-h-[38px] !text-sm">
                    </div>
                    <div class="sm:col-span-2 flex items-center gap-2 text-xs">
                        <input type="checkbox" name="aktif" value="1" @checked($item->aktif)>
                        <span>Aktif</span>
                    </div>
                    <div class="sm:col-span-2 text-right">
                        <button type="submit" class="btn-dark !min-h-[38px] !py-1 !px-4 !text-xs w-full sm:w-auto">Simpan</button>
                    </div>
                </form>
            @endforeach
        </div>

        <details class="rounded-xl border border-[#E5E0D8] p-4">
            <summary class="font-display font-bold text-sm cursor-pointer">+ Tambah Produk Baru</summary>
            <form action="{{ route('admin.pengaturan.produk.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 grid sm:grid-cols-2 gap-3">
                @csrf
                <input name="nama_produk" type="text" placeholder="Nama produk" required class="input-cf !text-sm">
                <input name="kategori" type="text" placeholder="Kategori (mis. Kaos)" required class="input-cf !text-sm">
                <input name="bahan" type="text" placeholder="Bahan (mis. Cotton Combed 24s)" required class="input-cf !text-sm">
                <input name="gsm" type="number" placeholder="GSM (opsional)" class="input-cf !text-sm">
                <input name="harga_dasar" type="number" placeholder="Harga dasar" required class="input-cf !text-sm">
                <input name="badge" type="text" placeholder="Badge (opsional)" class="input-cf !text-sm">
                <textarea name="deskripsi_singkat" rows="2" placeholder="Deskripsi singkat" class="input-cf !text-sm sm:col-span-2"></textarea>
                <div class="sm:col-span-2">
                    <button type="submit" class="btn-primary !py-2 !text-xs">Tambah Produk</button>
                </div>
            </form>
        </details>
    </section>
</div>
@endsection
