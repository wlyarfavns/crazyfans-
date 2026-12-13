@props(['active' => 1])

@php
    $steps = [
        1 => ['label' => 'Pilih Produk', 'url' => route('produk.index')],
        2 => ['label' => 'Detail Produk', 'url' => null],
        3 => ['label' => 'Desain Sablon', 'url' => route('desain.index')],
        4 => ['label' => 'Data Pemesan', 'url' => route('pesan.create')],
        5 => ['label' => 'Konfirmasi', 'url' => null],
    ];
@endphp

<div class="mb-7 overflow-x-auto pb-1">
    <ol class="flex items-center min-w-max gap-2 sm:gap-3" aria-label="Tahapan pemesanan">
        @foreach ($steps as $num => $step)
            @php
                $done = $num < $active;
                $current = $num === (int) $active;
            @endphp
            <li class="flex items-center gap-2 sm:gap-3">
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold shrink-0
                        {{ $current ? 'bg-[#E63946] text-white' : ($done ? 'bg-[#14161C] text-white' : 'bg-[#EFECE6] text-[#66625B]') }}">
                        @if ($done)
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        @else
                            {{ $num }}
                        @endif
                    </span>
                    @if ($step['url'] && ($done || $current))
                        <a href="{{ $step['url'] }}" class="text-xs font-semibold {{ $current ? 'text-[#14161C]' : 'text-[#57534E] hover:text-[#14161C]' }}">{{ $step['label'] }}</a>
                    @else
                        <span class="text-xs font-semibold {{ $current ? 'text-[#14161C]' : 'text-[#78716C]' }}">{{ $step['label'] }}</span>
                    @endif
                </div>
                @if ($num < 5)
                    <span class="h-px w-6 sm:w-10 {{ $done ? 'bg-[#14161C]' : 'bg-[#E5E0D8]' }}"></span>
                @endif
            </li>
        @endforeach
    </ol>
</div>
