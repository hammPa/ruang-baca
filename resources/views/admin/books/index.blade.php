@php
    $labelClass = 'mb-[0.45rem] block text-[0.8125rem] font-semibold leading-[1.4] text-ink';
    $fieldClass = 'block min-h-[2.875rem] w-full rounded-[3px] border border-line-strong bg-paper px-[0.85rem] py-[0.65rem] font-sans text-[0.9375rem] font-medium leading-[1.5] text-ink transition-[border-color,box-shadow] placeholder:font-normal placeholder:text-[#A8A29E] hover:border-[#B8B2AC] focus:border-forest focus:outline-none focus:ring-[3px] focus:ring-forest/12 aria-invalid:border-unavailable aria-invalid:focus:border-unavailable';
    $chipClass = 'inline-flex max-w-full items-center rounded-[2px] border border-[#C9D5CC] bg-forest-tint px-[0.65rem] py-[0.32rem] font-mono text-xs font-medium leading-[1.4] text-forest [overflow-wrap:anywhere]';
    $thClass = 'whitespace-nowrap border-b border-line bg-[#FBFAF8] px-4 py-3 text-left text-xs font-semibold leading-[1.4] text-stone';
@endphp

<x-layouts.admin title="Kelola Buku">
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-serif text-[2rem] font-semibold leading-tight tracking-[-0.025em] text-ink sm:text-[2.35rem]">
                Kelola data buku
            </h1>
            <p class="mt-2 max-w-[62ch] text-sm leading-[1.7] text-stone">
                Cari, saring, dan perbarui koleksi. Status ketersediaan dapat diubah langsung dari daftar tanpa membuka formulir.
            </p>
        </div>

        <x-button href="{{ route('admin.books.create') }}" class="self-start sm:self-auto">
            <x-icon name="plus" class="size-4" />
            Tambah buku
        </x-button>
    </div>

    {{-- Ringkasan rak: satu baris informasi, bukan kartu statistik --}}
    <div class="mt-7 flex flex-wrap items-center gap-x-5 gap-y-2 border-y border-line py-3.5 text-[13px] leading-none text-stone">
        <span><span class="font-mono text-sm font-medium text-ink">{{ $summary['total'] }}</span> judul tercatat</span>
        <span class="hidden h-3.5 w-px bg-line-strong sm:block" aria-hidden="true"></span>
        <span><span class="font-mono text-sm font-medium text-available">{{ $summary['available'] }}</span> tersedia</span>
        <span class="hidden h-3.5 w-px bg-line-strong sm:block" aria-hidden="true"></span>
        <span><span class="font-mono text-sm font-medium text-ink">{{ $summary['embedded'] }}</span> embedding tersimpan</span>
        @if ($summary['embedded'] < $summary['total'])
            @php $pendingEmbeddings = $summary['total'] - $summary['embedded']; @endphp
            <span class="rounded-[2px] border border-warning-line bg-warning-soft px-2 py-1 text-[11px] font-medium leading-none text-warning">
                {{ $pendingEmbeddings }} belum tersinkron
            </span>
            <form action="{{ route('admin.books.embed-pending') }}" method="POST">
                @csrf
                <x-button type="submit" variant="secondary" size="sm">
                    <x-icon name="refresh" class="size-3.5" />
                    Sinkronkan {{ $pendingEmbeddings }} embedding
                </x-button>
            </form>
        @endif
    </div>

    <form action="{{ route('admin.books.index') }}" method="GET" class="mt-6 rounded-[3px] border border-line bg-paper p-4 sm:p-5" aria-label="Saring daftar buku">
        <div class="grid gap-4 md:grid-cols-12 md:items-end">
            <div class="md:col-span-5">
                <label for="admin-search" class="{{ $labelClass }}">Cari judul atau pengarang</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-stone" aria-hidden="true">
                        <x-icon name="search" class="size-4" />
                    </span>
                    <input
                        id="admin-search"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Ketik judul atau nama pengarang"
                        class="{{ $fieldClass }} pl-9"
                        autocomplete="off"
                        maxlength="255"
                    >
                </div>
            </div>

            <div class="md:col-span-3">
                <label for="admin-category" class="{{ $labelClass }}">Kategori</label>
                <div class="relative">
                    <select id="admin-category" name="kategori" class="{{ $fieldClass }} cursor-pointer appearance-none pr-10">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected($activeCategory === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                    <x-icon name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-stone" />
                </div>
            </div>

            <div class="md:col-span-2">
                <label for="admin-status" class="{{ $labelClass }}">Status</label>
                <div class="relative">
                    <select id="admin-status" name="status" class="{{ $fieldClass }} cursor-pointer appearance-none pr-10">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Buku::STATUSES as $statusOption)
                            <option value="{{ $statusOption }}" @selected($activeStatus === $statusOption)>{{ $statusOption }}</option>
                        @endforeach
                    </select>
                    <x-icon name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-stone" />
                </div>
            </div>

            <div class="md:col-span-2">
                <x-button type="submit" variant="secondary" class="w-full">Terapkan</x-button>
            </div>
        </div>

        @if ($search !== '' || $activeCategory || $activeStatus)
            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-line pt-4 text-[13px] text-stone">
                <span>Filter aktif:</span>
                @if ($search !== '')
                    <span class="{{ $chipClass }}">Pencarian: {{ $search }}</span>
                @endif
                @if ($activeCategory)
                    <span class="{{ $chipClass }}">Kategori: {{ $activeCategory }}</span>
                @endif
                @if ($activeStatus)
                    <span class="{{ $chipClass }}">Status: {{ $activeStatus }}</span>
                @endif
                <a href="{{ route('admin.books.index') }}" class="ml-auto text-forest underline decoration-forest/35 underline-offset-4 transition-colors hover:text-forest-dark hover:decoration-current">Atur ulang filter</a>
            </div>
        @endif
    </form>

    <div class="mt-6 overflow-hidden rounded-[3px] border border-line bg-paper">
        @if ($books->isEmpty())
            <div class="flex flex-col items-center px-6 py-14 text-center">
                <span class="flex size-12 items-center justify-center rounded-[2px] border border-line bg-canvas text-forest" aria-hidden="true">
                    <x-icon name="library" class="size-6" />
                </span>
                @if ($search !== '' || $activeCategory || $activeStatus)
                    <h2 class="mt-4 font-serif text-xl font-semibold tracking-[-0.01em] text-ink">Tidak ada buku yang sesuai filter</h2>
                    <p class="mt-2 max-w-md text-sm leading-relaxed text-stone">
                        Coba kata pencarian lain atau longgarkan filter kategori dan status yang sedang aktif.
                    </p>
                    <x-button href="{{ route('admin.books.index') }}" variant="secondary" class="mt-5">Atur ulang filter</x-button>
                @else
                    <h2 class="mt-4 font-serif text-xl font-semibold tracking-[-0.01em] text-ink">Belum ada buku di koleksi</h2>
                    <p class="mt-2 max-w-md text-sm leading-relaxed text-stone">
                        Tambahkan judul pertama agar koleksi dapat ditelusuri pengunjung melalui katalog dan pencarian semantik.
                    </p>
                    <x-button href="{{ route('admin.books.create') }}" class="mt-5">
                        <x-icon name="plus" class="size-4" />
                        Tambah buku pertama
                    </x-button>
                @endif
            </div>
        @else
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line px-4 py-3.5 sm:px-5">
                <h2 class="text-sm font-semibold text-ink">Daftar buku</h2>
                <p class="text-xs text-stone">
                    Menampilkan
                    <span class="font-mono text-[11px] text-ink">{{ $books->firstItem() }}–{{ $books->lastItem() }}</span>
                    dari
                    <span class="font-mono text-[11px] text-ink">{{ $books->total() }}</span>
                    judul
                </p>
            </div>

            {{-- Tabel untuk layar lebar --}}
            <div class="hidden overflow-x-auto xl:block">
                <table class="w-full min-w-[980px] border-collapse">
                    <caption class="sr-only">Daftar buku koleksi beserta kategori, status ketersediaan, dan tindakan pengelolaan</caption>
                    <thead>
                        <tr>
                            <th scope="col" class="{{ $thClass }}">Buku</th>
                            <th scope="col" class="{{ $thClass }} w-[132px]">Kategori</th>
                            <th scope="col" class="{{ $thClass }} w-[184px]">Status</th>
                            <th scope="col" class="{{ $thClass }} w-[384px] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="[&>tr]:transition-colors [&>tr:hover]:bg-[#FCFBF9] [&>tr:last-child>td]:border-b-0">
                        @foreach ($books as $book)
                            <tr>
                                <td class="border-b border-line px-4 py-[0.95rem] align-middle text-sm">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-12 shrink-0">
                                            <x-book-cover :book="$book" mini />
                                        </div>
                                        <div class="min-w-0">
                                            <a
                                                href="{{ route('admin.books.edit', $book->id_buku) }}"
                                                class="font-serif text-[1.05rem] font-semibold leading-snug tracking-[-0.01em] text-ink transition-colors hover:text-forest"
                                            >{{ $book->judul }}</a>
                                            <p class="mt-1 flex flex-wrap items-center gap-x-2.5 gap-y-0.5 text-xs text-stone">
                                                <span>{{ $book->pengarang }}</span>
                                                <span class="font-mono text-[10.5px]">No. RB·{{ str_pad((string) $book->id_buku, 3, '0', STR_PAD_LEFT) }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="border-b border-line px-4 py-[0.95rem] align-middle text-sm text-stone">{{ $book->kategori }}</td>
                                <td class="border-b border-line px-4 py-[0.95rem] align-middle text-sm">
                                    <x-status-badge :status="$book->status_ketersediaan" />
                                    <div class="mt-2">
                                        @include('admin.books.partials.embedding-status', ['book' => $book])
                                    </div>
                                </td>
                                <td class="border-b border-line px-4 py-[0.95rem] align-middle text-sm">
                                    <div class="flex justify-end">
                                        @include('admin.books.partials.row-actions', ['book' => $book, 'nowrap' => true])
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Kartu untuk layar kecil hingga menengah --}}
            <div class="divide-y divide-line xl:hidden">
                @foreach ($books as $book)
                    <article class="p-4 sm:p-5">
                        <div class="flex items-start gap-4">
                            <div class="w-[56px] shrink-0 sm:w-[64px]">
                                <x-book-cover :book="$book" mini />
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5">
                                    <x-status-badge :status="$book->status_ketersediaan" />
                                    @include('admin.books.partials.embedding-status', ['book' => $book])
                                </div>

                                <a
                                    href="{{ route('admin.books.edit', $book->id_buku) }}"
                                    class="mt-2.5 block font-serif text-[1.15rem] font-semibold leading-[1.3] tracking-[-0.012em] text-ink transition-colors hover:text-forest"
                                >{{ $book->judul }}</a>

                                <p class="mt-1 text-[13px] leading-snug text-stone">{{ $book->pengarang }}</p>
                                <p class="mt-1.5 flex flex-wrap items-center gap-x-2.5 gap-y-0.5 text-xs text-stone">
                                    <span>{{ $book->kategori }}</span>
                                    <span class="font-mono text-[10.5px]">No. RB·{{ str_pad((string) $book->id_buku, 3, '0', STR_PAD_LEFT) }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 border-t border-line pt-4">
                            @include('admin.books.partials.row-actions', ['book' => $book])
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    @if ($books->hasPages())
        <div class="mt-6">
            {{ $books->links('pagination.library') }}
        </div>
    @endif

    @include('admin.books.partials.delete-dialog')
</x-layouts.admin>
