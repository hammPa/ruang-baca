@props(['status'])

@php
    $isAvailable = $status === \App\Models\Buku::STATUS_TERSEDIA;
@endphp

<span {{ $attributes->class([
    'inline-flex items-center gap-[0.45rem] whitespace-nowrap font-sans text-xs font-semibold leading-[1.2]',
    'text-available' => $isAvailable,
    'text-unavailable' => ! $isAvailable,
]) }}>
    <span class="size-[0.42rem] shrink-0 rounded-full bg-current" aria-hidden="true"></span>
    {{ $status }}
</span>
