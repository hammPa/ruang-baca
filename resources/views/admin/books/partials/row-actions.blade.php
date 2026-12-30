<div class="flex flex-wrap items-center gap-2 {{ ($nowrap ?? false) ? 'xl:flex-nowrap' : '' }}">
    <x-button href="{{ route('admin.books.edit', $book->id_buku) }}" variant="secondary" size="sm" aria-label="Ubah buku {{ $book->judul }}">
        <x-icon name="pencil" class="size-3.5" />
        Ubah
    </x-button>

    <form action="{{ route('admin.books.status', $book->id_buku) }}" method="POST">
        @csrf
        @method('PATCH')
        <x-button
            type="submit"
            variant="quiet"
            size="sm"
            title="{{ $book->isAvailable() ? 'Ubah status menjadi Tidak Tersedia' : 'Ubah status menjadi Tersedia' }}"
            aria-label="{{ $book->isAvailable() ? 'Tandai '.$book->judul.' sebagai Tidak Tersedia' : 'Tandai '.$book->judul.' sebagai Tersedia' }}"
        >
            <x-icon name="refresh" class="size-3.5" />
            {{ $book->isAvailable() ? 'Tandai tidak tersedia' : 'Tandai tersedia' }}
        </x-button>
    </form>

    <x-button
        type="button"
        variant="danger-outline"
        size="sm"
        data-delete-action="{{ route('admin.books.destroy', $book->id_buku) }}"
        data-delete-title="{{ $book->judul }}"
        aria-label="Hapus buku {{ $book->judul }}"
    >
        <x-icon name="trash" class="size-3.5" />
        Hapus
    </x-button>
</div>
