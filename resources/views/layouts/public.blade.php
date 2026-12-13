<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Crazyfans — Sablon, Bordir & Produksi Custom')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body class="min-h-screen flex flex-col bg-white text-[#111111]">
    @php
        $cfWa = \App\Models\Pengaturan::ambil('whatsapp', config('crazyfans.whatsapp'));
        $cfWaLink = \App\Models\Pengaturan::waUrl('Halo Admin Crazyfans, saya ingin bertanya seputar pesanan custom.');
        $cfAlamat = \App\Models\Pengaturan::ambil('alamat', config('crazyfans.alamat'));
        $cfJam = \App\Models\Pengaturan::ambil('jam_layanan', '[ISI OLEH PEMILIK]');
    @endphp

    <div class="bg-white border-b border-[#EFEFEF] text-[11px] text-[#525252]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-8 flex items-center justify-end gap-5">
            <a href="{{ route('hubungi') }}" class="inline-flex items-center gap-1 hover:text-[#111111]">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 18v-6a9 9 0 0118 0v6M21 19a2 2 0 01-2 2h-1a2 2 0 01-2-2v-3a2 2 0 012-2h3v5zM3 19a2 2 0 002 2h1a2 2 0 002-2v-3a2 2 0 00-2-2H3v5z"/></svg>
                <span class="hidden sm:inline">Layanan Pelanggan</span>
            </a>
            <a href="{{ route('lacak') }}" class="inline-flex items-center gap-1 hover:text-[#111111]">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>Lacak Pesanan</span>
            </a>
            <a href="{{ route('cara-order') }}" class="hidden md:inline-flex items-center gap-1 hover:text-[#111111]">Cara Order</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="font-semibold text-[#111111] hover:underline">Dashboard Admin</a>
            @else
                <a href="{{ route('admin.login') }}" class="font-semibold text-[#111111] hover:underline">Masuk Admin</a>
            @endauth
        </div>
    </div>

    <header class="sticky top-0 z-40 bg-white border-b border-[#E5E5E5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6 min-w-0">
                <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-[#111111] text-white font-bold text-xs">CF</span>
                    <span class="font-extrabold text-xl tracking-tight text-[#111111]">CRAZYFANS</span>
                </a>

                <nav class="hidden lg:flex items-center gap-5 text-[13px] font-medium text-[#404040]" aria-label="Navigasi produk">
                    <div class="relative group">
                        <a href="{{ route('produk.index') }}" class="inline-flex items-center gap-1 py-2 hover:text-[#111111]">
                            <span>Koleksi</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100 transition-opacity absolute left-0 top-full pt-1 w-[390px] z-50">
                            <div class="rounded-xl border border-[#E5E5E5] bg-white shadow-xl p-5 grid grid-cols-2 gap-6 text-[13px]">
                                <div>
                                    <div class="font-bold text-[#111111] mb-2.5">Koleksi</div>
                                    <ul class="space-y-1.5 text-[#525252]">
                                        <li><a href="{{ route('produk.index') }}" class="block py-0.5 font-medium text-[#111111] hover:text-[#DC2626]">Belanja Semua</a></li>
                                        <li><a href="{{ route('produk.index', ['label' => 'Terlaris']) }}" class="block py-0.5 hover:text-[#111111]">Best Seller</a></li>
                                        <li><a href="{{ route('produk.index', ['label' => 'Baru']) }}" class="block py-0.5 hover:text-[#111111]">New Arrival</a></li>
                                        <li><a href="{{ route('produk.index', ['kategori' => 'Kaos']) }}" class="block py-0.5 hover:text-[#111111]">Kaos Sablon</a></li>
                                        <li><a href="{{ route('produk.index', ['kategori' => 'Oversize']) }}" class="block py-0.5 hover:text-[#111111]">Oversize</a></li>
                                        <li><a href="{{ route('produk.index', ['kategori' => 'Jaket']) }}" class="block py-0.5 hover:text-[#111111]">Jaket &amp; Hoodie</a></li>
                                        <li><a href="{{ route('produk.index', ['kategori' => 'Kemeja Bordir']) }}" class="block py-0.5 hover:text-[#111111]">Kemeja Bordir</a></li>
                                        <li><a href="{{ route('produk.index', ['kategori' => 'Bendera']) }}" class="block py-0.5 hover:text-[#111111]">Bendera Kain</a></li>
                                    </ul>
                                </div>
                                <div>
                                    <div class="font-bold text-[#111111] mb-2.5">Belanja Berdasarkan Warna</div>
                                    <ul class="space-y-1.5 text-[#525252]">
                                        @foreach ([
                                            ['nama' => 'Hitam', 'hex' => '#14161C'],
                                            ['nama' => 'Putih', 'hex' => '#F7F7F5'],
                                            ['nama' => 'Merah Maroon', 'hex' => '#7A1C24'],
                                            ['nama' => 'Navy', 'hex' => '#1E2A44'],
                                            ['nama' => 'Abu Misty', 'hex' => '#9CA3AF'],
                                            ['nama' => 'Krem', 'hex' => '#E8DFD1'],
                                        ] as $mw)
                                            <li>
                                                <a href="{{ route('produk.index', ['warna' => $mw['nama']]) }}" class="flex items-center gap-2 py-0.5 hover:text-[#111111]">
                                                    <span class="h-2.5 w-2.5 rounded-full border border-black/15 shrink-0" style="background-color: {{ $mw['hex'] }}"></span>
                                                    <span>{{ $mw['nama'] }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('produk.index', ['kategori' => 'Kaos']) }}" class="hover:text-[#111111]">Kaos</a>
                    <a href="{{ route('produk.index', ['kategori' => 'Jaket']) }}" class="hover:text-[#111111]">Jaket &amp; Hoodie</a>
                    <a href="{{ route('produk.index', ['kategori' => 'Polo Bordir']) }}" class="hover:text-[#111111]">Polo</a>
                    <a href="{{ route('produk.index', ['kategori' => 'Kemeja Bordir']) }}" class="hover:text-[#111111]">Kemeja</a>
                    <a href="{{ route('sablon.index') }}" class="{{ request()->routeIs('sablon.*') ? 'text-[#111111] font-semibold' : 'hover:text-[#111111]' }}">Sablon</a>
                    <a href="{{ route('karir.index') }}" class="{{ request()->routeIs('karir.*') ? 'text-[#111111] font-semibold' : 'hover:text-[#111111]' }}">Karir</a>
                </nav>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('desain.index') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#111111] hover:bg-[#262626] text-white text-xs font-semibold px-4 py-2 transition-colors whitespace-nowrap">
                    <span class="h-3 w-3 rounded-full border-2 border-[#DC2626] bg-white inline-block"></span>
                    <span>Mulai Design Custom</span>
                </a>

                <button type="button" data-search-toggle title="Cari Produk" aria-label="Cari Produk"
                        class="hidden sm:inline-flex h-9 w-9 items-center justify-center rounded-full text-[#111111] hover:bg-[#F5F5F5] cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                </button>

                <a href="{{ route('pesan.create') }}" title="Form Pesanan" aria-label="Form Pesanan"
                   class="hidden sm:inline-flex h-9 w-9 items-center justify-center rounded-full text-[#111111] hover:bg-[#F5F5F5]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/></svg>
                </a>

                @auth
                    <a href="{{ route('admin.dashboard') }}" title="Dashboard Admin" aria-label="Dashboard Admin"
                       class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#111111] text-white hover:bg-[#262626]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </a>
                @else
                    <a href="{{ route('admin.login') }}" title="Masuk Admin" aria-label="Masuk Admin"
                       class="inline-flex h-9 w-9 items-center justify-center rounded-full text-[#111111] hover:bg-[#F5F5F5]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
                    </a>
                @endauth
            </div>
        </div>

        <div id="cf-search-drawer" class="hidden border-t border-[#E5E5E5] bg-white">
            <form action="{{ route('produk.index') }}" method="GET" class="max-w-3xl mx-auto px-4 sm:px-6 py-3 flex items-center gap-3">
                <svg class="w-4 h-4 text-[#737373] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Mau cari apa? (kaos, hoodie, kemeja PDH, bendera...)" class="flex-1 text-sm text-[#111111] placeholder:text-[#737373] focus:outline-none">
                <button type="submit" class="btn-dark !min-h-[34px] !py-1 !px-4 !text-xs">Cari</button>
                <button type="button" data-search-toggle aria-label="Tutup pencarian" class="text-[#737373] hover:text-[#111111] p-1 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </form>
        </div>
    </header>

    <main class="flex-1 pb-20 md:pb-0">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-[#E5E5E5] mt-16 pb-20 md:pb-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <div class="flex items-center gap-2 mb-3">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-[#111111] text-white font-bold text-xs">CF</span>
                    <span class="font-extrabold text-base text-[#111111]">CRAZYFANS</span>
                </div>
                <p class="text-sm text-[#525252] leading-relaxed">{{ $cfAlamat }}</p>
                <p class="text-xs text-[#737373] mt-2">Jam layanan: {{ $cfJam }}</p>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-semibold text-[#111111] mb-3">Koleksi</h3>
                <ul class="space-y-2 text-sm text-[#525252]">
                    <li><a href="{{ route('produk.index') }}" class="hover:text-[#111111]">Semua Produk</a></li>
                    <li><a href="{{ route('produk.index', ['kategori' => 'Kaos']) }}" class="hover:text-[#111111]">Kaos Sablon</a></li>
                    <li><a href="{{ route('produk.index', ['kategori' => 'Jaket']) }}" class="hover:text-[#111111]">Jaket &amp; Hoodie</a></li>
                    <li><a href="{{ route('produk.index', ['kategori' => 'Kemeja Bordir']) }}" class="hover:text-[#111111]">Kemeja Bordir</a></li>
                    <li><a href="{{ route('produk.index', ['kategori' => 'Bendera']) }}" class="hover:text-[#111111]">Bendera Kain</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-semibold text-[#111111] mb-3">Bantuan</h3>
                <ul class="space-y-2 text-sm text-[#525252]">
                    <li><a href="{{ route('sablon.index') }}" class="hover:text-[#111111]">Layanan Sablon</a></li>
                    <li><a href="{{ route('karir.index') }}" class="hover:text-[#111111]">Karir</a></li>
                    <li><a href="{{ route('cara-order') }}" class="hover:text-[#111111]">Cara Order</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-[#111111]">FAQ</a></li>
                    <li><a href="{{ route('lacak') }}" class="hover:text-[#111111]">Lacak Pesanan</a></li>
                    <li><a href="{{ route('hubungi') }}" class="hover:text-[#111111]">Hubungi Kami</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4 space-y-3">
                <div class="rounded-lg bg-[#111111] text-white p-5">
                    <div class="font-bold text-base">Buat Kaosmu Sendiri</div>
                    <p class="mt-1 text-xs text-[#A3A3A3] leading-relaxed">Atur desain kaos, jaket, kemeja bordir, hingga bendera langsung dari browser.</p>
                    <a href="{{ route('desain.index') }}" class="btn-primary !mt-3 !min-h-[36px] !py-1.5 !px-4 !text-xs w-full">Mulai Desain Sekarang</a>
                </div>
                <div class="rounded-lg border border-[#E5E5E5] bg-[#FAFAFA] p-4 flex items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-semibold text-[#111111]">Layanan Pelanggan</div>
                        <div class="text-xs text-[#525252]">WhatsApp {{ $cfWa }}</div>
                    </div>
                    <a href="{{ $cfWaLink }}" target="_blank" rel="noopener noreferrer" class="rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3.5 py-2 shrink-0">Chat WA</a>
                </div>
            </div>
        </div>
        <div class="border-t border-[#E5E5E5] bg-[#FAFAFA]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 text-xs text-[#737373] flex flex-wrap justify-between gap-2">
                <span>Crazyfans Sablon, Bordir &amp; Produksi Custom · Berdiri 2016</span>
                <span>Kota Tegal, Jawa Tengah</span>
            </div>
        </div>
    </footer>

    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-[#E5E5E5] grid grid-cols-4 text-[11px] font-medium" aria-label="Navigasi bawah">
        <a href="{{ route('home') }}" class="flex flex-col items-center justify-center py-2.5 gap-1 {{ request()->routeIs('home') ? 'text-[#111111] font-bold' : 'text-[#525252]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/></svg>
            <span>Beranda</span>
        </a>
        <a href="{{ route('produk.index') }}" class="flex flex-col items-center justify-center py-2.5 gap-1 {{ request()->routeIs('produk.*') ? 'text-[#111111] font-bold' : 'text-[#525252]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
            <span>Produk</span>
        </a>
        <a href="{{ route('desain.index') }}" class="flex flex-col items-center justify-center py-2.5 gap-1 {{ request()->routeIs('desain.*') ? 'text-[#111111] font-bold' : 'text-[#525252]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Desain</span>
        </a>
        <a href="{{ route('lacak') }}" class="flex flex-col items-center justify-center py-2.5 gap-1 {{ request()->routeIs('lacak') ? 'text-[#111111] font-bold' : 'text-[#525252]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
            <span>Lacak</span>
        </a>
    </nav>

    <x-chatbot-widget />
</body>
</html>
