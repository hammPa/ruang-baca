@props(['book', 'mini' => false])

@php
    $style = \App\Support\BookCoverStyle::for($book);
    $isLongTitle = mb_strlen($book->judul) > 38;

    $rootClasses = array_filter([
        'relative isolate @container flex aspect-[2/3] w-full flex-col overflow-hidden bg-[var(--cover-bg)] text-left text-[var(--cover-ink)]',
        $mini
            ? 'rounded-[1px_3px_3px_1px] p-[11%] shadow-[inset_3px_0_#0000001a,inset_4px_0_#ffffff0f]'
            : 'rounded-[2px_4px_4px_2px] shadow-[inset_5px_0_#0000001a,inset_6px_0_#ffffff0f]',
        $mini ? null : ($style['variant'] === 'v2' ? 'p-[12%]' : 'p-[10%]'),
    ]);

    $motifClasses = match ($style['variant']) {
        'v0' => 'absolute bottom-[17%] right-[-13%] z-0 aspect-square w-1/2 rounded-full border border-[var(--cover-line)]',
        'v1' => 'absolute inset-x-0 bottom-[19%] z-0 h-[17%] bg-[var(--cover-accent)] opacity-[0.22]',
        default => 'absolute inset-[4.5%] z-0 border border-[var(--cover-line)]',
    };

    if ($mini) {
        $titleClasses = 'relative z-[1] line-clamp-4 font-serif text-[clamp(0.5rem,17.5cqw,0.78rem)] font-semibold leading-[1.18] tracking-[-0.01em] text-balance';
    } elseif ($isLongTitle) {
        $titleClasses = 'relative z-[1] mt-[11%] line-clamp-4 font-serif text-[clamp(0.86rem,8.2cqw,1.65rem)] font-semibold leading-[1.12] tracking-[-0.018em] text-balance @max-[130px]:text-[clamp(0.68rem,11cqw,0.86rem)]';
    } else {
        $titleClasses = 'relative z-[1] mt-[11%] line-clamp-3 font-serif text-[clamp(0.95rem,9.2cqw,1.85rem)] font-semibold leading-[1.12] tracking-[-0.018em] text-balance @max-[130px]:text-[clamp(0.72rem,12cqw,0.92rem)]';
    }
@endphp

<div
    {{ $attributes->class($rootClasses) }}
    style="--cover-bg: {{ $style['bg'] }}; --cover-ink: {{ $style['ink'] }}; --cover-accent: {{ $style['accent'] }}; --cover-muted: {{ $style['muted'] }}; --cover-line: {{ $style['line'] }};"
    aria-hidden="true"
>
    @unless ($mini)
        <span class="{{ $motifClasses }}"></span>

        <div class="relative z-[1] flex items-start justify-between gap-2.5 font-sans text-[clamp(0.45rem,3.3cqw,0.65rem)] font-semibold uppercase leading-[1.35] tracking-[0.1em] text-[var(--cover-muted)] @max-[130px]:justify-end @max-[130px]:text-[clamp(0.44rem,5.2cqw,0.56rem)]">
            <span class="max-w-[68%] @max-[130px]:hidden">{{ $book->kategori }}</span>
            <span class="shrink-0 font-mono font-medium normal-case tracking-[0.02em]">{{ $style['number'] }}</span>
        </div>
    @endunless

    <p class="{{ $titleClasses }}">{{ $book->judul }}</p>

    @unless ($mini)
        <div class="relative z-[1] mt-auto">
            <span class="mb-[6%] block h-px bg-[var(--cover-line)] @max-[130px]:mb-[7%]"></span>
            <span class="block font-sans text-[clamp(0.55rem,3.8cqw,0.75rem)] font-medium leading-[1.35] tracking-[0.005em] text-[var(--cover-ink)] opacity-[0.88] @max-[130px]:text-[clamp(0.5rem,5.6cqw,0.62rem)]">{{ $book->pengarang }}</span>
        </div>
    @endunless
</div>
