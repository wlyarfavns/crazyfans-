@extends('layouts.public')

@section('title', 'Editor Desain Kaos — Crazyfans')

@push('scripts')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Anton&family=Bangers&family=Bebas+Neue&family=Inter:wght@400;600;700&family=JetBrains+Mono:wght@400;700&family=Lobster&family=Montserrat:wght@400;700;900&family=Oswald:wght@400;600;700&family=Pacifico&family=Permanent+Marker&family=Playfair+Display:wght@400;700&family=Poppins:wght@400;600;700&family=Roboto:wght@400;700&display=swap">
    @vite(['resources/js/editor.js'])
@endpush

@section('content')
@php
    $front = $existing->get('depan');
    $back = $existing->get('belakang');
    $requestedColor = request()->string('warna')->trim()->toString();
    $initialColor = preg_match('/^#[0-9a-fA-F]{6}$/', $requestedColor)
        ? strtoupper($requestedColor)
        : ($front?->warna_kaos ?? $back?->warna_kaos ?? '#14161C');
    $cfWaLink = \App\Models\Pengaturan::ambil('whatsapp_link', config('crazyfans.whatsapp_link'));

    $fullSwatches = [
        ['nama' => 'Hitam Jet', 'hex' => '#14161C'],
        ['nama' => 'Putih Kapas', 'hex' => '#F7F7F5'],
        ['nama' => 'Abu Muda', 'hex' => '#D1D5DB'],
        ['nama' => 'Abu Mist', 'hex' => '#6B7280'],
        ['nama' => 'Charcoal', 'hex' => '#374151'],
        ['nama' => 'Merah Cabe', 'hex' => '#DC2626'],
        ['nama' => 'Merah Maroon', 'hex' => '#7F1D1D'],
        ['nama' => 'Navy', 'hex' => '#1E293B'],
        ['nama' => 'Biru Royal', 'hex' => '#1D4ED8'],
        ['nama' => 'Biru Langit', 'hex' => '#60A5FA'],
        ['nama' => 'Hijau Botol', 'hex' => '#14532D'],
        ['nama' => 'Army', 'hex' => '#4D5D3B'],
        ['nama' => 'Sage', 'hex' => '#9CA986'],
        ['nama' => 'Krem', 'hex' => '#E8DFD1'],
        ['nama' => 'Coklat Tua', 'hex' => '#4A2C1D'],
        ['nama' => 'Mustard', 'hex' => '#CA8A04'],
        ['nama' => 'Oranye', 'hex' => '#EA580C'],
        ['nama' => 'Lilac', 'hex' => '#A78BFA'],
    ];

    $textInkSwatches = [
        '#FFFFFF', '#111111', '#6B7280', '#DC2626', '#7F1D1D', '#EA580C',
        '#FACC15', '#16A34A', '#0284C7', '#1D4ED8', '#7C3AED', '#EC4899',
    ];

    $extraCliparts = [
        ['nama' => 'Hati', 'berkas' => 'assets/clipart/heart.svg'],
        ['nama' => 'Berlian', 'berkas' => 'assets/clipart/diamond.svg'],
        ['nama' => 'Api', 'berkas' => 'assets/clipart/flame.svg'],
        ['nama' => 'Ombak', 'berkas' => 'assets/clipart/wave.svg'],
        ['nama' => 'Segitiga', 'berkas' => 'assets/clipart/triangle.svg'],
        ['nama' => 'Heksagon', 'berkas' => 'assets/clipart/hexagon.svg'],
        ['nama' => 'Matahari', 'berkas' => 'assets/clipart/sun.svg'],
        ['nama' => 'Bulan', 'berkas' => 'assets/clipart/moon.svg'],
        ['nama' => 'Ceklis', 'berkas' => 'assets/clipart/check.svg'],
        ['nama' => 'Silang', 'berkas' => 'assets/clipart/cross.svg'],
    ];

    $existingPaths = $cliparts->pluck('berkas')->all();
    $allCliparts = collect($cliparts)->map(fn ($c) => ['nama' => $c->nama, 'berkas' => $c->berkas])->values();
    foreach ($extraCliparts as $ex) {
        if (! in_array($ex['berkas'], $existingPaths, true)) {
            $allCliparts->push($ex);
        }
    }

    $activeColorName = collect($fullSwatches)->firstWhere('hex', $initialColor)['nama'] ?? 'Kustom';
    $initCfg = $selectedProduk?->mockupConfig() ?? [
        'front' => asset('assets/mockups/kaos-base-shading.png'),
        'back' => asset('assets/mockups/kaos-back-shading.png'),
        'area' => ['left' => 28.5, 'top' => 24, 'width' => 43, 'height' => 54],
    ];
    $frontMask = $initCfg['front'];
    $backMask = $initCfg['back'];
    $area = $initCfg['area'];
