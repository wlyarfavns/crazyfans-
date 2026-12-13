<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Backoffice — Crazyfans</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F4F4F5] text-[#111111] flex flex-col">
    <main class="flex-1 flex flex-col items-center justify-center px-4 py-12">
        <div class="w-full max-w-[390px]">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-7 group">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-[#111111] text-white font-bold text-xs tracking-wide">CF</span>
                <span class="font-extrabold text-[17px] tracking-tight text-[#111111]">CRAZYFANS</span>
                <span class="h-3.5 w-px bg-[#D4D4D8]"></span>
                <span class="text-xs font-medium text-[#71717A] group-hover:text-[#111111] transition-colors">Backoffice</span>
            </a>

            <div class="bg-white border border-[#E4E4E7] rounded-xl p-7 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <h1 class="text-xl font-bold tracking-tight text-[#111111]">Masuk</h1>
                <p class="mt-1 text-[13px] text-[#71717A]">Akses khusus admin workshop.</p>

                @if ($errors->any())
                    <div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-medium text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-[#3F3F46] mb-1.5">Email</label>
                        <input id="email"
                               name="email"
                               type="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="admin@crazyfans.id"
                               class="w-full h-10 rounded-lg border border-[#D4D4D8] bg-white px-3 text-sm text-[#111111] placeholder:text-[#A1A1AA] focus:border-[#111111] focus:outline-none focus:ring-2 focus:ring-[#111111]/10 transition-colors">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-[#3F3F46] mb-1.5">Kata sandi</label>
                        <div class="relative">
                            <input id="password"
                                   name="password"
                                   type="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="w-full h-10 rounded-lg border border-[#D4D4D8] bg-white pl-3 pr-10 text-sm text-[#111111] placeholder:text-[#A1A1AA] focus:border-[#111111] focus:outline-none focus:ring-2 focus:ring-[#111111]/10 transition-colors">
                            <button type="button"
                                    id="toggle-password"
                                    aria-label="Tampilkan kata sandi"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[#71717A] hover:text-[#111111] p-1 cursor-pointer">
                                <svg id="eye-open" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <svg id="eye-closed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full h-10 mt-1 rounded-lg bg-[#111111] hover:bg-[#27272A] text-white text-sm font-semibold transition-colors cursor-pointer">
                        Masuk
                    </button>
                </form>
            </div>

            <div class="mt-5 px-1 flex items-center justify-between text-xs text-[#71717A]">
                <a href="{{ route('home') }}" class="hover:text-[#111111] transition-colors">&larr; Beranda</a>
                <a href="{{ route('lacak') }}" class="hover:text-[#111111] transition-colors">Lacak pesanan</a>
            </div>
        </div>
    </main>

    <footer class="py-5 text-center text-[11px] text-[#A1A1AA]">
        Crazyfans Workshop &middot; Kota Tegal
    </footer>

    <script>
        document.getElementById('toggle-password')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            const open = document.getElementById('eye-open');
            const closed = document.getElementById('eye-closed');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            open.classList.toggle('hidden', show);
            closed.classList.toggle('hidden', !show);
            this.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    </script>
</body>
</html>
