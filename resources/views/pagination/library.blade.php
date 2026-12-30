@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman" class="flex flex-col items-center justify-between gap-4 sm:flex-row">
        <p class="text-[13px] text-stone">
            Halaman
            <span class="font-mono text-xs text-ink">{{ $paginator->currentPage() }}</span>
            dari
            <span class="font-mono text-xs text-ink">{{ $paginator->lastPage() }}</span>
        </p>

        <div class="flex items-center gap-1.5">
            {{-- Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span
                    class="inline-flex size-10 cursor-not-allowed items-center justify-center rounded-[2px] border border-line bg-canvas text-stone/40"
                    aria-disabled="true"
                    aria-label="Halaman sebelumnya tidak tersedia"
                >
                    <x-icon name="chevron-left" class="size-4" />
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    class="inline-flex size-10 items-center justify-center rounded-[2px] border border-line-strong bg-paper text-ink transition-colors hover:border-forest hover:text-forest"
                    aria-label="Halaman sebelumnya"
                >
                    <x-icon name="chevron-left" class="size-4" />
                </a>
            @endif

            {{-- Nomor halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex size-10 items-center justify-center font-mono text-xs text-stone" aria-hidden="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span
                                class="inline-flex size-10 items-center justify-center rounded-[2px] border border-forest bg-forest font-mono text-xs font-medium text-[#FAF9F6]"
                                aria-current="page"
                                aria-label="Halaman {{ $page }}, halaman saat ini"
                            >{{ $page }}</span>
                        @else
                            <a
                                href="{{ $url }}"
                                class="inline-flex size-10 items-center justify-center rounded-[2px] border border-line-strong bg-paper font-mono text-xs text-ink transition-colors hover:border-forest hover:text-forest"
                                aria-label="Buka halaman {{ $page }}"
                            >{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Berikutnya --}}
            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    class="inline-flex size-10 items-center justify-center rounded-[2px] border border-line-strong bg-paper text-ink transition-colors hover:border-forest hover:text-forest"
                    aria-label="Halaman berikutnya"
                >
                    <x-icon name="chevron-right" class="size-4" />
                </a>
            @else
                <span
                    class="inline-flex size-10 cursor-not-allowed items-center justify-center rounded-[2px] border border-line bg-canvas text-stone/40"
                    aria-disabled="true"
                    aria-label="Halaman berikutnya tidak tersedia"
                >
                    <x-icon name="chevron-right" class="size-4" />
                </span>
            @endif
        </div>
    </nav>
@endif
