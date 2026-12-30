@php
    $fieldClass = 'block min-h-[2.875rem] w-full rounded-[3px] border border-line-strong bg-paper px-[0.85rem] py-[0.65rem] font-sans text-[0.9375rem] font-medium leading-[1.5] text-ink transition-[border-color,box-shadow] placeholder:font-normal placeholder:text-[#A8A29E] hover:border-[#B8B2AC] focus:border-forest focus:outline-none focus:ring-[3px] focus:ring-forest/12 aria-invalid:border-unavailable aria-invalid:focus:border-unavailable';
    $labelClass = 'mb-[0.45rem] block text-[0.8125rem] font-semibold leading-[1.4] text-ink';
    $chipClass = 'inline-flex max-w-full items-center rounded-[2px] border border-[#C9D5CC] bg-forest-tint px-[0.65rem] py-[0.32rem] font-mono text-xs font-medium leading-[1.4] text-forest [overflow-wrap:anywhere]';
@endphp

<x-layouts.public
    title="Katalog Koleksi"
    description="Jelajahi seluruh koleksi Ruang Baca berdasarkan kategori, judul, dan waktu penambahan."
>
    <section class="border-b border-line bg-paper">
        <div class="mx-auto max-w-[1240px] px-5 pb-10 pt-7 sm:px-8 lg:pb-12 lg:pt-9">
            <nav aria-label="Remah roti" class="flex items-center gap-2 text-xs text-stone">
                <a href="{{ route('home') }}" class="transition-colors hover:text-forest">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page" class="text-ink">Katalog</span>
            </nav>

            <div class="mt-5 flex flex-wrap items-end justify-between gap-x-8 gap-y-4">
                <div>
                    <h1 class="font-serif text-[2.5rem] font-semibold leading-[1.05] tracking-[-0.028em] text-ink sm:text-[3.1rem]">
                        Katalog koleksi
                    </h1>
                    <p class="mt-3 max-w-[54ch] text-[15px] leading-[1.75] text-stone">
                        Telusuri seluruh judul berdasarkan bidang ilmu, atau urutkan koleksi sesuai kebutuhan bacaan Anda.
                    </p>
                </div>

                <p class="pb-1 text-[13px] text-stone">
                    <span class="font-mono text-sm font-medium text-ink">{{ $books->total() }}</span> judul ditemukan
                </p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1240px] px-5 py-8 sm:px-8 lg:py-10">
        <form
            action="{{ route('katalog.index') }}"
            method="GET"
            class="flex flex-col gap-4 rounded-[3px] border border-line bg-paper p-4 sm:flex-row sm:flex-wrap sm:items-end sm:gap-4 sm:p-5"
            aria-label="Saring dan urutkan katalog"
        >
            <div class="w-full sm:w-[230px]">
                <label for="filter-category" class="{{ $labelClass }}">Kategori</label>
                <div class="relative">
                    <select id="filter-category" name="kategori" class="{{ $fieldClass }} cursor-pointer appearance-none pr-10" data-auto-submit>
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected($activeCategory === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                    <x-icon name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-stone" />
                </div>
            </div>

            <div class="w-full sm:w-[220px]">
                <label for="filter-sort" class="{{ $labelClass }}">Urutkan</label>
                <div class="relative">
                    <select id="filter-sort" name="urutan" class="{{ $fieldClass }} cursor-pointer appearance-none pr-10" data-auto-submit>
                        <option value="terbaru" @selected($activeSort === 'terbaru')>Terbaru</option>
                        <option value="judul_az" @selected($activeSort === 'judul_az')>Judul A–Z</option>
                        <option value="judul_za" @selected($activeSort === 'judul_za')>Judul Z–A</option>
                    </select>
                    <x-icon name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-stone" />
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 sm:ml-auto">
                @if ($activeCategory || $activeSort !== 'terbaru')
                    <x-button href="{{ route('katalog.index') }}" variant="quiet">Atur ulang</x-button>
                @endif
                <x-button type="submit" variant="secondary">Terapkan</x-button>
            </div>
        </form>

        @if ($activeCategory || $activeSort !== 'terbaru')
            <div class="mt-4 flex flex-wrap items-center gap-x-2.5 gap-y-2 text-[13px] text-stone">
                <span>Filter aktif:</span>
                @if ($activeCategory)
                    <span class="{{ $chipClass }}">Kategori: {{ $activeCategory }}</span>
                @endif
                @if ($activeSort !== 'terbaru')
                    <span class="{{ $chipClass }}">
                        Urutan: {{ $activeSort === 'judul_az' ? 'Judul A–Z' : 'Judul Z–A' }}
                    </span>
                @endif
            </div>
        @endif

        @if ($books->isEmpty())
            <div class="mt-8 flex flex-col items-center rounded-[3px] border border-line bg-paper px-6 py-16 text-center">
                <span class="flex size-12 items-center justify-center rounded-[2px] border border-line bg-canvas text-forest" aria-hidden="true">
                    <x-icon name="library" class="size-6" />
                </span>
                @if ($activeCategory)
                    <h2 class="mt-4 font-serif text-2xl font-semibold tracking-[-0.01em] text-ink">Belum ada judul di kategori ini</h2>
                    <p class="mt-2 max-w-md text-sm leading-relaxed text-stone">
                        Kategori {{ $activeCategory }} belum memiliki koleksi yang dapat ditampilkan. Tampilkan semua buku untuk melihat judul lainnya.
                    </p>
                    <x-button href="{{ route('katalog.index') }}" variant="secondary" class="mt-6">Tampilkan semua buku</x-button>
                @else
                    <h2 class="mt-4 font-serif text-2xl font-semibold tracking-[-0.01em] text-ink">Katalog masih kosong</h2>
                    <p class="mt-2 max-w-md text-sm leading-relaxed text-stone">
                        Belum ada buku yang tercatat. Pustakawan dapat menambahkan koleksi pertama melalui ruang pustakawan.
                    </p>
                    <x-button href="{{ route('admin.login') }}" variant="secondary" class="mt-6">Masuk ke ruang pustakawan</x-button>
                @endif
            </div>
        @else
            <p class="mt-7 text-[13px] text-stone">
                Menampilkan
                <span class="font-mono text-xs text-ink">{{ $books->firstItem() }}–{{ $books->lastItem() }}</span>
                dari
                <span class="font-mono text-xs text-ink">{{ $books->total() }}</span>
                judul
            </p>

            <div class="mt-5 grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-3 sm:gap-x-6 lg:grid-cols-4 lg:gap-x-7 lg:gap-y-12">
                @foreach ($books as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>

            @if ($books->hasPages())
                <div class="mt-12 border-t border-line pt-6">
                    {{ $books->links('pagination.library') }}
                </div>
            @endif
        @endif
    </section>
</x-layouts.public>
