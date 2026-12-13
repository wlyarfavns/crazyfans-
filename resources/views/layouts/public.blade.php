<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Crazyfans — Sablon Kaos Custom Kota Tegal')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body class="min-h-screen flex flex-col bg-white text-[#111111]">
    @php
        $cfWa = \App\Models\Pengaturan::ambil('whatsapp', config('crazyfans.whatsapp'));
        $cfWaLink = \App\Models\Pengaturan::ambil('whatsapp_link', config('crazyfans.whatsapp_link'));
        $cfAlamat = \App\Models\Pengaturan::ambil('alamat', config('crazyfans.alamat'));
        $cfJam = \App\Models\Pengaturan::ambil('jam_layanan', '[ISI OLEH PEMILIK]');
    @endphp

    <div class="bg-[#111111] text-[#E5E5E5] text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-8 flex items-center justify-between gap-4">
            <span class="truncate">Crazyfans Sablon Kaos Custom · Kota Tegal</span>
            <div class="flex items-center gap-4 shrink-0">
                <a href="{{ route('cara-order') }}" class="hidden sm:inline hover:text-white">Cara Order</a>
                <a href="{{ route('lacak') }}" class="hover:text-white">Lacak Pesanan</a>
                <a href="{{ $cfWaLink }}" target="_blank" rel="noopener noreferrer" class="hidden sm:inline hover:text-white">WA {{ $cfWa }}</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="font-semibold text-white hover:underline">Dashboard Admin</a>
                @else
                    <a href="{{ route('admin.login') }}" class="font-semibold text-white hover:underline">Masuk Admin</a>
                @endauth
            </div>
        </div>
    </div>

    <header class="sticky top-0 z-40 bg-white border-b border-[#E5E5E5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-[#111111] text-white font-bold text-xs tracking-tight">CF</span>
                <span class="font-bold text-lg tracking-tight text-[#111111]">Crazyfans</span>
            </a>

            <nav class="hidden lg:flex items-center gap-6 text-sm font-medium text-[#525252]" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="hover:text-[#111111] {{ request()->routeIs('home') ? 'text-[#111111] font-semibold' : '' }}">Beranda</a>
                <a href="{{ route('produk.index') }}" class="hover:text-[#111111] {{ request()->routeIs('produk.*') ? 'text-[#111111] font-semibold' : '' }}">Produk</a>
                <a href="{{ route('desain.index') }}" class="hover:text-[#111111] {{ request()->routeIs('desain.*') ? 'text-[#111111] font-semibold' : '' }}">Desain Kaos</a>

                <div class="relative group">
                    <button type="button" class="inline-flex items-center gap-1 hover:text-[#111111] py-2 cursor-pointer {{ request()->routeIs('cara-order', 'faq', 'hubungi') ? 'text-[#111111] font-semibold' : '' }}">
                        <span>Bantuan</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100 transition-opacity absolute left-0 top-full pt-1 w-44 z-50">
                        <div class="rounded-md border border-[#E5E5E5] bg-white shadow-md py-1 text-sm">
                            <a href="{{ route('cara-order') }}" class="block px-3.5 py-2 text-[#404040] hover:bg-[#F5F5F5] hover:text-[#111111]">Cara Order</a>
                            <a href="{{ route('faq') }}" class="block px-3.5 py-2 text-[#404040] hover:bg-[#F5F5F5] hover:text-[#111111]">FAQ</a>
                            <a href="{{ route('hubungi') }}" class="block px-3.5 py-2 text-[#404040] hover:bg-[#F5F5F5] hover:text-[#111111]">Hubungi CS</a>
                        </div>
                    </div>
                </div>
            </nav>

            <form action="{{ route('produk.index') }}" method="GET" class="hidden md:flex items-center flex-1 max-w-xs relative">
                <svg class="w-4 h-4 text-[#737373] absolute left-3 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk atau bahan..." aria-label="Cari produk atau bahan"
                       class="w-full rounded-md border border-[#E5E5E5] bg-[#F5F5F5] pl-9 pr-3 py-1.5 text-xs text-[#111111] placeholder:text-[#737373] focus:bg-white focus:outline-none focus:border-[#111111]">
            </form>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('lacak') }}" title="Lacak Pesanan" aria-label="Lacak Pesanan"
                   class="hidden sm:inline-flex h-9 w-9 items-center justify-center rounded-md border border-[#E5E5E5] text-[#404040] hover:border-[#111111] hover:text-[#111111]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" title="Dashboard Admin" aria-label="Dashboard Admin"
                       class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-[#111111] bg-[#111111] text-white hover:bg-[#262626]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </a>
                @else
                    <a href="{{ route('admin.login') }}" title="Masuk Admin" aria-label="Masuk Admin"
                       class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-[#E5E5E5] text-[#404040] hover:border-[#111111] hover:text-[#111111]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
                    </a>
                @endauth
                <a href="{{ route('pesan.create') }}" class="btn-primary !min-h-[36px] !py-1.5 !px-3.5 !text-xs sm:!text-sm">Pesan Kaos</a>
            </div>
        </div>
    </header>

    <main class="flex-1 pb-20 md:pb-0">
        @yield('content')
    </main>

    <footer class="bg-[#F5F5F5] border-t border-[#E5E5E5] mt-16 pb-20 md:pb-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <div class="flex items-center gap-2 mb-3">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-[#111111] text-white font-bold text-xs">CF</span>
                    <span class="font-bold text-base text-[#111111]">Crazyfans</span>
                </div>
                <p class="text-sm text-[#525252] leading-relaxed">{{ $cfAlamat }}</p>
                <p class="text-xs text-[#737373] mt-2">Jam layanan: {{ $cfJam }}</p>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-semibold text-[#111111] mb-3">Produk</h3>
                <ul class="space-y-2 text-sm text-[#525252]">
                    <li><a href="{{ route('produk.index') }}" class="hover:text-[#111111]">Semua Produk</a></li>
                    <li><a href="{{ route('desain.index') }}" class="hover:text-[#111111]">Editor Desain</a></li>
                    <li><a href="{{ route('pesan.create') }}" class="hover:text-[#111111]">Form Pemesanan</a></li>
                    <li><a href="{{ route('lacak') }}" class="hover:text-[#111111]">Lacak Pesanan</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-semibold text-[#111111] mb-3">Bantuan</h3>
                <ul class="space-y-2 text-sm text-[#525252]">
                    <li><a href="{{ route('cara-order') }}" class="hover:text-[#111111]">Cara Order</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-[#111111]">FAQ</a></li>
                    <li><a href="{{ route('hubungi') }}" class="hover:text-[#111111]">Hubungi CS</a></li>
                    <li><a href="{{ route('admin.login') }}" class="hover:text-[#111111]">Masuk Admin</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4 space-y-3">
                <div class="rounded-lg bg-[#111111] text-white p-5">
                    <div class="font-bold text-base">Buat Kaosmu Sendiri</div>
                    <p class="mt-1 text-xs text-[#A3A3A3] leading-relaxed">Atur teks, unggah gambar, dan lihat pratinjau langsung di browser.</p>
                    <a href="{{ route('desain.index') }}" class="btn-primary !mt-3 !min-h-[36px] !py-1.5 !px-4 !text-xs w-full">Mulai Desain</a>
                </div>
                <div class="rounded-lg border border-[#E5E5E5] bg-white p-4 flex items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-semibold text-[#111111]">Layanan Pelanggan</div>
                        <div class="text-xs text-[#525252]">WhatsApp {{ $cfWa }}</div>
                    </div>
                    <a href="{{ $cfWaLink }}" target="_blank" rel="noopener noreferrer" class="rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3.5 py-2 shrink-0">Chat WA</a>
                </div>
            </div>
        </div>
        <div class="border-t border-[#E5E5E5]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 text-xs text-[#737373] flex flex-wrap justify-between gap-2">
                <span>Crazyfans Sablon &amp; Produksi Kaos Custom · Berdiri 2016</span>
                <span>Kota Tegal, Jawa Tengah</span>
            </div>
        </div>
    </footer>

    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-[#E5E5E5] grid grid-cols-4 text-[11px] font-medium" aria-label="Navigasi bawah">
        <a href="{{ route('home') }}" class="flex flex-col items-center justify-center py-2.5 gap-1 {{ request()->routeIs('home') ? 'text-[#DC2626]' : 'text-[#525252]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/></svg>
            <span>Beranda</span>
        </a>
        <a href="{{ route('produk.index') }}" class="flex flex-col items-center justify-center py-2.5 gap-1 {{ request()->routeIs('produk.*') ? 'text-[#DC2626]' : 'text-[#525252]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
            <span>Produk</span>
        </a>
        <a href="{{ route('pesan.create') }}" class="flex flex-col items-center justify-center py-2.5 gap-1 {{ request()->routeIs('pesan.*') || request()->routeIs('desain.*') ? 'text-[#DC2626]' : 'text-[#525252]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Pesanan</span>
        </a>
        <a href="{{ route('lacak') }}" class="flex flex-col items-center justify-center py-2.5 gap-1 {{ request()->routeIs('lacak') ? 'text-[#DC2626]' : 'text-[#525252]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
            <span>Lacak</span>
        </a>
    </nav>

    <x-chatbot-widget />
</body>
</html>
