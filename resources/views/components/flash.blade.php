@php
    $tones = [
        'success' => ['icon' => 'check-circle', 'role' => 'status', 'label' => 'Berhasil', 'tone' => 'border-[#C9DACD] bg-[#F2F7F3] text-forest'],
        'warning' => ['icon' => 'alert-triangle', 'role' => 'alert', 'label' => 'Perhatian', 'tone' => 'border-warning-line bg-warning-soft text-[#6B470E]'],
        'error' => ['icon' => 'alert-triangle', 'role' => 'alert', 'label' => 'Kendala', 'tone' => 'border-danger-line bg-danger-soft text-[#8F1D1D]'],
        'info' => ['icon' => 'info', 'role' => 'status', 'label' => 'Informasi', 'tone' => 'border-line bg-[#F5F4F1] text-stone'],
    ];
    $hasFlash = collect(array_keys($tones))->contains(fn ($key) => session()->has($key));
@endphp

@if ($hasFlash)
    <div {{ $attributes->class(['flex flex-col gap-3']) }}>
        @foreach ($tones as $key => $tone)
            @if (session()->has($key))
                <div class="flex items-start gap-[0.7rem] rounded-[3px] border px-4 py-[0.9rem] text-sm leading-[1.6] {{ $tone['tone'] }}" role="{{ $tone['role'] }}" data-flash>
                    <x-icon :name="$tone['icon']" class="mt-0.5 size-[18px]" />
                    <div class="min-w-0 flex-1">
                        <span class="sr-only">{{ $tone['label'] }}:</span>{{ session($key) }}
                    </div>
                    <button
                        type="button"
                        class="-my-[0.3rem] -mr-[0.35rem] ml-auto inline-flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-[2px] border-0 bg-transparent text-inherit opacity-65 transition-[opacity,background-color] hover:bg-ink/5 hover:opacity-100"
                        data-dismiss-flash
                        aria-label="Tutup pemberitahuan"
                    >
                        <x-icon name="close" class="size-4" />
                    </button>
                </div>
            @endif
        @endforeach
    </div>
@endif
