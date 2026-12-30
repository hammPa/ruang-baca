<x-layouts.public title="Terjadi Kendala">
    <section class="mx-auto max-w-[1240px] px-5 py-16 sm:px-8 sm:py-20 lg:py-28">
        <div class="max-w-[640px]">
            <p class="select-none font-serif text-[5.5rem] font-semibold leading-none tracking-[-0.04em] text-line-strong sm:text-[7rem]" aria-hidden="true">500</p>

            <h1 class="mt-4 text-balance font-serif text-[2.3rem] font-semibold leading-[1.08] tracking-[-0.025em] text-ink sm:text-[2.9rem]">
                Halaman ini belum dapat ditampilkan
            </h1>

            <p class="mt-4 max-w-[58ch] text-[15px] leading-[1.8] text-stone sm:text-base">
                Terjadi kendala di server saat memproses permintaan Anda. Data koleksi tetap aman; silakan muat ulang halaman beberapa saat lagi atau kembali ke beranda.
            </p>

            <div class="mt-8 flex flex-wrap gap-2.5">
                <x-button href="{{ route('home') }}">
                    Kembali ke beranda
                    <x-icon name="arrow-right" class="size-4" />
                </x-button>
                <x-button href="{{ route('katalog.index') }}" variant="secondary">Buka katalog koleksi</x-button>
            </div>
        </div>
    </section>
</x-layouts.public>
