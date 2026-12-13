@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-[#E5E5E5]">
        <div class="text-xs text-[#525252]">
            Menampilkan
            <span class="font-semibold text-[#111111]">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-[#111111]">{{ $paginator->lastItem() }}</span>
            dari <span class="font-semibold text-[#111111]">{{ $paginator->total() }}</span> data
        </div>

        <div class="inline-flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-8 items-center justify-center rounded-md border border-[#E5E5E5] bg-[#FAFAFA] px-2.5 text-xs text-[#A3A3A3] cursor-not-allowed">← Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex h-8 items-center justify-center rounded-md border border-[#E5E5E5] bg-white px-2.5 text-xs font-medium text-[#111111] hover:border-[#111111]">← Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex h-8 w-8 items-center justify-center text-xs text-[#737373]">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex h-8 min-w-[32px] items-center justify-center rounded-md bg-[#111111] px-2 text-xs font-semibold text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="inline-flex h-8 min-w-[32px] items-center justify-center rounded-md border border-[#E5E5E5] bg-white px-2 text-xs font-medium text-[#404040] hover:border-[#111111] hover:text-[#111111]">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex h-8 items-center justify-center rounded-md border border-[#E5E5E5] bg-white px-2.5 text-xs font-medium text-[#111111] hover:border-[#111111]">Berikutnya →</a>
            @else
                <span class="inline-flex h-8 items-center justify-center rounded-md border border-[#E5E5E5] bg-[#FAFAFA] px-2.5 text-xs text-[#A3A3A3] cursor-not-allowed">Berikutnya →</span>
            @endif
        </div>
    </nav>
@endif
