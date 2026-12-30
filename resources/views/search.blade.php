@php
    $warningPanelClass = 'flex items-start gap-4 rounded-[3px] border border-warning-line bg-warning-soft p-5 text-[#6B470E] sm:p-6';
    $exampleChipClass = 'inline-flex min-h-8 cursor-pointer items-center gap-[0.3rem] rounded-[2px] border border-line bg-paper px-[0.65rem] py-[0.3rem] text-left font-mono text-[0.6875rem] leading-[1.35] text-stone transition-colors duration-150 hover:border-forest hover:bg-forest-tint hover:text-forest';
    $chipClass = 'inline-flex max-w-full items-center rounded-[2px] border border-[#C9D5CC] bg-forest-tint px-[0.65rem] py-[0.32rem] font-mono text-xs font-medium leading-[1.4] text-forest [overflow-wrap:anywhere]';
@endphp

<x-layouts.public
    title="Pencarian Semantik"
    description="Cari buku berdasarkan makna topik atau gagasan dengan pencarian semantik Ruang Baca."
>
    <section class="border-b border-line bg-paper">
        <div class="mx-auto max-w-[1240px] px-5 pb-10 pt-7 sm:px-8 lg:pb-12 lg:pt-9">
            <nav aria-label="Remah roti" class="flex items-center gap-2 text-xs text-stone">
                <a href="{{ route('home') }}" class="transition-colors hover:text-forest">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page" class="text-ink">Pencarian semantik</span>
            </nav>

            <div class="mt-5 max-w-[720px]">
                <h1 class="font-serif text-[2.5rem] font-semibold leading-[1.05] tracking-[-0.028em] text-ink sm:text-[3.1rem]">
                    Pencarian semantik
                </h1>
                <p class="mt-3 max-w-[58ch] text-[15px] leading-[1.75] text-stone">
                    Tuliskan topik atau gambaran isi yang Anda cari. Kami mencocokkan makna pertanyaan Anda dengan abstrak setiap buku di koleksi.
                </p>
            </div>

            <div class="mt-7 max-w-[760px]">
                <x-search-form :value="$query" variant="page" />
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1240px] px-5 py-9 sm:px-8 lg:py-12">
        {{-- Validasi input kosong / terlalu panjang --}}
        @if ($errorMessage)
            <div class="{{ $warningPanelClass }}" role="alert">
                <x-icon name="alert-triangle" class="mt-0.5 size-5" />
                <div class="min-w-0 flex-1">
                    <h2 class="font-serif text-xl font-semibold leading-snug text-ink">Kata kunci belum lengkap</h2>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#6B470E]">{{ $errorMessage }}</p>
                </div>
            </div>
        @endif

        {{-- Belum ada pencarian: ajakan mulai dengan contoh --}}
        @if (! $hasSearched && ! $errorMessage)
            <div class="max-w-[820px] rounded-[3px] border border-line bg-paper p-6 sm:p-8">
                <p class="font-mono text-[11px] leading-none text-stone">panduan singkat</p>
                <h2 class="mt-3 font-serif text-[1.75rem] font-semibold leading-tight tracking-[-0.018em] text-ink">
                    Mulai dari satu topik atau gagasan.
                </h2>
                <p class="mt-3 max-w-[62ch] text-[15px] leading-[1.75] text-stone">
                    Anda tidak perlu menebak judul atau kata kunci teknis. Untuk menggabungkan dua topik, apit masing-masing dengan tanda kutip agar dicari sebagai syarat terpisah (logika AND). Tanpa tanda kutip, seluruh kalimat dicari sebagai satu topik.
                </p>
                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach (['"algoritma" "basis data"', 'cara kerja memori', 'sejarah rempah nusantara'] as $example)
                        <button type="button" class="{{ $exampleChipClass }}" data-fill-search="{{ $example }}">{{ $example }}</button>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Kata kunci yang sedang diproses --}}
        @if ($hasSearched && $keywords !== [])
            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-2 border-b border-line pb-5">
                <span class="text-[13px] text-stone">
                    Diproses sebagai {{ count($keywords) > 1 ? count($keywords).' topik (AND)' : 'satu topik' }}:
                </span>
                @foreach ($keywords as $keyword)
                    <span class="{{ $chipClass }}">"{{ $keyword }}"</span>
                    @if (! $loop->last)
                        <span class="font-mono text-[10px] font-medium leading-none text-stone">DAN</span>
                    @endif
                @endforeach

                @if ($hasSearched && ! $serviceOffline)
                    <span class="ml-auto hidden font-mono text-[11px] text-stone sm:inline">
                        ambang kemiripan {{ number_format($threshold, 2, '.', '') }}
                    </span>
                @endif
            </div>
        @endif

        {{-- Layanan model mati: pesan tenang, bukan stack trace --}}
        @if ($serviceOffline)
            <div class="{{ $warningPanelClass }} mt-6" role="alert">
                <x-icon name="alert-triangle" class="mt-0.5 size-5" />
                <div class="min-w-0 flex-1">
                    <h2 class="font-serif text-xl font-semibold leading-snug text-ink">Pencarian semantik sedang offline</h2>
                    <p class="mt-2 max-w-[64ch] text-sm leading-[1.7] text-[#6B470E]">
                        Layanan pencarian makna sedang tidak dapat dihubungi, jadi hasil pencarian belum bisa ditampilkan. Koleksi buku tetap dapat Anda telusuri melalui katalog berdasarkan kategori dan judul.
                    </p>
                    <p class="mt-2 text-xs leading-relaxed text-[#7A5A20]">
                        Coba lagi beberapa saat lagi, atau hubungi pustakawan bila kendala berlanjut.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <x-button href="{{ route('katalog.index') }}" variant="secondary" size="sm">Buka katalog koleksi</x-button>
                    </div>
                </div>
            </div>
        @endif

        {{-- Hasil kosong --}}
        @if ($hasSearched && ! $serviceOffline && $totalResults === 0)
            <div class="mt-6 flex flex-col items-center rounded-[3px] border border-line bg-paper px-6 py-16 text-center">
                <span class="flex size-12 items-center justify-center rounded-[2px] border border-line bg-canvas text-forest" aria-hidden="true">
                    <x-icon name="search" class="size-6" />
                </span>
                <h2 class="mt-4 font-serif text-2xl font-semibold tracking-[-0.012em] text-ink">Belum ada buku yang cocok</h2>
                <p class="mt-2.5 max-w-[52ch] text-sm leading-[1.7] text-stone">
                    Tidak ada judul yang melewati ambang kemiripan
                    <span class="font-mono text-xs text-ink">{{ number_format($threshold, 2, '.', '') }}</span>
                    untuk kata kunci ini. Coba kata yang lebih umum, longgarkan topik, atau telusuri katalog.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-2">
                    <x-button href="{{ route('katalog.index') }}">Jelajahi katalog</x-button>
                    <x-button href="{{ route('search') }}" variant="secondary">Mulai pencarian baru</x-button>
                </div>
            </div>
        @endif

        {{-- Daftar hasil --}}
        @if ($hasSearched && ! $serviceOffline && $totalResults > 0 && $results !== null)
            <div class="mt-6 flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                <h2 class="font-serif text-[1.65rem] font-semibold leading-tight tracking-[-0.018em] text-ink">
                    Hasil pencarian
                </h2>
                <p class="text-[13px] text-stone">
                    <span class="font-mono text-sm font-medium text-ink">{{ $totalResults }}</span>
                    buku, diurutkan dari kemiripan tertinggi
                </p>
            </div>

            <div class="mt-5 flex flex-col gap-4">
                @foreach ($results as $item)
                    @php
                        $book = $item['book'];
                        $rank = $results->firstItem() + $loop->index;
                    @endphp

                    <article class="grid grid-cols-[84px_minmax(0,1fr)] gap-x-4 gap-y-4 rounded-[3px] border border-line bg-paper p-4 transition-colors duration-200 hover:border-[#cfc9c2] sm:grid-cols-[104px_minmax(0,1fr)_160px] sm:gap-x-6 sm:p-5">
                        <a
                            href="{{ route('buku.show', $book->id_buku) }}"
                            class="block self-start rounded-[2px] focus-visible:outline-2 focus-visible:outline-offset-4"
                            tabindex="-1"
                            aria-hidden="true"
                        >
                            <x-book-cover :book="$book" />
                        </a>

                        <div class="min-w-0">
                            <p class="flex items-center gap-2 font-mono text-[11px] leading-none text-stone">
                                <span>#{{ str_pad((string) $rank, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="h-px w-3 bg-line-strong" aria-hidden="true"></span>
                                <span class="truncate">{{ $book->kategori }}</span>
                            </p>

                            <h3 class="mt-2.5 text-balance font-serif text-[1.3rem] font-semibold leading-[1.22] tracking-[-0.015em] text-ink sm:text-[1.45rem]">
                                <a
                                    href="{{ route('buku.show', $book->id_buku) }}"
                                    class="rounded-[2px] underline decoration-transparent underline-offset-[5px] transition-colors hover:decoration-forest/50 focus-visible:outline-2 focus-visible:outline-offset-2"
                                >{{ $book->judul }}</a>
                            </h3>

                            <p class="mt-1.5 text-sm leading-snug text-stone">{{ $book->pengarang }}</p>

                            <p class="mt-3 line-clamp-2 text-sm leading-[1.65] text-stone">{{ $book->abstrak }}</p>

                            <div class="mt-3.5 flex flex-wrap items-center gap-x-4 gap-y-2">
                                <x-status-badge :status="$book->status_ketersediaan" />
                                <a
                                    href="{{ route('buku.show', $book->id_buku) }}"
                                    class="inline-flex items-center gap-1.5 rounded-[2px] text-[13px] font-medium text-forest transition-colors hover:text-forest-dark"
                                >
                                    Lihat detail
                                    <x-icon name="arrow-right" class="size-3.5" />
                                </a>
                            </div>
                        </div>

                        <div class="col-span-2 self-center border-t border-line pt-4 sm:col-span-1 sm:col-start-3 sm:border-l sm:border-t-0 sm:pl-6 sm:pt-0">
                            <x-score-meter :score="$item['score']" label="kemiripan" />
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($results->hasPages())
                <div class="mt-12 border-t border-line pt-6">
                    {{ $results->links('pagination.library') }}
                </div>
            @endif
        @endif
    </section>
</x-layouts.public>
