@props(['value' => '', 'variant' => 'hero'])

@php
    $inputId = $variant === 'hero' ? 'hero-search' : 'page-search';
    $examples = [
        '"algoritma" "basis data"',
        'cara kerja memori',
        'sejarah rempah nusantara',
    ];
    $exampleChipClass = 'inline-flex min-h-8 cursor-pointer items-center gap-[0.3rem] rounded-[2px] border border-line bg-paper px-[0.65rem] py-[0.3rem] text-left font-mono text-[0.6875rem] leading-[1.35] text-stone transition-colors duration-150 hover:border-forest hover:bg-forest-tint hover:text-forest';
@endphp

<form action="{{ route('search') }}" method="GET" role="search" data-search-form {{ $attributes->class(['w-full']) }}>
    <label for="{{ $inputId }}" class="sr-only">Cari buku berdasarkan topik atau gagasan</label>

    <div class="grid grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-x-1 rounded-[3px] border border-line-strong bg-paper py-1.5 pl-4 pr-1.5 transition-[border-color,box-shadow] duration-200 focus-within:border-forest focus-within:ring-[3px] focus-within:ring-forest/10 max-[540px]:grid-cols-[auto_minmax(0,1fr)] max-[540px]:gap-y-2 max-[540px]:p-2">
        <x-icon name="search" class="ml-1 size-5 text-stone" />

        <input
            id="{{ $inputId }}"
            name="q"
            type="search"
            value="{{ $value }}"
            placeholder="Contoh: cara kerja memori manusia"
            class="h-[3.25rem] w-full min-w-0 border-0 bg-transparent px-2.5 text-base font-medium leading-[1.4] text-ink outline-none placeholder:font-normal placeholder:text-[#8F8880] focus:outline-none max-[540px]:h-12 max-[540px]:pl-1.5 max-[540px]:text-base sm:text-[1.0625rem] [&::-webkit-search-cancel-button]:cursor-pointer"
            autocomplete="off"
            autocapitalize="off"
            spellcheck="false"
            enterkeyhint="search"
            maxlength="500"
            required
            aria-describedby="{{ $inputId }}-help"
        >

        <x-button type="submit" size="search" class="max-[540px]:col-span-full max-[540px]:min-h-[2.9rem] max-[540px]:w-full">
            Cari buku
            <x-icon name="arrow-right" class="size-[18px]" />
        </x-button>
    </div>

    <p id="{{ $inputId }}-help" class="mt-3 text-[13px] leading-relaxed text-stone">
        Gunakan tanda kutip untuk multi-topik:
        <code class="rounded-[2px] border border-line bg-paper px-1.5 py-0.5 font-mono text-[11px] text-ink">"pemrograman" "web"</code>
    </p>
</form>

@if ($variant === 'hero')
    <div class="mt-4 flex flex-wrap items-center gap-2">
        <span class="mr-1 text-[13px] text-stone">Contoh:</span>
        @foreach ($examples as $example)
            <button type="button" class="{{ $exampleChipClass }}" data-fill-search="{{ $example }}">{{ $example }}</button>
        @endforeach
    </div>
@endif
