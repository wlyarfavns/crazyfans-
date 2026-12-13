@extends('layouts.admin')

@section('title', 'Lamaran Kerja — Admin Crazyfans')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <h1 class="font-display text-2xl font-bold text-[#111111]">Lamaran Kerja</h1>
        <p class="mt-1 text-sm text-[#525252]">Daftar pelamar masuk dari halaman Karir Crazyfans.</p>
    </div>

    <div class="flex flex-wrap gap-2">
        @foreach (['' => 'Semua', 'baru' => 'Baru', 'ditinjau' => 'Ditinjau', 'interview' => 'Interview', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'] as $val => $label)
            @php $active = $status === $val; @endphp
            <a href="{{ $val === '' ? route('admin.lamaran.index') : route('admin.lamaran.index', ['status' => $val]) }}"
               class="px-3.5 py-1.5 rounded-md text-xs font-semibold border transition-colors {{ $active ? 'bg-[#111111] text-white border-[#111111]' : 'bg-white text-[#404040] border-[#E5E5E5] hover:border-[#111111]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>

<div class="card-cf overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FAFAFA] border-b border-[#E5E5E5] text-xs font-semibold text-[#525252]">
                <tr>
                    <th class="px-5 py-3.5">Pelamar</th>
                    <th class="px-5 py-3.5">Posisi</th>
                    <th class="px-5 py-3.5">Penempatan</th>
                    <th class="px-5 py-3.5">Berkas</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#EFEFEF]">
                @forelse ($lamaran as $row)
                    <tr class="hover:bg-[#FAFAFA]">
                        <td class="px-5 py-4 align-top">
                            <div class="font-semibold text-[#111111]">{{ $row->nama_lengkap }}</div>
                            <div class="text-xs text-[#525252]">WA: +62 {{ ltrim($row->nomor_wa, '0') }}</div>
                            @if ($row->kab_kota)
                                <div class="text-xs text-[#737373]">{{ $row->kab_kota }}</div>
                            @endif
                            @if (!empty($row->skills))
                                <div class="mt-1.5 flex flex-wrap gap-1">
                                    @foreach ($row->skills as $skill)
                                        <span class="rounded bg-[#F5F5F5] px-1.5 py-0.5 text-[10px] text-[#525252]">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="px-5 py-4 align-top">
                            <div class="font-medium text-[#111111]">{{ $row->lowongan?->judul ?? '-' }}</div>
                            <div class="text-xs text-[#737373]">{{ $row->lowongan?->departemen ?? '-' }}</div>
                            <div class="text-[11px] text-[#737373] mt-1">{{ $row->created_at?->translatedFormat('d M Y, H:i') }}</div>
                        </td>
                        <td class="px-5 py-4 align-top text-xs text-[#525252]">
                            {{ $row->lokasi_penempatan ?? '-' }}
                            @if ($row->gaji_diharapkan > 0)
                                <div class="mt-1 text-[#737373]">Harapan: Rp {{ number_format($row->gaji_diharapkan, 0, ',', '.') }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-4 align-top space-y-1 text-xs">
                            @if ($row->berkas_cv)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($row->berkas_cv) }}" target="_blank" class="block text-[#DC2626] font-semibold hover:underline">Lihat CV ↗</a>
                            @else
                                <span class="text-[#737373]">Tanpa CV</span>
                            @endif
                            @if ($row->berkas_pendukung)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($row->berkas_pendukung) }}" target="_blank" class="block text-[#111111] hover:underline">File Pendukung ↗</a>
                            @endif
                        </td>
                        <td class="px-5 py-4 align-top">
                            <form action="{{ route('admin.lamaran.status', $row) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="input-cf !min-h-[34px] !py-1 !text-xs w-auto">
                                    @foreach (['baru' => 'Baru', 'ditinjau' => 'Ditinjau', 'interview' => 'Interview', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'] as $val => $label)
                                        <option value="{{ $val }}" @selected($row->status === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-5 py-4 align-top text-right">
                            <form action="{{ route('admin.lamaran.destroy', $row) }}" method="POST" onsubmit="return confirm('Hapus lamaran ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-sm text-[#525252]">Belum ada lamaran kerja yang masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $lamaran->links() }}
</div>
@endsection
