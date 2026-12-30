@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
])

@php
    $base = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-[2px] border text-center font-semibold leading-[1.2] tracking-[-0.005em] whitespace-nowrap no-underline transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest disabled:cursor-not-allowed disabled:opacity-60 aria-disabled:cursor-not-allowed aria-disabled:opacity-60 aria-disabled:pointer-events-none';

    $sizes = [
        'sm' => 'min-h-9 px-3 py-1.5 text-[13px]',
        'md' => 'min-h-11 px-5 py-2.5 text-sm',
        'lg' => 'min-h-12 px-6 py-3 text-[15px]',
        'search' => 'min-h-13 px-[1.35rem] py-3 text-sm',
    ];

    $variants = [
        'primary' => 'border-transparent bg-forest text-[#FAF9F6] hover:bg-forest-dark',
        'secondary' => 'border-line-strong bg-paper text-ink hover:border-[#A8A29E] hover:bg-[#F5F4F1]',
        'quiet' => 'border-transparent bg-transparent text-forest hover:bg-forest-tint',
        'danger' => 'border-transparent bg-unavailable text-white hover:bg-[#991B1B]',
        'danger-outline' => 'border-danger-line bg-paper text-unavailable hover:border-[#DCAEA7] hover:bg-danger-soft',
    ];

    $tag = $href ? 'a' : 'button';
    $classes = [$base, $sizes[$size] ?? $sizes['md'], $variants[$variant] ?? $variants['primary']];
@endphp

<{{ $tag }}
    @if ($href)
        href="{{ $href }}"
    @else
        type="{{ $attributes->get('type', 'button') }}"
    @endif
    {{ $attributes->except('type')->class($classes) }}
>{{ $slot }}</{{ $tag }}>