@endphp

<div id="cf-editor"
     data-save-url="{{ route('desain.simpan') }}"
     data-upload-url="{{ route('desain.upload') }}"
     data-front-json="{{ $front?->data_json ?? '' }}"
     data-back-json="{{ $back?->data_json ?? '' }}"
     data-initial-color="{{ $initialColor }}"
     data-produk-id="{{ $selectedProduk?->id ?? '' }}"
     data-front-mask="{{ $frontMask }}"
     data-back-mask="{{ $backMask }}"
     class="bg-white border-b border-[#E5E5E5]">

    <div class="border-b border-[#E5E5E5] bg-white px-4 sm:px-6 h-14 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('produk.index') }}" class="text-xs font-semibold text-[#525252] hover:text-[#111111] shrink-0">← Kembali</a>
            <span class="h-4 w-px bg-[#E5E5E5] hidden sm:inline-block"></span>
            <div class="hidden sm:flex items-center gap-2 text-xs min-w-0">
                <span id="cf-header-color-dot" class="h-3 w-3 rounded-full border border-black/20 shrink-0" style="background-color: {{ $initialColor }}"></span>
                <span id="cf-header-product-name" class="font-semibold text-[#111111] truncate">{{ $selectedProduk?->nama_produk ?? 'Kaos Custom' }}</span>
                <span class="text-[#A3A3A3]">·</span>
                <span id="cf-header-size" class="font-semibold text-[#525252]">L</span>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <span id="cf-editor-status" class="hidden lg:inline text-xs text-[#737373] mr-1">Draf tersimpan otomatis</span>

            <div class="relative">
                <button id="cf-download-toggle" type="button" class="btn-outline !min-h-[36px] !py-1.5 !px-3.5 !text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                    <span>Unduh</span>
                </button>
                <div id="cf-download-menu" class="hidden absolute right-0 top-full mt-2 w-72 rounded-md border border-[#E5E5E5] bg-white shadow-lg p-4 z-50 space-y-3 text-xs">
                    <div class="font-bold text-[#111111]">Unduh Desain</div>
                    <div>
                        <label for="cf-export-format" class="block text-[#525252] mb-1">Format Berkas</label>
                        <select id="cf-export-format" class="input-cf !min-h-[36px] !py-1 !text-xs">
                            <option value="png">PNG (jernih / transparan)</option>
                            <option value="jpeg">JPEG (ukuran ringan)</option>
                            <option value="webp">WEBP (modern)</option>
                        </select>
                    </div>
                    <div>
                        <label for="cf-export-scope" class="block text-[#525252] mb-1">Isi Unduhan</label>
                        <select id="cf-export-scope" class="input-cf !min-h-[36px] !py-1 !text-xs">
                            <option value="mockup">Mockup Kaos + Desain</option>
                            <option value="design">Area Desain Saja</option>
                        </select>
                    </div>
                    <button id="cf-download-btn" type="button" class="btn-dark w-full !min-h-[36px] !py-1.5 !text-xs">Unduh Sisi Aktif</button>
                </div>
            </div>

            <button id="cf-save-btn" type="button" class="btn-primary !min-h-[36px] !py-1.5 !px-4 !text-xs">Simpan &amp; Lanjut Pesan</button>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row lg:min-h-[calc(100vh-152px)]">

        <aside class="bg-[#F5F5F5] border-b lg:border-b-0 lg:border-r border-[#E5E5E5] flex lg:flex-col lg:w-[76px] shrink-0 overflow-x-auto lg:overflow-visible" aria-label="Alat desain">
            <button type="button" data-panel-tab="produk" data-active="true" class="cf-studio-tab flex flex-col items-center justify-center gap-1 px-3 py-3 text-[11px] font-medium text-[#525252] hover:text-[#111111] transition-colors cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.5 4L3 7l2.5 5 2-1v9a1 1 0 001 1h7a1 1 0 001-1v-9l2 1L21 7l-3.5-3-2.5 1a3 3 0 01-6 0L6.5 4z"/></svg>
                <span>Produk</span>
            </button>
            <button type="button" data-panel-tab="unggah" data-active="false" class="cf-studio-tab flex flex-col items-center justify-center gap-1 px-3 py-3 text-[11px] font-medium text-[#525252] hover:text-[#111111] transition-colors cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0-12l-4 4m4-4l4 4"/></svg>
                <span>Unggah</span>
            </button>
            <button type="button" data-panel-tab="teks" data-active="false" class="cf-studio-tab flex flex-col items-center justify-center gap-1 px-3 py-3 text-[11px] font-medium text-[#525252] hover:text-[#111111] transition-colors cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5h16v2M9 20h6M12 5v15"/></svg>
                <span>Teks</span>
            </button>
            <button type="button" data-panel-tab="clipart" data-active="false" class="cf-studio-tab flex flex-col items-center justify-center gap-1 px-3 py-3 text-[11px] font-medium text-[#525252] hover:text-[#111111] transition-colors cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 14.5s1.5 2 3.5 2 3.5-2 3.5-2M9 10h.01M15 10h.01"/></svg>
                <span>Clip Art</span>
            </button>
            <button type="button" data-panel-tab="layer" data-active="false" class="cf-studio-tab flex flex-col items-center justify-center gap-1 px-3 py-3 text-[11px] font-medium text-[#525252] hover:text-[#111111] transition-colors cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l9 5-9 5-9-5 9-5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 13l9 5 9-5M3 17l9 5 9-5"/></svg>
                <span>Layer</span>
            </button>
            <button type="button" data-panel-tab="panduan" data-active="false" class="cf-studio-tab lg:mt-auto flex flex-col items-center justify-center gap-1 px-3 py-3 text-[11px] font-medium text-[#525252] hover:text-[#111111] transition-colors cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9a2.5 2.5 0 115 0c0 1.5-2.5 2-2.5 3.5m0 3.5h.01"/></svg>
                <span>Bantuan</span>
            </button>
        </aside>

        <section class="w-full lg:w-[310px] shrink-0 bg-white border-b lg:border-b-0 lg:border-r border-[#E5E5E5] p-5 overflow-y-auto lg:max-h-[calc(100vh-152px)]">

            <div data-panel-content="produk" class="space-y-5">
                <h2 class="font-bold text-base text-[#111111]">Produk</h2>

                <div>
                    <label for="cf-produk-select" class="block text-xs font-medium text-[#525252] mb-1.5">Model Kaos</label>
                    <select id="cf-produk-select" class="input-cf !text-xs font-semibold">
                        @foreach ($produkList as $p)
                            @php $cfg = $p->mockupConfig(); @endphp
                            <option value="{{ $p->id }}"
                                    data-nama="{{ $p->nama_produk }}"
                                    data-bahan="{{ $p->bahan }}"
                                    data-gsm="{{ $p->gsm }}"
                                    data-harga="{{ $p->harga_dasar }}"
                                    data-deskripsi="{{ $p->deskripsi_singkat }}"
                                    data-front-mask="{{ $cfg['front'] }}"
                                    data-back-mask="{{ $cfg['back'] }}"
                                    data-area-left="{{ $cfg['area']['left'] }}"
                                    data-area-top="{{ $cfg['area']['top'] }}"
                                    data-area-width="{{ $cfg['area']['width'] }}"
                                    data-area-height="{{ $cfg['area']['height'] }}"
                                    @selected($selectedProduk?->id === $p->id)>
                                {{ $p->nama_produk }} ({{ $p->kategori }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="font-medium text-[#525252]">Warna Kaos</span>
                        <span id="cf-color-name" class="font-semibold text-[#111111]">{{ $activeColorName }}</span>
                    </div>
                    <div class="grid grid-cols-6 gap-2" aria-label="Pilih warna kaos">
                        @foreach ($fullSwatches as $w)
                            <button type="button" data-swatch="{{ $w['hex'] }}" data-swatch-name="{{ $w['nama'] }}" title="{{ $w['nama'] }}"
                                    class="h-7 w-7 rounded-full border border-black/20 cursor-pointer"
                                    style="background-color: {{ $w['hex'] }}"></button>
                        @endforeach
                    </div>
                    <div class="mt-3 flex items-center justify-between gap-2 text-xs">
                        <label for="cf-custom-shirt-color" class="text-[#525252]">Warna bebas</label>
                        <input id="cf-custom-shirt-color" type="color" value="{{ $initialColor }}" class="h-7 w-12 rounded border border-[#D4D4D4] p-0.5 cursor-pointer bg-white">
                    </div>
                </div>

                <div>
                    <label for="cf-ukuran-select" class="block text-xs font-medium text-[#525252] mb-1.5">Ukuran Pratinjau</label>
                    <select id="cf-ukuran-select" class="input-cf !text-xs font-semibold">
                        @foreach (['S','M','L','XL','XXL','3XL'] as $u)
                            <option value="{{ $u }}" @selected($u === 'L')>{{ $u }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-4 border-t border-[#E5E5E5] space-y-2 text-xs">
                    <div class="flex justify-between gap-2">
                        <span class="text-[#737373]">Bahan</span>
                        <span id="cf-spec-bahan" class="font-medium text-[#111111] text-right">{{ $selectedProduk?->bahan ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-[#737373]">Ketebalan</span>
                        <span id="cf-spec-gsm" class="font-medium text-[#111111] whitespace-nowrap">{{ $selectedProduk?->gsm ? $selectedProduk->gsm . ' gsm' : '-' }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-[#737373]">Harga dasar</span>
                        <span id="cf-spec-harga" class="font-bold text-[#111111] whitespace-nowrap">Rp {{ number_format($selectedProduk?->harga_dasar ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <p id="cf-spec-desc" class="pt-2 text-[#525252] leading-relaxed">{{ $selectedProduk?->deskripsi_singkat ?? '' }}</p>
                </div>
            </div>

            <div data-panel-content="unggah" class="hidden space-y-4">
                <h2 class="font-bold text-base text-[#111111]">Unggah Gambar</h2>

                <label id="cf-dropzone" class="flex flex-col items-center justify-center rounded-lg border border-dashed border-[#A3A3A3] bg-[#FAFAFA] hover:border-[#111111] transition-colors p-6 text-center cursor-pointer">
                    <svg class="w-7 h-7 text-[#737373] mb-2" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0-12l-4 4m4-4l4 4"/></svg>
                    <span class="text-xs font-semibold text-[#111111]">Tarik &amp; lepas file di sini</span>
                    <span class="text-[11px] text-[#737373] mt-1">atau klik tombol di bawah</span>
                    <span class="mt-3 btn-dark !min-h-[34px] !py-1 !px-4 !text-xs">Cari File</span>
                    <input id="cf-upload-image" type="file" accept=".jpg,.jpeg,.png" class="hidden">
                </label>

                <div class="pt-3 border-t border-[#E5E5E5] text-xs space-y-1.5">
                    <div class="font-semibold text-[#111111]">Persyaratan file</div>
                    <ul class="list-disc list-inside text-[#525252] space-y-1">
                        <li>Format JPG, JPEG, atau PNG.</li>
                        <li>Ukuran maksimal 5 MB.</li>
                        <li>Gunakan PNG transparan untuk hasil paling rapi.</li>
                    </ul>
                </div>
            </div>

            <div data-panel-content="teks" class="hidden space-y-4">
                <h2 class="font-bold text-base text-[#111111]">Teks</h2>

                <div>
                    <label for="cf-text-input" class="block text-xs font-medium text-[#525252] mb-1">Isi Teks Baru</label>
                    <textarea id="cf-text-input" rows="2" class="input-cf !min-h-[64px] !text-xs" placeholder="Ketik teks di sini..."></textarea>
                    <button id="cf-add-text" type="button" class="btn-dark w-full mt-2 !min-h-[36px] !py-1.5 !text-xs">Tambahkan ke Desain</button>
                </div>

                <div id="cf-text-props" class="border-t border-[#E5E5E5] pt-4 space-y-3 opacity-50 pointer-events-none">
                    <div class="text-xs font-semibold text-[#111111]">Pengaturan Teks Aktif</div>

                    <div>
                        <label for="cf-font-family" class="block text-xs text-[#525252] mb-1">Font (16 Pilihan)</label>
                        <select id="cf-font-family" class="input-cf !min-h-[36px] !py-1 !text-xs">
                            <option value="Plus Jakarta Sans" style="font-family: 'Plus Jakarta Sans', sans-serif">Plus Jakarta Sans</option>
                            <option value="Inter" style="font-family: 'Inter', sans-serif">Inter</option>
                            <option value="Roboto" style="font-family: 'Roboto', sans-serif">Roboto</option>
                            <option value="Poppins" style="font-family: 'Poppins', sans-serif">Poppins</option>
                            <option value="Montserrat" style="font-family: 'Montserrat', sans-serif">Montserrat</option>
                            <option value="Oswald" style="font-family: 'Oswald', sans-serif">Oswald</option>
                            <option value="Bebas Neue" style="font-family: 'Bebas Neue', sans-serif">Bebas Neue</option>
                            <option value="Anton" style="font-family: 'Anton', sans-serif">Anton</option>
                            <option value="Playfair Display" style="font-family: 'Playfair Display', serif">Playfair Display</option>
                            <option value="Lobster" style="font-family: 'Lobster', cursive">Lobster</option>
                            <option value="Pacifico" style="font-family: 'Pacifico', cursive">Pacifico</option>
                            <option value="Permanent Marker" style="font-family: 'Permanent Marker', cursive">Permanent Marker</option>
                            <option value="Bangers" style="font-family: 'Bangers', cursive">Bangers</option>
                            <option value="JetBrains Mono" style="font-family: 'JetBrains Mono', monospace">JetBrains Mono</option>
                            <option value="Georgia" style="font-family: Georgia, serif">Georgia</option>
                            <option value="Courier New" style="font-family: 'Courier New', monospace">Courier New</option>
                        </select>
                    </div>

                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <label for="cf-font-size-range" class="text-[#525252]">Ukuran</label>
                            <span id="cf-font-size-val" class="font-semibold text-[#111111]">28 px</span>
                        </div>
                        <input id="cf-font-size-range" type="range" min="10" max="96" value="28" class="w-full accent-[#111111] cursor-pointer">
                        <input id="cf-font-size" type="hidden" value="28">
                    </div>

                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <label for="cf-char-spacing" class="text-[#525252]">Spasi Huruf</label>
                            <span id="cf-char-spacing-val" class="font-semibold text-[#111111]">0</span>
                        </div>
                        <input id="cf-char-spacing" type="range" min="-100" max="600" value="0" step="10" class="w-full accent-[#111111] cursor-pointer">
                    </div>

                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <label for="cf-line-height" class="text-[#525252]">Spasi Baris</label>
                            <span id="cf-line-height-val" class="font-semibold text-[#111111]">1.15</span>
                        </div>
                        <input id="cf-line-height" type="range" min="0.8" max="2.5" value="1.15" step="0.05" class="w-full accent-[#111111] cursor-pointer">
                    </div>

                    <div>
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="text-[#525252]">Warna Teks</span>
                            <input id="cf-text-color" type="color" value="#FFFFFF" class="h-6 w-10 rounded border border-[#D4D4D4] p-0.5 cursor-pointer bg-white">
                        </div>
                        <div class="grid grid-cols-6 gap-1.5">
                            @foreach ($textInkSwatches as $hex)
                                <button type="button" data-quick-text-color="{{ $hex }}" class="h-6 w-6 rounded-full border border-black/20 cursor-pointer" style="background-color: {{ $hex }}" title="{{ $hex }}"></button>
                            @endforeach
                        </div>
                    </div>

                    <div class="border-t border-[#E5E5E5] pt-3 space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <label for="cf-stroke-width" class="text-[#525252]">Outline (Garis Tepi)</label>
                            <input id="cf-stroke-color" type="color" value="#111111" class="h-6 w-10 rounded border border-[#D4D4D4] p-0.5 cursor-pointer bg-white">
                        </div>
                        <input id="cf-stroke-width" type="range" min="0" max="6" value="0" step="0.5" class="w-full accent-[#111111] cursor-pointer">
                    </div>

                    <div class="grid grid-cols-3 gap-1.5">
                        <button id="cf-bold-btn" type="button" class="btn-outline !min-h-[32px] !py-1 !text-xs font-bold">B</button>
                        <button id="cf-italic-btn" type="button" class="btn-outline !min-h-[32px] !py-1 !text-xs italic">I</button>
                        <button id="cf-underline-btn" type="button" class="btn-outline !min-h-[32px] !py-1 !text-xs underline">U</button>
                    </div>

                    <div class="grid grid-cols-3 gap-1.5">
                        <button type="button" data-align="left" class="btn-outline !min-h-[32px] !py-1 !text-xs">Kiri</button>
                        <button type="button" data-align="center" class="btn-outline !min-h-[32px] !py-1 !text-xs">Tengah</button>
                        <button type="button" data-align="right" class="btn-outline !min-h-[32px] !py-1 !text-xs">Kanan</button>
                    </div>
                </div>
            </div>

            <div data-panel-content="clipart" class="hidden space-y-4">
                <h2 class="font-bold text-base text-[#111111]">Clip Art ({{ $allCliparts->count() }})</h2>
                <input id="cf-clipart-search" type="search" placeholder="Cari clip art..." class="input-cf !min-h-[36px] !py-1 !text-xs">
                <div class="flex items-center justify-between text-xs">
                    <label for="cf-clipart-color" class="text-[#525252]">Ubah warna ikon terpilih</label>
                    <input id="cf-clipart-color" type="color" value="#111111" class="h-6 w-10 rounded border border-[#D4D4D4] p-0.5 cursor-pointer bg-white">
                </div>
                <div id="cf-clipart-grid" class="grid grid-cols-3 gap-2">
                    @foreach ($allCliparts as $c)
                        <button type="button" data-clipart="{{ asset($c['berkas']) }}" data-clipart-name="{{ strtolower($c['nama']) }}" title="{{ $c['nama'] }}"
                                class="rounded-md border border-[#E5E5E5] bg-[#FAFAFA] p-2.5 hover:border-[#111111] cursor-pointer flex flex-col items-center gap-1">
                            <img src="{{ asset($c['berkas']) }}" alt="{{ $c['nama'] }}" class="w-9 h-9 object-contain">
                            <span class="text-[10px] text-[#525252] truncate w-full text-center">{{ $c['nama'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div data-panel-content="layer" class="hidden space-y-4">
                <h2 class="font-bold text-base text-[#111111]">Layer &amp; Transformasi</h2>

                <div id="cf-obj-controls" class="space-y-3 border-b border-[#E5E5E5] pb-4 opacity-50 pointer-events-none">
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <label for="cf-obj-opacity" class="text-[#525252]">Transparansi</label>
                            <span id="cf-obj-opacity-val" class="font-semibold text-[#111111]">100%</span>
                        </div>
                        <input id="cf-obj-opacity" type="range" min="0.1" max="1" value="1" step="0.05" class="w-full accent-[#111111] cursor-pointer">
                    </div>

                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <label for="cf-obj-angle" class="text-[#525252]">Rotasi</label>
                            <span id="cf-obj-angle-val" class="font-semibold text-[#111111]">0°</span>
                        </div>
                        <input id="cf-obj-angle" type="range" min="-180" max="180" value="0" step="1" class="w-full accent-[#111111] cursor-pointer">
                    </div>

                    <div class="grid grid-cols-2 gap-1.5">
                        <button id="cf-flip-x" type="button" class="btn-outline !min-h-[32px] !py-1 !text-xs">Balik Horizontal</button>
                        <button id="cf-flip-y" type="button" class="btn-outline !min-h-[32px] !py-1 !text-xs">Balik Vertikal</button>
                        <button id="cf-center-h" type="button" class="btn-outline !min-h-[32px] !py-1 !text-xs">Tengah X</button>
                        <button id="cf-center-v" type="button" class="btn-outline !min-h-[32px] !py-1 !text-xs">Tengah Y</button>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <button id="cf-duplicate-btn" type="button" class="btn-outline !min-h-[34px] !py-1 !text-xs">Duplikat</button>
                    <button id="cf-delete-btn" type="button" class="btn-outline !min-h-[34px] !py-1 !text-xs !text-[#DC2626] hover:!border-[#DC2626]">Hapus</button>
                </div>

                <div id="cf-layer-list" class="space-y-1.5">
                    <p class="text-xs text-[#737373] py-2">Belum ada objek pada sisi ini.</p>
                </div>

                <button id="cf-clear-side" type="button" class="btn-outline w-full !min-h-[32px] !py-1 !text-xs !text-[#737373] hover:!text-[#DC2626] hover:!border-[#DC2626]">Kosongkan Sisi Ini</button>
            </div>

            <div data-panel-content="panduan" class="hidden space-y-4 text-xs text-[#525252]">
                <h2 class="font-bold text-base text-[#111111]">Bantuan</h2>
                <div class="space-y-3 leading-relaxed">
                    <p><strong class="text-[#111111]">Area cetak:</strong> Posisikan teks atau gambar di dalam kotak putus-putus pada bagian dada atau punggung kaos.</p>
                    <p><strong class="text-[#111111]">Unduh hasil:</strong> Klik tombol <strong>Unduh</strong> di kanan atas untuk menyimpan mockup kaos atau area desain saja dalam format PNG, JPEG, atau WEBP.</p>
                    <p><strong class="text-[#111111]">Edit teks:</strong> Klik dua kali teks langsung di kanvas untuk mengubah isi.</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-2">
                    <a href="{{ route('faq') }}" class="btn-outline !min-h-[34px] !py-1 !text-xs">FAQ</a>
                    <a href="{{ $cfWaLink }}" target="_blank" rel="noopener noreferrer" class="btn-dark !min-h-[34px] !py-1 !text-xs">Chat Admin</a>
                </div>
            </div>
        </section>

        <div class="flex-1 bg-[#F5F5F5] relative flex flex-col items-center justify-center p-4 sm:p-8 min-h-[500px] lg:min-h-[640px]">

            <div class="hidden sm:flex flex-col gap-1 bg-white border border-[#E5E5E5] rounded-md p-1 shadow-xs absolute left-4 top-6 z-10">
                <button id="cf-undo-btn" type="button" title="Undo" class="h-8 w-8 rounded flex items-center justify-center text-[#111111] hover:bg-[#F5F5F5] disabled:opacity-30 cursor-pointer disabled:cursor-not-allowed" disabled>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h11a5 5 0 010 10h-2M3 10l4-4m-4 4l4 4"/></svg>
                </button>
                <button id="cf-redo-btn" type="button" title="Redo" class="h-8 w-8 rounded flex items-center justify-center text-[#111111] hover:bg-[#F5F5F5] disabled:opacity-30 cursor-pointer disabled:cursor-not-allowed" disabled>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 10H10a5 5 0 000 10h2m9-10l-4-4m4 4l-4 4"/></svg>
                </button>
                <div class="h-px bg-[#E5E5E5] mx-1"></div>
                <button id="cf-zoom-in" type="button" title="Perbesar" class="h-8 w-8 rounded flex items-center justify-center text-[#111111] hover:bg-[#F5F5F5] cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6"/></svg>
                </button>
                <button id="cf-zoom-out" type="button" title="Perkecil" class="h-8 w-8 rounded flex items-center justify-center text-[#111111] hover:bg-[#F5F5F5] cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6"/></svg>
                </button>
                <button id="cf-zoom-reset" type="button" title="Reset zoom" class="h-8 w-8 rounded flex items-center justify-center text-[10px] font-bold text-[#525252] hover:bg-[#F5F5F5] cursor-pointer">1:1</button>
            </div>

            <div id="cf-stage-wrap" class="transition-transform duration-150 origin-center">
                <div class="relative w-[360px] sm:w-[460px] max-w-full aspect-square select-none">
                    <div id="cf-shirt-tint"
                         class="absolute inset-0 pointer-events-none transition-colors duration-150"
                         style="background-color: {{ $initialColor }}; -webkit-mask-image: url('{{ $frontMask }}'); mask-image: url('{{ $frontMask }}'); -webkit-mask-size: contain; mask-size: contain; -webkit-mask-repeat: no-repeat; mask-repeat: no-repeat; -webkit-mask-position: center; mask-position: center;">
                    </div>
                    <img id="cf-shirt-shading"
                         src="{{ $frontMask }}"
                         alt="Mockup kaos"
                         class="absolute inset-0 w-full h-full object-contain pointer-events-none mix-blend-multiply"
                         style="filter: brightness(1.62) contrast(1.08);">

                    <div id="cf-print-area" class="absolute border border-dashed border-[#DC2626]/55 hover:border-[#DC2626] transition-all flex items-center justify-center"
                         style="left: {{ $area['left'] }}%; top: {{ $area['top'] }}%; width: {{ $area['width'] }}%; height: {{ $area['height'] }}%;">
                        <canvas id="cf-canvas" width="200" height="250"></canvas>
                    </div>
                </div>
            </div>

            <div class="mt-2 flex items-center gap-2 text-xs text-[#737373]">
                <span id="cf-side-badge" class="font-medium text-[#111111]">Depan</span>
                <span>·</span>
                <span id="cf-zoom-label">100%</span>
            </div>

            <div class="flex flex-row lg:flex-col gap-2 lg:absolute lg:right-4 lg:top-1/2 lg:-translate-y-1/2 z-10 mt-4 lg:mt-0">
                <button type="button" data-side="depan" data-active="true" class="cf-side-card w-20 rounded-md border border-[#E5E5E5] bg-white p-1.5 text-center cursor-pointer transition-colors">
                    <div class="relative aspect-square bg-[#F5F5F5] rounded-sm overflow-hidden flex items-center justify-center">
                        <div id="cf-thumb-front-tint" class="cf-thumb-tint absolute inset-0"
                             style="background-color: {{ $initialColor }}; -webkit-mask-image: url('{{ $frontMask }}'); mask-image: url('{{ $frontMask }}'); -webkit-mask-size: contain; mask-size: contain; -webkit-mask-repeat: no-repeat; mask-repeat: no-repeat; -webkit-mask-position: center; mask-position: center;">
                        </div>
                        <img id="cf-thumb-front-img" src="{{ $frontMask }}" alt="" class="absolute inset-0 w-full h-full object-contain mix-blend-multiply" style="filter: brightness(1.62) contrast(1.08);">
                        <img id="cf-preview-front" src="{{ $front?->berkas_pratinjau ? Storage::disk('public')->url($front->berkas_pratinjau) : '' }}" alt="Pratinjau depan" class="relative z-10 w-[43%] h-[54%] object-contain {{ $front?->berkas_pratinjau ? '' : 'hidden' }}">
                    </div>
                    <span class="block mt-1 text-[11px] font-medium text-[#111111]">Depan</span>
                </button>
                <button type="button" data-side="belakang" data-active="false" class="cf-side-card w-20 rounded-md border border-[#E5E5E5] bg-white p-1.5 text-center cursor-pointer transition-colors">
                    <div class="relative aspect-square bg-[#F5F5F5] rounded-sm overflow-hidden flex items-center justify-center">
                        <div id="cf-thumb-back-tint" class="cf-thumb-tint absolute inset-0"
                             style="background-color: {{ $initialColor }}; -webkit-mask-image: url('{{ $backMask }}'); mask-image: url('{{ $backMask }}'); -webkit-mask-size: contain; mask-size: contain; -webkit-mask-repeat: no-repeat; mask-repeat: no-repeat; -webkit-mask-position: center; mask-position: center;">
                        </div>
                        <img id="cf-thumb-back-img" src="{{ $backMask }}" alt="" class="absolute inset-0 w-full h-full object-contain mix-blend-multiply" style="filter: brightness(1.62) contrast(1.08);">
                        <img id="cf-preview-back" src="{{ $back?->berkas_pratinjau ? Storage::disk('public')->url($back->berkas_pratinjau) : '' }}" alt="Pratinjau belakang" class="relative z-10 w-[43%] h-[54%] object-contain {{ $back?->berkas_pratinjau ? '' : 'hidden' }}">
                    </div>
                    <span class="block mt-1 text-[11px] font-medium text-[#111111]">Belakang</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
