@extends('layouts.admin')

@section('title', 'Basis Pengetahuan Chatbot — Admin Crazyfans')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight">Basis Pengetahuan Chatbot</h1>
        <p class="mt-1 text-sm text-[#66625B]">
            Dokumen acuan resmi untuk jawaban asisten Crazyfans.
            @if ($lastReindex)
                Indeks terakhir diperbarui: <strong>{{ $lastReindex }}</strong> ({{ $lastStatus ?? '-' }}).
            @else
                Indeks belum pernah diperbarui.
            @endif
        </p>
    </div>
    <form action="{{ route('admin.pengetahuan.reindex') }}" method="POST">
        @csrf
        <button type="submit" class="btn-primary">Perbarui Indeks</button>
    </form>
</div>

<section class="card-cf p-5 mb-6">
    <h2 class="font-display font-bold text-base mb-4">Tambah Dokumen Baru</h2>
    <form action="{{ route('admin.pengetahuan.store') }}" method="POST" class="space-y-3">
        @csrf
        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label for="judul_baru" class="block text-xs font-semibold text-[#44403C] mb-1">Judul</label>
                <input id="judul_baru" name="judul" type="text" required class="input-cf" placeholder="Contoh: Ketentuan Sablon Plastisol">
            </div>
            <div>
                <label for="kategori_baru" class="block text-xs font-semibold text-[#44403C] mb-1">Kategori</label>
                <select id="kategori_baru" name="kategori" required class="input-cf">
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat }}">{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label for="isi_baru" class="block text-xs font-semibold text-[#44403C] mb-1">Isi Dokumen</label>
            <textarea id="isi_baru" name="isi" rows="3" required class="input-cf" placeholder="Tulis jawaban resmi secara singkat dan jelas..."></textarea>
        </div>
        <button type="submit" class="btn-dark !py-2">Simpan Dokumen</button>
    </form>
</section>

<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <form action="{{ route('admin.pengetahuan.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau isi dokumen..." class="input-cf !min-h-[38px] !py-1.5 !text-xs w-56">
        <select name="kategori" onchange="this.form.submit()" class="input-cf !min-h-[38px] !py-1.5 !text-xs w-auto">
            <option value="Semua">Semua Kategori</option>
            @foreach ($kategoriList as $kat)
                <option value="{{ $kat }}" @selected($kategori === $kat)>{{ $kat }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-dark !min-h-[38px] !py-1.5 !px-3.5 !text-xs">Cari</button>
    </form>
</div>

<div class="space-y-4">
    @foreach ($dokumen as $dok)
        <article class="card-cf p-5">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                <div>
                    <span class="badge-cf bg-[#FEF3C7] text-[#92400E]">{{ $dok->kategori }}</span>
                    <h3 class="mt-2 font-display font-bold text-base">{{ $dok->judul }}</h3>
                    <p class="text-[11px] text-[#66625B] mt-0.5">Diperbarui {{ $dok->diperbarui?->format('d M Y · H:i') ?? $dok->updated_at->format('d M Y · H:i') }}</p>
                </div>  
                <form action="{{ route('admin.pengetahuan.destroy', $dok) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-outline !min-h-[36px] !py-1 !px-3 !text-xs !text-[#E63946] hover:!border-[#E63946]">Hapus</button>
                </form>
            </div>

            <details class="group">
                <summary class="text-xs font-semibold text-[#44403C] cursor-pointer hover:text-[#E63946]">Lihat / Edit Isi Dokumen</summary>
                <form action="{{ route('admin.pengetahuan.update', $dok) }}" method="POST" class="mt-3 pt-3 border-t border-[#E5E0D8] space-y-3">
                    @csrf
                    @method('PUT')
                    <div class="grid sm:grid-cols-2 gap-3">
                        <input name="judul" type="text" value="{{ $dok->judul }}" required class="input-cf !min-h-[40px] !text-sm">
                        <select name="kategori" required class="input-cf !min-h-[40px] !text-sm">
                            @foreach ($kategoriList as $kat)
                                <option value="{{ $kat }}" @selected($dok->kategori === $kat)>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <textarea name="isi" rows="4" required class="input-cf !text-sm">{{ $dok->isi }}</textarea>
                    <button type="submit" class="btn-dark !min-h-[38px] !py-1.5 !text-xs">Simpan Perubahan</button>
                </form>
            </details>
        </article>
    @endforeach
</div>

<div class="mt-6">
    {{ $dokumen->links() }}
</div>
@endsection
