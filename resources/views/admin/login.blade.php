<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin — Crazyfans</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF8F5] text-[#14161C] flex items-center justify-center p-4">
    <div class="w-full max-w-sm card-cf p-8">
        <div class="text-center mb-6">
            <span class="mx-auto inline-flex h-11 w-11 items-center justify-center rounded-xl bg-[#14161C] text-white font-display font-bold text-base">CF</span>
            <h1 class="mt-4 font-display text-xl font-bold">Panel Admin Crazyfans</h1>
            <p class="mt-1 text-xs text-[#66625B]">Masuk untuk mengelola pesanan, produksi, dan basis pengetahuan chatbot.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-[#44403C] mb-1.5">Email Admin</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="input-cf" placeholder="admin@crazyfans.id">
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold text-[#44403C] mb-1.5">Kata Sandi</label>
                <input id="password" name="password" type="password" required class="input-cf" placeholder="Masukkan kata sandi">
            </div>
            <button type="submit" class="btn-primary w-full">Masuk</button>
        </form>

        <p class="mt-6 text-center text-[11px] text-[#66625B]">
            <a href="{{ route('home') }}" class="hover:text-[#14161C] underline">← Kembali ke situs publik</a>
        </p>
    </div>
</body>
</html>
