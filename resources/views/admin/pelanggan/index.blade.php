@extends('layouts.admin')

@section('title', 'Data Pelanggan — Admin Crazyfans')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight">Data Pelanggan</h1>
        <p class="mt-1 text-sm text-[#66625B]">Daftar kontak pelanggan yang tercatat dari pesanan web maupun WhatsApp.</p>
    </div>
    <form action="{{ route('admin.pelanggan.index') }}" method="GET" class="flex gap-2">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau WhatsApp..." class="input-cf !min-h-[40px] !py-1.5 !text-xs w-56">
        <button type="submit" class="btn-dark !min-h-[40px] !py-1.5 !px-4 !text-xs">Cari</button>
    </form>
</div>

<div class="card-cf overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#FAF8F5] border-b border-[#E5E0D8] text-xs font-semibold text-[#66625B]">
                <tr>
                    <th class="px-5 py-3">Nama Pelanggan</th>
                    <th class="px-5 py-3">WhatsApp</th>
                    <th class="px-5 py-3 text-center">Jumlah Order</th>
                    <th class="px-5 py-3 text-right">Total Transaksi</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E0D8]">
                @forelse ($pelanggan as $row)
                    <tr class="hover:bg-[#FAF8F5]">
                        <td class="px-5 py-3.5 font-semibold">{{ $row->nama }}</td>
                        <td class="px-5 py-3.5 text-[#57534E]">{{ $row->nomor_telepon }}</td>
                        <td class="px-5 py-3.5 text-center font-semibold">{{ $row->pesanan_count }}</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-xs">Rp {{ number_format((int) ($row->pesanan_sum_total_tagihan ?? 0), 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <details class="inline-block text-left">
                                <summary class="btn-outline !min-h-[32px] !py-1 !px-3 !text-xs cursor-pointer list-none">Edit</summary>
                                <form action="{{ route('admin.pelanggan.update', $row) }}" method="POST" class="mt-2 card-cf p-3 space-y-2 w-60 text-left">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="nama" value="{{ $row->nama }}" required class="input-cf !min-h-[36px] !py-1 !text-xs">
                                    <input type="text" name="nomor_telepon" value="{{ $row->nomor_telepon }}" required class="input-cf !min-h-[36px] !py-1 !text-xs">
                                    <button type="submit" class="btn-primary w-full !min-h-[34px] !py-1 !text-xs">Simpan</button>
                                </form>
                            </details>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-xs text-[#66625B]">Belum ada data pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($pelanggan->hasPages())
    <div class="mt-5">{{ $pelanggan->links() }}</div>
@endif
@endsection
