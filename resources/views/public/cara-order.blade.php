@extends('layouts.public')

@section('title', 'Cara Order — Crazyfans')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-12">
    <nav class="text-xs text-[#737373] mb-3" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-[#111111]">Beranda</a>
        <span class="mx-1.5">/</span>
        <span class="text-[#111111] font-medium">Cara Order</span>
    </nav>

    <h1 class="text-3xl font-bold tracking-tight">Cara Pemesanan Produk Custom</h1>
    <p class="mt-2 text-sm text-[#525252] max-w-2xl">Enam langkah sederhana mulai dari memilih produk hingga mengambil hasil produksi di workshop Crazyfans Tegal.</p>

    @php
        $langkah = [
            ['no' => '01', 'judul' => 'Pilih Produk & Bahan', 'isi' => 'Telusuri katalog lengkap mulai dari kaos, jaket, kemeja PDH bordir, polo, bendera, hingga totebag.'],
            ['no' => '02', 'judul' => 'Siapkan Desain', 'isi' => 'Rancang langsung di Studio Desain 2D (16 font, clip art, warna bebas, unduh PNG/JPEG/WEBP) atau unggah file Anda.'],
            ['no' => '03', 'judul' => 'Kirim Formulir Pesanan', 'isi' => 'Isi nama, nomor WhatsApp, rincian jumlah per ukuran, dan catatan. Sistem menerbitkan kode unik CF-xxxx.'],
            ['no' => '04', 'judul' => 'Konfirmasi & Pembayaran DP', 'isi' => 'Admin mengonfirmasi harga final lewat WhatsApp. Pembayaran DP dicatat sebelum proses produksi dimulai.'],
            ['no' => '05', 'judul' => 'Pantau 6 Tahap Produksi', 'isi' => 'Cek status di menu Lacak Pesanan dari Menunggu, Desain, Sablon, Jahit, Finishing, hingga Selesai.'],
            ['no' => '06', 'judul' => 'Pelunasan & Pengambilan', 'isi' => 'Setelah status Selesai, lakukan pelunasan sisa tagihan dan ambil pesanan di workshop Crazyfans.'],
        ];
    @endphp

    <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($langkah as $item)
            <div class="border border-[#E5E5E5] rounded-md p-6 bg-white">
                <span class="text-xl font-extrabold text-[#DC2626] tabular-nums">{{ $item['no'] }}</span>
                <h2 class="mt-3 font-bold text-base text-[#111111]">{{ $item['judul'] }}</h2>
                <p class="mt-2 text-sm text-[#525252] leading-relaxed">{{ $item['isi'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-10 bg-[#F5F5F5] border border-[#E5E5E5] rounded-md p-7 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="font-bold text-lg">Sudah siap mulai?</h2>
            <p class="text-sm text-[#525252] mt-1">Buka Studio Desain atau langsung isi formulir pemesanan sekarang.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('desain.index') }}" class="btn-primary">Buka Studio Desain</a>
            <a href="{{ route('pesan.create') }}" class="btn-dark">Form Pemesanan</a>
        </div>
    </div>
</div>
@endsection
