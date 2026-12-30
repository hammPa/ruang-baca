@props(['score', 'label' => 'kemiripan'])

@php
    $scoreValue = max(0.0, min(1.0, (float) $score));
    $scoreText = number_format((float) $score, 2, '.', '');
    $width = round($scoreValue * 100, 1);
@endphp

<div {{ $attributes }}>
    <div class="flex items-baseline justify-between gap-3">
        <span class="font-mono text-[11px] leading-none text-stone">{{ $label }}</span>
        <span class="font-mono text-[15px] font-medium leading-none tabular-nums text-ink">{{ $scoreText }}</span>
    </div>
    <div class="mt-2.5 h-[3px] w-full overflow-hidden rounded-full bg-line" aria-hidden="true">
        <div class="h-full rounded-full bg-forest" style="width: {{ $width }}%"></div>
    </div>
</div>
