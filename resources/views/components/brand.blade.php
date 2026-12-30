@props(['href' => null, 'compact' => false, 'inverted' => false])

@php
    $tag = $href ? 'a' : 'div';
    $markColor = $inverted ? 'text-[#D7E1DA]' : 'text-forest';
    $wordColor = $inverted ? 'text-[#FAF9F6]' : 'text-ink';
    $subColor = $inverted ? 'text-[#BFD0C5]' : 'text-stone';
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" @endif
    {{ $attributes->class(['inline-flex items-center gap-2.5 rounded-[2px] no-underline']) }}
>
    <svg width="27" height="31" viewBox="0 0 27 31" fill="none" class="shrink-0 {{ $markColor }}" aria-hidden="true">
        <rect x="1" y="1" width="25" height="29" rx="1" stroke="currentColor" stroke-width="1.5" />
        <path d="M7.5 1v29M12.5 1v29" stroke="currentColor" stroke-width="1.5" />
        <rect x="17" y="7" width="5.5" height="8" fill="currentColor" />
    </svg>

    <span class="flex flex-col">
        <span class="font-serif text-[1.35rem] font-semibold leading-none tracking-[-0.022em] {{ $wordColor }}">Ruang Baca</span>
        @if (! $compact)
            <span class="mt-1 font-serif text-[0.78rem] italic leading-none {{ $subColor }}">Katalog semantik</span>
        @endif
    </span>
</{{ $tag }}>
