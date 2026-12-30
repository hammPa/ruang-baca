@props(['book', 'score'])

<article {{ $attributes->class(['flex h-full gap-4 rounded-[3px] border border-line bg-paper p-4 transition-colors duration-200 hover:border-[#cfc9c2]']) }}>
    <a
        href="{{ route('buku.show', $book->id_buku) }}"
        class="block w-[74px] shrink-0 self-start rounded-[2px] sm:w-[82px]"
        tabindex="-1"
        aria-hidden="true"
    >
        <x-book-cover :book="$book" />
    </a>

    <div class="flex min-w-0 flex-1 flex-col">
        <p class="text-[11px] font-medium leading-none text-stone">{{ $book->kategori }}</p>

        <h3 class="mt-2 font-serif text-[1.075rem] font-semibold leading-[1.28] tracking-[-0.012em] text-ink">
            <a
                href="{{ route('buku.show', $book->id_buku) }}"
                class="rounded-[1px] underline decoration-transparent underline-offset-[3px] transition-colors duration-150 hover:decoration-forest/50 focus-visible:outline-2 focus-visible:outline-offset-2"
            >{{ $book->judul }}</a>
        </h3>

        <p class="mt-1.5 text-[13px] leading-snug text-stone">{{ $book->pengarang }}</p>

        <div class="mt-3">
            <x-status-badge :status="$book->status_ketersediaan" />
        </div>

        <div class="mt-auto border-t border-line pt-4">
            <x-score-meter :score="$score" label="kemiripan" />
        </div>
    </div>
</article>
