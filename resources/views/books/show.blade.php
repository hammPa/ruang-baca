@use('App\Support\BookCoverStyle')

@php
    $coverMeta = BookCoverStyle::for($book);
    $categoryUrl = route('katalog.index', ['kategori' => $book->kategori]);
@endphp

<x-layouts.public
    :title="$book->judul"
    :description="\Illuminate\Support\Str::limit($book->abstrak, 155)"
>
    <div class="mx-auto max-w-[1240px] px-5 pb-16 pt-7 sm:px-8 lg:pb-24 lg:pt-9">
        <nav aria-label="Remah roti" class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-stone">
            <a href="{{ route('home') }}" class="transition-colors hover:text-forest">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('katalog.index') }}" class="transition-colors hover:text-forest">Katalog</a>
            <span aria-hidden="true">/</span>
            <a href="{{ $categoryUrl }}" class="transition-colors hover:text-forest">{{ $book->kategori }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page" class="max-w-[42ch] truncate text-ink">{{ $book->judul }}</span>
        </nav>

        <div class="mt-8 grid gap-10 lg:grid-cols-12 lg:gap-8">
            {{-- Kolom kiri: sampul, metadata, status --}}
            <aside class="lg:col-span-4">
                <div class="max-w-[220px] sm:max-w-[250px] lg:max-w-[300px]">
                    <x-book-cover :book="$book" />

                    <dl class="mt-6 grid grid-cols-[112px_minmax(0,1fr)] gap-x-2 gap-y-3 border-t border-line pt-5 text-sm leading-snug">
                        <dt class="text-stone">Pengarang</dt>
                        <dd class="font-medium text-ink">{{ $book->pengarang }}</dd>

                        <dt class="text-stone">Kategori</dt>
                        <dd>
                            <a href="{{ $categoryUrl }}" class="font-medium text-forest underline decoration-forest/35 underline-offset-4 transition-colors hover:text-forest-dark hover:decoration-current">{{ $book->kategori }}</a>
                        </dd>

                        <dt class="text-stone">Status</dt>
                        <dd>
                            <x-status-badge :status="$book->status_ketersediaan" />
                        </dd>

                        <dt class="text-stone">Nomor koleksi</dt>
                        <dd class="font-mono text-xs leading-5 text-ink">{{ $coverMeta['number'] }}</dd>
                    </dl>

                    <p class="mt-4 text-[13px] leading-[1.65] text-stone">
                        @if ($book->isAvailable())
                            Buku ini tersedia di rak koleksi.
                        @else
                            Buku ini sedang dipinjam atau tidak berada di rak.
                        @endif
                    </p>
                </div>
            </aside>

            {{-- Kolom kanan: judul, abstrak, rekomendasi --}}
            <div class="min-w-0 lg:col-span-7 lg:col-start-6">
                <p class="text-[13px] font-medium leading-none text-stone">
                    <a href="{{ $categoryUrl }}" class="rounded-[2px] transition-colors hover:text-forest">{{ $book->kategori }}</a>
                </p>

                <h1 class="mt-3.5 text-balance font-serif text-[2.2rem] font-semibold leading-[1.08] tracking-[-0.026em] text-ink sm:text-[2.7rem] lg:text-[3rem]">
                    {{ $book->judul }}
                </h1>

                <p class="mt-4 text-[15px] leading-relaxed text-stone">
                    oleh <span class="font-medium text-ink">{{ $book->pengarang }}</span>
                </p>

                <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2">
                    <x-status-badge :status="$book->status_ketersediaan" />
                    <span class="hidden h-3.5 w-px bg-line-strong sm:block" aria-hidden="true"></span>
                    <span class="text-xs text-stone">
                        Nomor koleksi <span class="font-mono text-[11px] text-ink">{{ $coverMeta['number'] }}</span>
                    </span>
                </div>

                <section class="mt-9 border-t border-line pt-7" aria-labelledby="abstrak-heading">
                    <h2 id="abstrak-heading" class="font-serif text-[1.4rem] font-semibold tracking-[-0.012em] text-ink">
                        Abstrak
                    </h2>
                    <div class="mt-4 max-w-[68ch] text-[0.975rem] leading-[1.85] text-[#3f3b37] sm:text-base">
                        <p>{{ $book->abstrak }}</p>
                    </div>
                </section>

                <section class="mt-10 border-t border-line pt-8" id="rekomendasi" aria-labelledby="rekomendasi-heading">
                    @if ($onlyAvailable)
                        <div class="flex items-start gap-3 rounded-[3px] border border-[#e9d9d3] bg-[#fbf5f2] p-4 sm:p-5">
                            <x-icon name="info" class="mt-0.5 size-5 text-unavailable" />
                            <div class="min-w-0">
                                <p class="font-serif text-[1.1rem] font-semibold leading-snug text-ink">Buku ini sedang tidak tersedia</p>
                                <p class="mt-1.5 max-w-[62ch] text-sm leading-[1.7] text-stone">
                                    Sebagai gantinya, daftar di bawah menampilkan
                                    <strong class="font-semibold text-ink">rekomendasi buku pengganti yang tersedia</strong>
                                    dan dekat maknanya dengan buku ini.
                                </p>
                            </div>
                        </div>

                        <h2 id="rekomendasi-heading" class="mt-7 text-balance font-serif text-[1.6rem] font-semibold leading-tight tracking-[-0.018em] text-ink sm:text-[1.8rem]">
                            Rekomendasi buku pengganti yang tersedia
                        </h2>
                        <p class="mt-2 max-w-[62ch] text-sm leading-[1.7] text-stone">
                            Judul-judul berikut tersedia untuk dipinjam dan memiliki kedekatan topik dengan buku yang sedang Anda lihat.
                        </p>
                    @else
                        <h2 id="rekomendasi-heading" class="text-balance font-serif text-[1.6rem] font-semibold leading-tight tracking-[-0.018em] text-ink sm:text-[1.8rem]">
                            Buku lain yang mirip
                        </h2>
                        <p class="mt-2 max-w-[62ch] text-sm leading-[1.7] text-stone">
                            Pilihan bacaan yang dekat maknanya dengan buku ini, diurutkan dari kemiripan topik tertinggi.
                        </p>
                    @endif

                    @if ($serviceOffline)
                        <div class="mt-6 flex items-center gap-3 rounded-[3px] border border-line bg-paper px-5 py-4">
                            <x-icon name="info" class="size-[18px] text-stone" />
                            <p class="text-sm leading-relaxed text-stone">Layanan rekomendasi sedang tidak tersedia saat ini.</p>
                        </div>
                    @else
                        <div
                            id="recommendation-root"
                            data-recommendations
                            data-url="{{ route('buku.recommendations', $book->id_buku) }}"
                            data-next-offset="{{ $nextOffset }}"
                            data-limit="5"
                        >
                            <div id="recommendation-list" class="mt-6 grid gap-4 sm:grid-cols-2">
                                @include('partials.recommendation-items', ['items' => $items])
                            </div>

                            <div
                                id="recommendation-empty"
                                class="mt-6 flex flex-col items-start rounded-[3px] border border-line bg-paper px-5 py-6"
                                @if (! ($items === [] && ! $hasMore)) hidden @endif
                            >
                                <p class="font-serif text-lg font-semibold text-ink">Belum ada rekomendasi yang cukup mirip</p>
                                <p class="mt-1.5 max-w-[58ch] text-sm leading-relaxed text-stone">
                                    Belum ada judul lain yang melewati ambang kemiripan untuk buku ini. Anda dapat menelusuri katalog untuk mencari bacaan lain.
                                </p>
                            </div>

                            <div id="recommendation-feedback" class="mt-4 text-sm leading-relaxed" role="status" aria-live="polite"></div>

                            @if ($hasMore)
                                <div class="mt-6 flex flex-col items-start gap-3 sm:flex-row sm:items-center sm:justify-between" data-load-more-wrapper>
                                    <p class="text-xs leading-relaxed text-stone">Rekomendasi ditampilkan bertahap, lima judul setiap kali muat.</p>
                                    <x-button type="button" variant="secondary" class="shrink-0" data-load-more-recommendations>
                                        <x-icon name="plus" class="size-4" data-load-more-plus />
                                        <x-icon name="loader" class="hidden size-4 animate-spin motion-reduce:animate-none" data-load-more-spinner />
                                        <span data-load-more-label>Muat rekomendasi lainnya</span>
                                    </x-button>
                                </div>

                                <p class="mt-5 hidden text-xs leading-relaxed text-stone" data-recommendations-end>
                                    Semua rekomendasi telah ditampilkan.
                                </p>
                            @endif
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
</x-layouts.public>
