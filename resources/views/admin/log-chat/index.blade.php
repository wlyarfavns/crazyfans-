@extends('layouts.admin')

@section('title', 'Log Percakapan Chatbot — Admin Crazyfans')

@section('content')
<div class="mb-6">
    <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight">Log Percakapan Chatbot</h1>
    <p class="mt-1 text-sm text-[#66625B]">Pantau pertanyaan pelanggan, sumber dokumen, dan skor kemiripan untuk evaluasi kualitas.</p>
</div>

<form action="{{ route('admin.log-chat.index') }}" method="GET" class="card-cf p-4 mb-5 flex flex-wrap gap-3 items-center">
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari pertanyaan atau jawaban..." class="input-cf flex-1 min-w-[200px]">
    <label class="inline-flex items-center gap-2 text-xs font-medium text-[#57534E] px-2">
        <input type="checkbox" name="dialihkan" value="1" @checked($dialihkan)>
        Dialihkan ke admin
    </label>
    <button type="submit" class="btn-dark !py-2.5">Cari</button>
</form>

<div class="card-cf overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F3EFE9] border-b border-[#E5E0D8] text-xs font-semibold text-[#57534E]">
                <tr>
                    <th class="px-4 py-3">Pertanyaan</th>
                    <th class="px-4 py-3">Jawaban</th>
                    <th class="px-4 py-3">Dokumen Terpakai</th>
                    <th class="px-4 py-3 text-right">Skor</th>
                    <th class="px-4 py-3">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E0D8]">
                @forelse ($logs as $log)
                    <tr class="align-top hover:bg-[#FAF8F5]">
                        <td class="px-4 py-3.5 max-w-[220px] font-medium text-xs leading-relaxed">{{ $log->pertanyaan }}</td>
                        <td class="px-4 py-3.5 max-w-[300px] text-xs leading-relaxed {{ $log->dialihkan_ke_admin ? 'text-[#92400E]' : 'text-[#44403C]' }}">{{ $log->jawaban }}</td>
                        <td class="px-4 py-3.5 text-xs">
                            @if ($log->dialihkan_ke_admin)
                                <span class="badge-cf badge-batal">Dialihkan ke admin</span>
                            @endif
                            @foreach ($log->dokumen_terpakai ?? [] as $dok)
                                <span class="inline-block rounded-full bg-[#F3EFE9] px-2.5 py-0.5 text-[11px] font-medium mt-1">{{ $dok }}</span>
                            @endforeach
                        </td>
                        <td class="px-4 py-3.5 text-right font-display font-bold text-xs {{ ($log->skor ?? 0) >= 0.55 ? 'text-emerald-700' : 'text-[#E63946]' }}">
                            {{ $log->skor !== null ? number_format($log->skor * 100, 0) . '%' : '-' }}
                        </td>
                        <td class="px-4 py-3.5 text-xs text-[#66625B] whitespace-nowrap">{{ $log->waktu->format('d M Y · H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-sm text-[#66625B]">Belum ada log percakapan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($logs->hasPages())
        <div class="px-4 py-3 border-t border-[#E5E0D8]">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
