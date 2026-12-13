<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin — Crazyfans</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-[#111111]">
    <div class="min-h-screen grid lg:grid-cols-12">
        <div class="lg:col-span-5 flex flex-col justify-between p-6 sm:p-10 lg:p-14 border-r border-[#E5E5E5]">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-[#111111] text-white font-bold text-xs">CF</span>
                    <span class="font-bold text-lg tracking-tight">Crazyfans</span>
                </a>
                <a href="{{ route('home') }}" class="text-xs font-medium text-[#525252] hover:text-[#111111]">← Beranda</a>
            </div>

            <div class="w-full max-w-sm mx-auto my-12">
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Masuk Admin</h1>
                <p class="mt-2 text-sm text-[#525252] leading-relaxed">
                    Masuk ke panel pengelola untuk memproses pesanan, pembayaran DP/pelunasan, tahap produksi, katalog, dan basis pengetahuan chatbot.
                </p>

                @if ($errors->any())
                    <div class="mt-5 rounded-md border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-semibold text-[#404040] mb-1.5">Email Admin</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="input-cf" placeholder="admin@crazyfans.id">
                    </div>
                    <div>
                        <label for="password" class="block text-xs font-semibold text-[#404040] mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" required class="input-cf pr-16" placeholder="Masukkan kata sandi">
                            <button type="button" onclick="const i=document.getElementById('password'); i.type=i.type==='password'?'text':'password'; this.textContent=i.type==='password'?'Lihat':'Tutup';"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#525252] hover:text-[#111111] cursor-pointer">
                                Lihat
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn-dark w-full !min-h-[44px]">Masuk</button>
                </form>

                <div class="mt-6 pt-5 border-t border-[#E5E5E5] flex items-center justify-between text-xs text-[#737373]">
                    <span>Bukan admin?</span>
                    <a href="{{ route('lacak') }}" class="font-semibold text-[#111111] hover:text-[#DC2626] underline">Lacak Pesanan Pelanggan</a>
                </div>
            </div>

            <div class="text-xs text-[#737373]">
                Crazyfans Workshop · Kota Tegal
            </div>
        </div>

        <div class="hidden lg:flex lg:col-span-7 bg-[#F5F5F5] p-10 xl:p-14 flex-col justify-center">
            <div class="grid grid-cols-2 gap-4 max-w-2xl mx-auto w-full">
                <div class="aspect-square bg-white rounded-md border border-[#E5E5E5] overflow-hidden">
                    <img src="{{ asset('assets/mockups/kaos-oversize.jpg') }}" alt="Kaos Oversize Crazyfans" class="w-full h-full object-cover">
                </div>
                <div class="aspect-square bg-white rounded-md border border-[#E5E5E5] overflow-hidden">
                    <img src="{{ asset('assets/mockups/jaket-hoodie.jpg') }}" alt="Jaket Hoodie Crazyfans" class="w-full h-full object-cover">
                </div>
                <div class="aspect-square bg-white rounded-md border border-[#E5E5E5] overflow-hidden">
                    <img src="{{ asset('assets/mockups/kemeja-pdh.jpg') }}" alt="Kemeja PDH Bordir Crazyfans" class="w-full h-full object-cover">
                </div>
                <div class="aspect-square bg-white rounded-md border border-[#E5E5E5] overflow-hidden">
                    <img src="{{ asset('assets/mockups/bendera-kain.jpg') }}" alt="Bendera Kain Custom Crazyfans" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </div>
</body>
</html>
