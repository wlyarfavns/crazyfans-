<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — Crazyfans')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F5F5] text-[#111111]">
    <div class="min-h-screen flex">
        <aside class="w-64 shrink-0 bg-[#111111] text-white hidden md:flex flex-col justify-between">
            <div>
                <div class="p-5 flex items-center gap-3 border-b border-white/10">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#E63946] text-white font-display font-bold text-sm">CF</span>
                    <div>
                        <div class="font-display font-bold text-sm leading-tight">Crazyfans</div>
                        <div class="text-[11px] text-[#A8A29E]">Panel Admin Produksi</div>
                    </div>
                </div>

                <nav class="p-3 space-y-5 text-sm font-medium" aria-label="Menu admin">
                    <div>
                        <div class="px-3.5 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#78716C]">Ringkasan</div>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#E63946] text-white' : 'text-[#A8A29E] hover:text-white hover:bg-white/5' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                            <span>Dashboard</span>
                        </a>
                    </div>

                    <div>
                        <div class="px-3.5 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#78716C]">Operasional</div>
                        <div class="space-y-1">
                            <a href="{{ route('admin.pesanan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg {{ request()->routeIs('admin.pesanan.*') ? 'bg-[#E63946] text-white' : 'text-[#A8A29E] hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <span>Daftar Pesanan</span>
                            </a>
                            <a href="{{ route('admin.pelanggan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg {{ request()->routeIs('admin.pelanggan.*') ? 'bg-[#E63946] text-white' : 'text-[#A8A29E] hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m9-4a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <span>Data Pelanggan</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <div class="px-3.5 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#78716C]">Chatbot RAG</div>
                        <div class="space-y-1">
                            <a href="{{ route('admin.pengetahuan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg {{ request()->routeIs('admin.pengetahuan.*') ? 'bg-[#E63946] text-white' : 'text-[#A8A29E] hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                <span>Basis Pengetahuan</span>
                            </a>
                            <a href="{{ route('admin.log-chat.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg {{ request()->routeIs('admin.log-chat.*') ? 'bg-[#E63946] text-white' : 'text-[#A8A29E] hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                <span>Log Chatbot</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <div class="px-3.5 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#78716C]">Website</div>
                        <div class="space-y-1">
                            <a href="{{ route('admin.lamaran.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg {{ request()->routeIs('admin.lamaran.*') ? 'bg-[#E63946] text-white' : 'text-[#A8A29E] hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>Lamaran Kerja</span>
                            </a>
                            <a href="{{ route('admin.pengaturan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg {{ request()->routeIs('admin.pengaturan.*') ? 'bg-[#E63946] text-white' : 'text-[#A8A29E] hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                <span>Produk &amp; Pengaturan</span>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            <div class="p-3 border-t border-white/10 space-y-1">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm text-[#A8A29E] hover:text-white hover:bg-white/5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="hidden md:flex bg-white border-b border-[#E5E0D8] px-8 h-16 items-center justify-between gap-4">
                <div class="text-xs font-medium text-[#66625B]">
                    Crazyfans Workshop · {{ now()->translatedFormat('d M Y') }}
                </div>
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('home') }}" target="_blank" class="btn-outline !min-h-[36px] !py-1.5 !px-3.5 !text-xs">Lihat Website ↗</a>
                    <a href="{{ route('admin.pesanan.create') }}" class="btn-primary !min-h-[36px] !py-1.5 !px-3.5 !text-xs">+ Pesanan WA</a>
                </div>
            </header>

            <header class="md:hidden bg-[#14161C] text-white px-4 h-14 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="font-display font-bold text-sm">Crazyfans Admin</a>
                <div class="flex items-center gap-3 text-xs">
                    <a href="{{ route('admin.pesanan.index') }}">Pesanan</a>
                    <a href="{{ route('admin.pelanggan.index') }}">Pelanggan</a>
                    <a href="{{ route('admin.pengetahuan.index') }}">RAG</a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-[#E63946] font-semibold">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-5 sm:p-8 max-w-6xl w-full mx-auto">
                @if (session('sukses'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('sukses') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
