<x-layouts.admin title="Ubah Buku">
    <nav aria-label="Remah roti" class="flex items-center gap-2 text-xs text-stone">
        <a href="{{ route('admin.books.index') }}" class="transition-colors hover:text-forest">Daftar buku</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page" class="text-ink">Ubah buku</span>
    </nav>

    <div class="mt-5">
        <p class="font-mono text-[11px] leading-none text-stone">
            No. RB·{{ str_pad((string) $book->id_buku, 3, '0', STR_PAD_LEFT) }}
        </p>
        <h1 class="mt-3 text-balance font-serif text-[2rem] font-semibold leading-tight tracking-[-0.025em] text-ink sm:text-[2.35rem]">
            Ubah data buku
        </h1>
        <p class="mt-2 max-w-[64ch] text-sm leading-[1.7] text-stone">
            Perbarui informasi bibliografi, abstrak, atau status ketersediaan. Judul dan abstrak dikirim ulang ke layanan model untuk menghasilkan embedding baru; vektornya disimpan di database.
        </p>
    </div>

    <div class="mt-7">
        @include('admin.books.partials.form', [
            'book' => $book,
            'categories' => $categories,
            'action' => route('admin.books.update', $book->id_buku),
            'method' => 'PUT',
            'submitLabel' => 'Simpan perubahan',
            'cancelUrl' => route('admin.books.index'),
        ])
    </div>
</x-layouts.admin>
