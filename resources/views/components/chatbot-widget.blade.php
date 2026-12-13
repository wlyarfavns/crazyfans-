@php
    $waAdminUrl = \App\Models\Pengaturan::waUrl('Halo Admin Crazyfans, saya ingin berkonsultasi mengenai pesanan custom.');
@endphp

<div id="cf-chatbot" data-endpoint="{{ route('api.chat') }}" class="fixed right-4 bottom-20 md:bottom-5 z-50">
    <div id="cf-chat-panel" class="hidden mb-3 w-[calc(100vw-2rem)] sm:w-[360px] h-[500px] rounded-lg border border-[#E5E5E5] bg-white shadow-xl flex flex-col overflow-hidden">
        <div class="bg-[#111111] text-white px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                <div>
                    <div class="font-semibold text-sm leading-tight">Asisten Crazyfans</div>
                    <div class="text-[11px] text-[#A3A3A3]">Tanya harga, bahan, atau kode pesanan</div>
                </div>
            </div>
            <button id="cf-chat-close" type="button" class="text-[#A3A3A3] hover:text-white p-1 cursor-pointer" aria-label="Tutup chat">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div id="cf-chat-messages" class="flex-1 overflow-y-auto p-3.5 space-y-3 bg-[#FAFAFA]">
            <div class="flex justify-start">
                <div class="max-w-[88%] rounded-lg rounded-bl-sm bg-white border border-[#E5E5E5] text-[#111111] px-3.5 py-2.5 text-sm leading-relaxed">
                    Halo, selamat datang di Crazyfans. Ada yang ingin ditanyakan seputar produk custom atau status pesanan?
                </div>
            </div>
            <div class="flex flex-wrap gap-1.5">
                <button type="button" data-chat-chip="Berapa daftar harga kaos?" class="rounded-md border border-[#E5E5E5] bg-white px-2.5 py-1 text-xs font-medium hover:border-[#111111] cursor-pointer">Daftar harga</button>
                <button type="button" data-chat-chip="Apa perbedaan bahan 24s dan 30s?" class="rounded-md border border-[#E5E5E5] bg-white px-2.5 py-1 text-xs font-medium hover:border-[#111111] cursor-pointer">Jenis bahan</button>
                <button type="button" data-chat-chip="Bagaimana format berkas desain?" class="rounded-md border border-[#E5E5E5] bg-white px-2.5 py-1 text-xs font-medium hover:border-[#111111] cursor-pointer">Format desain</button>
                <button type="button" data-chat-chip="Bagaimana cara pesan dan bayar?" class="rounded-md border border-[#E5E5E5] bg-white px-2.5 py-1 text-xs font-medium hover:border-[#111111] cursor-pointer">Cara pesan &amp; bayar</button>
                <button type="button" data-chat-chip="Cek status pesanan CF-0001" class="rounded-md border border-[#E5E5E5] bg-white px-2.5 py-1 text-xs font-medium hover:border-[#111111] cursor-pointer">Cek status pesanan</button>
            </div>
        </div>

        <form id="cf-chat-form" class="p-3 bg-white border-t border-[#E5E5E5] space-y-2">
            <div class="flex items-center gap-2">
                <input id="cf-chat-input" type="text" placeholder="Ketik pertanyaan atau CF-0001..." class="input-cf !min-h-[38px] !py-1.5 !text-sm" maxlength="500" autocomplete="off">
                <button type="submit" class="inline-flex h-[38px] w-[38px] shrink-0 items-center justify-center rounded-md bg-[#DC2626] text-white hover:bg-[#B91C1C] cursor-pointer" aria-label="Kirim pesan">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
            </div>
            <a href="{{ $waAdminUrl }}" target="_blank" rel="noopener noreferrer"
               class="w-full inline-flex items-center justify-center gap-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold py-2 transition-colors">
                <span>Chat Admin via WhatsApp</span>
            </a>
        </form>
    </div>

    <div class="flex items-center gap-2 justify-end">
        <a href="{{ $waAdminUrl }}" target="_blank" rel="noopener noreferrer" title="Chat Admin via WhatsApp"
           class="inline-flex items-center gap-1.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-2.5 text-xs font-semibold shadow-md transition-colors">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.79 14.12c-.24.68-1.42 1.3-1.95 1.38-.5.07-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.93-4.38-.14-.2-1.18-1.57-1.18-3 0-1.43.75-2.13 1.02-2.42.27-.29.59-.36.79-.36h.57c.18 0 .43-.07.67.51.25.6.85 2.07.92 2.22.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.18-.31.39-.44.52-.15.15-.3.31-.13.6.17.29.77 1.27 1.65 2.05 1.13 1.01 2.09 1.32 2.38 1.47.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.14.27.1 1.72.81 2.02.96.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/></svg>
            <span class="hidden sm:inline">WhatsApp Admin</span>
        </a>
        <button id="cf-chat-toggle" type="button" aria-expanded="false" class="inline-flex items-center gap-2 rounded-full bg-[#111111] text-white px-4 py-2.5 text-xs sm:text-sm font-semibold shadow-md hover:bg-[#262626] cursor-pointer">
            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
            <span>Asisten</span>
        </button>
    </div>
</div>
