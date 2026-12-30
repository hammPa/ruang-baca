<x-layouts.public title="Beranda">
    {{-- Hero: momen tipografis utama, dengan rak buku tipografis sebagai sauh visual --}}
    <section class="border-b border-line">
        <div class="mx-auto grid max-w-[1240px] gap-12 px-5 pb-14 pt-12 sm:px-8 sm:pt-16 lg:grid-cols-12 lg:items-center lg:gap-8 lg:pb-20 lg:pt-20">
            <div class="lg:col-span-7">
                <p class="animate-hero-rise font-serif text-[1.05rem] italic leading-snug text-forest motion-reduce:animate-none">
                    Koleksi perpustakaan, ditelusuri lewat makna.
                </p>

                <h1 class="mt-4 max-w-[15ch] animate-hero-rise text-balance font-serif text-[2.65rem] font-semibold leading-[1.04] tracking-[-0.032em] text-ink [animation-delay:70ms] motion-reduce:animate-none sm:text-[3.6rem] lg:text-[4.1rem]">
                    Temukan buku dari gagasan yang Anda cari.
                </h1>

                <p class="mt-6 max-w-[56ch] animate-hero-rise text-[0.975rem] leading-[1.75] text-stone [animation-delay:140ms] motion-reduce:animate-none sm:text-base">
                    Tulis topik yang ingin dipelajari atau gambaran isi yang Anda cari. Sistem membaca abstrak koleksi dan menyarankan judul yang paling dekat maknanya, tanpa Anda harus mengingat judul persisnya.
                </p>

                <div class="mt-8 max-w-[680px] animate-hero-rise [animation-delay:210ms] motion-reduce:animate-none">
                    <x-search-form variant="hero" />
                </div>

                @if ($stats['total'] > 0)
                    <p class="mt-8 flex animate-hero-rise flex-wrap items-center gap-x-3 gap-y-1.5 text-[13px] leading-none text-stone [animation-delay:280ms] motion-reduce:animate-none">
                        <span><span class="font-serif text-base font-semibold text-ink">{{ $stats['total'] }}</span> judul</span>
                        <span class="h-3 w-px bg-line-strong" aria-hidden="true"></span>
                        <span><span class="font-serif text-base font-semibold text-ink">{{ $stats['available'] }}</span> tersedia</span>
                        <span class="h-3 w-px bg-line-strong" aria-hidden="true"></span>
                        <span><span class="font-serif text-base font-semibold text-ink">{{ $stats['categories'] }}</span> bidang ilmu</span>
                    </p>
                @endif
            </div>

            <div class="hidden lg:col-span-5 lg:block">
                @if ($heroBooks->isNotEmpty())
                    @php
                        $shelfPositions = [
                            'a' => 'left-0 top-[4.5rem] z-[1] w-[47%] -rotate-[4deg]',
                            'b' => 'left-[28%] top-0 z-[2] w-[50%] rotate-[2deg]',
                            'c' => 'right-0 top-[9.25rem] z-[3] w-[43%] rotate-[6deg]',
                        ];
                        $shelfDelays = [300, 380, 460];
                        $shelfOrder = ['a', 'b', 'c'];
                    @endphp

                    <div class="relative mx-auto h-[31rem] max-w-[27rem]" aria-label="Pilihan buku dari rak">
                        @foreach ($heroBooks as $index => $heroBook)
                            <a
                                href="{{ route('buku.show', $heroBook->id_buku) }}"
                                class="group absolute block animate-hero-rise no-underline motion-reduce:animate-none {{ $shelfPositions[$shelfOrder[$index] ?? 'c'] }}"
                                style="animation-delay: {{ $shelfDelays[$index] ?? 460 }}ms"
                            >
                                <span class="sr-only">Lihat detail {{ $heroBook->judul }}</span>
                                <x-book-cover
                                    :book="$heroBook"
                                    class="transition-[translate] duration-200 group-hover:-translate-y-[5px] group-focus-visible:-translate-y-[5px]"
                                />
                            </a>
                        @endforeach
                        <span class="absolute bottom-16 left-2 right-0 h-px bg-line-strong" aria-hidden="true"></span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Panduan singkat: contoh penulisan kueri, bukan tiga kartu fitur --}}
    <section class="border-b border-line bg-paper">
        <div class="mx-auto max-w-[1240px] px-5 py-14 sm:px-8 lg:py-20">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-8">
                <div class="lg:col-span-4">
                    <h2 class="max-w-[13ch] text-balance font-serif text-[2rem] font-semibold leading-[1.12] tracking-[-0.022em] text-ink sm:text-[2.35rem]">
                        Menelusuri lewat gagasan, bukan sekadar judul.
                    </h2>
                    <p class="mt-4 max-w-sm text-[15px] leading-[1.75] text-stone">
                        Pencarian semantik mencocokkan makna pertanyaan Anda dengan abstrak setiap buku. Semakin jelas topik yang Anda tulis, semakin relevan buku yang muncul.
                    </p>
                </div>

                <div class="lg:col-span-7 lg:col-start-6">
                    <dl class="border-t border-line">
                        <div class="grid gap-2 border-b border-line py-5 sm:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)] sm:gap-8">
                            <dt>
                                <code class="inline-block max-w-full rounded-[2px] border border-line bg-canvas px-2.5 py-1.5 font-mono text-xs leading-relaxed text-ink">komputer python</code>
                                <span class="mt-2 block text-xs font-medium text-stone">Satu frasa utuh</span>
                            </dt>
                            <dd class="text-sm leading-[1.7] text-stone">
                                Kedua kata dicari bersama sebagai satu gagasan. Cocok saat Anda belum yakin dengan istilah bakunya.
                            </dd>
                        </div>

                        <div class="grid gap-2 border-b border-line py-5 sm:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)] sm:gap-8">
                            <dt>
                                <code class="inline-block max-w-full rounded-[2px] border border-line bg-canvas px-2.5 py-1.5 font-mono text-xs leading-relaxed text-ink">"komputer" "python"</code>
                                <span class="mt-2 block text-xs font-medium text-stone">Dua topik sekaligus (AND)</span>
                            </dt>
                            <dd class="text-sm leading-[1.7] text-stone">
                                Setiap topik di dalam tanda kutip dicari sebagai syarat terpisah. Buku yang tampil harus relevan dengan keduanya.
                            </dd>
                        </div>

                        <div class="grid gap-2 border-b border-line py-5 sm:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)] sm:gap-8">
                            <dt>
                                <code class="inline-block max-w-full rounded-[2px] border border-line bg-canvas px-2.5 py-1.5 font-mono text-xs leading-relaxed text-ink">buku tentang cara manusia mengingat</code>
                                <span class="mt-2 block text-xs font-medium text-stone">Gagasan sehari-hari</span>
                            </dt>
                            <dd class="text-sm leading-[1.7] text-stone">
                                Anda tidak perlu memakai kata kunci teknis. Tuliskan pertanyaan atau gambaran isi dengan bahasa Anda sendiri.
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- Cuplikan koleksi --}}
    <section class="bg-canvas">
        <div class="mx-auto max-w-[1240px] px-5 py-14 sm:px-8 lg:py-20">
            <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-5">
                <div>
                    <h2 class="font-serif text-[2rem] font-semibold leading-tight tracking-[-0.022em] text-ink sm:text-[2.35rem]">
                        Pilihan dari rak
                    </h2>
                    <p class="mt-2 max-w-lg text-[15px] leading-relaxed text-stone">
                        Dua judul terbaru dari setiap bidang ilmu, dipilih agar Anda dapat melihat keluasan koleksi.
                    </p>
                </div>

                <x-button href="{{ route('katalog.index') }}" variant="secondary">
                    Lihat seluruh katalog
                    <x-icon name="arrow-right" class="size-4" />
                </x-button>
            </div>

            @if ($preview->isEmpty())
                <div class="mt-10 flex flex-col items-center rounded-[3px] border border-line bg-paper px-6 py-14 text-center">
                    <span class="flex size-12 items-center justify-center rounded-[2px] border border-line bg-canvas text-forest" aria-hidden="true">
                        <x-icon name="book-open" class="size-6" />
                    </span>
                    <h3 class="mt-4 font-serif text-2xl font-semibold tracking-[-0.01em] text-ink">Rak masih kosong</h3>
                    <p class="mt-2 max-w-md text-sm leading-relaxed text-stone">
                        Belum ada judul yang tercatat di katalog. Pustakawan dapat menambahkan koleksi pertama melalui ruang pustakawan.
                    </p>
                    <x-button href="{{ route('admin.login') }}" variant="secondary" class="mt-6">Masuk ke ruang pustakawan</x-button>
                </div>
            @else
                <div class="mt-10 grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-3 sm:gap-x-6 lg:grid-cols-4 lg:gap-x-7 lg:gap-y-12">
                    @foreach ($preview as $book)
                        <x-book-card :book="$book" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
