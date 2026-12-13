@extends('layouts.admin')

@section('title', 'Daftar Pesanan — Admin Crazyfans')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight">Daftar Pesanan</h1>
        <p class="mt-1 text-sm text-[#66625B]">Kelola pesanan dari formulir web maupun WhatsApp dalam satu tempat.</p>
    </div>
    <a href="{{ route('admin.pesanan.create') }}" class="btn-primary">+ Tambah Pesanan</a>
</div>

<form action="{{ route('admin.pesanan.index') }}" method="GET" class="card-cf p-4 mb-5 flex flex-wrap gap-3 items-center">
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode pesanan, nama, atau nomor WA..." class="input-cf flex-1 min-w-[200px]">
    <select name="status" class="input-cf !w-auto min-w-[150px]">
        <option value="">Semua Pembayaran</option>
        <option value="belum_bayar" @selected($status === 'belum_bayar')>Belum Bayar</option>
        <option value="dp" @selected($status === 'dp')>DP</option>
        <option value="lunas" @selected($status === 'lunas')>Lunas</option>
    </select>
    <select name="tahap" class="input-cf !w-auto min-w-[140px]">
        <option value="0">Semua Tahap</option>
        @foreach ($tahapan as $t)
            <option value="{{ $t->id }}" @selected($tahapId === $t->id)>{{ $t->nama_tahapan }}</option>
        @endforeach
    </select>
    <label class="inline-flex items-center gap-2 text-xs font-medium text-[#57534E] px-2">
        <input type="checkbox" name="batal" value="1" @checked($batal)>
        Dibatalkan
    </label>
    <button type="submit" class="btn-dark !py-2.5">Filter</button>
</form>

<div class="card-cf overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F3EFE9] border-b border-[#E5E0D8] text-xs font-semibold text-[#57534E]">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Sumber</th>
                    <th class="px-4 py-3">Pembayaran</th>
                    <th class="px-4 py-3">Tahap</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E0D8]">
                @forelse ($pesanan as $p)
                    <tr class="hover:bg-[#FAF8F5]">
                        <td class="px-4 py-3.5 font-display font-bold text-xs">
                            <a href="{{ route('admin.pesanan.show', $p) }}" class="text-[#E63946] hover:underline">{{ $p->kode_pesanan }}</a>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="font-semibold">{{ $p->pelanggan->nama }}</div>
                            <div class="text-xs text-[#66625B]">{{ $p->produk->nama_produk }} · {{ $p->jumlah }} pcs</div>
                        </td>
                        <td class="px-4 py-3.5"><x-status-badge :status="$p->sumber_pesanan" /></td>
                        <td class="px-4 py-3.5">
                            @if ($p->dibatalkan_pada)
                                <x-status-badge status="batal" />
                            @else
                                <x-status-badge :status="$p->status_pembayaran" />
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-xs font-semibold text-[#44403C]">{{ $p->tahapanSaatIni?->nama_tahapan ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-right font-semibold text-xs">Rp {{ number_format($p->total_tagihan, 0, ',', '.') }}</td>
                        <td class="px-4 py-3.5 text-xs text-[#66625B]">{{ $p->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-sm text-[#66625B]">Tidak ada pesanan yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($pesanan->hasPages())
        <div class="px-4 py-3 border-t border-[#E5E0D8]">{{ $pesanan->links() }}</div>
    @endif
</div>
@endsection
