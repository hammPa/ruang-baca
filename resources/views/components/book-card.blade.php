@props(['book'])

<a
    href="{{ route('buku.show', $book->id_buku) }}"
    class="group block rounded-[2px] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-forest"
>
    <div aria-hidden="true">
        <x-book-cover
            :book="$book"
            class="outline-1 outline-offset-[3px] outline-transparent transition-[outline-color] duration-200 group-hover:outline-ink/30 group-focus-visible:outline-ink/30"
        />
    </div>

    <div class="mt-4">
        <p class="text-[11px] font-medium leading-none text-stone">{{ $book->kategori }}</p>
        <h3 class="mt-2 text-balance font-serif text-[1.1rem] font-semibold leading-[1.32] tracking-[-0.012em] text-ink underline decoration-transparent underline-offset-[3px] transition-[text-decoration-color] group-hover:decoration-forest/55 group-focus-visible:decoration-forest/55">
            {{ $book->judul }}
        </h3>
        <p class="mt-1.5 text-[13px] leading-snug text-stone">{{ $book->pengarang }}</p>
        <div class="mt-3">
            <x-status-badge :status="$book->status_ketersediaan" />
        </div>
    </div>
</a>
