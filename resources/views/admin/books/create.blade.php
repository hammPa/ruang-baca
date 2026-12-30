<x-layouts.admin title="Tambah Buku">
    <nav aria-label="Remah roti" class="flex items-center gap-2 text-xs text-stone">
        <a href="{{ route('admin.books.index') }}" class="transition-colors hover:text-forest">Daftar buku</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page" class="text-ink">Tambah buku</span>
    </nav>

    <div class="mt-5">
        <h1 class="font-serif text-[2rem] font-semibold leading-tight tracking-[-0.025em] text-ink sm:text-[2.35rem]">
            Tambah buku baru
        </h1>
        <p class="mt-2 max-w-[62ch] text-sm leading-[1.7] text-stone">
            Lengkapi data buku di bawah ini. Setelah tersimpan, judul dan abstrak dikirim ke layanan model; vektor embedding yang dikembalikan langsung disimpan ke database agar buku dapat ditemukan melalui pencarian makna.
        </p>
    </div>

    <div class="mt-7">
        @include('admin.books.partials.form', [
            'book' => $book,
            'categories' => $categories,
            'action' => route('admin.books.store'),
            'method' => null,
            'submitLabel' => 'Simpan buku',
            'cancelUrl' => route('admin.books.index'),
        ])
    </div>
</x-layouts.admin>
