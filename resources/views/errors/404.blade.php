@php
    $heading = $title ?? 'Halaman tidak ditemukan';
    $body = $message ?? 'Halaman yang Anda cari tidak tersedia, sudah dipindahkan, atau alamatnya keliru. Anda dapat kembali ke beranda atau menelusuri katalog koleksi.';
@endphp

<x-layouts.public :title="$heading">
    <section class="mx-auto max-w-[1240px] px-5 py-16 sm:px-8 sm:py-20 lg:py-28">
        <div class="max-w-[640px]">
            <p class="select-none font-serif text-[5.5rem] font-semibold leading-none tracking-[-0.04em] text-line-strong sm:text-[7rem]" aria-hidden="true">404</p>

            <h1 class="mt-4 text-balance font-serif text-[2.3rem] font-semibold leading-[1.08] tracking-[-0.025em] text-ink sm:text-[2.9rem]">
                {{ $heading }}
            </h1>

            <p class="mt-4 max-w-[58ch] text-[15px] leading-[1.8] text-stone sm:text-base">
                {{ $body }}
            </p>

            <div class="mt-8 flex flex-wrap gap-2.5">
                <x-button href="{{ route('home') }}">
                    Kembali ke beranda
                    <x-icon name="arrow-right" class="size-4" />
                </x-button>
                <x-button href="{{ route('katalog.index') }}" variant="secondary">Buka katalog koleksi</x-button>
            </div>

            <p class="mt-8 text-sm leading-relaxed text-stone">
                Ingin mencari berdasarkan topik?
                <a href="{{ route('search') }}" class="text-forest underline decoration-forest/35 underline-offset-4 transition-colors hover:text-forest-dark hover:decoration-current">Gunakan pencarian semantik</a>.
            </p>
        </div>
    </section>
</x-layouts.public>
