@php
    $embeddingReady = $book->embedding !== null;
@endphp

<div class="flex flex-wrap items-center gap-x-2.5 gap-y-1.5">
    <span class="flex items-center gap-1.5 whitespace-nowrap font-mono text-[10.5px] leading-none {{ $embeddingReady ? 'text-stone' : 'text-warning' }}">
        <span class="inline-block size-1.5 rounded-full {{ $embeddingReady ? 'bg-forest' : 'bg-ochre' }}" aria-hidden="true"></span>
        {{ $embeddingReady ? 'embedding siap' : 'embedding tertunda' }}
    </span>

    @unless ($embeddingReady)
        <form action="{{ route('admin.books.embed', $book->id_buku) }}" method="POST">
            @csrf
            <button
                type="submit"
                class="inline-flex min-h-6 cursor-pointer items-center gap-1 rounded-[2px] border-0 bg-transparent p-0 font-sans text-[11px] font-semibold leading-none text-forest underline decoration-forest/40 underline-offset-[3px] transition-colors hover:text-forest-dark hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest"
            >
                <x-icon name="refresh" class="size-3" />
                Sinkronkan
            </button>
        </form>
    @endunless
</div>
