<dialog
    id="delete-dialog"
    class="m-auto w-[min(92vw,28rem)] max-w-none rounded-[4px] border border-line bg-paper p-0 text-ink backdrop:bg-ink/50"
    aria-labelledby="delete-dialog-title"
    data-delete-dialog
>
    <form method="POST" action="#" data-delete-form>
        @csrf
        @method('DELETE')

        <div class="p-6 sm:p-7">
            <span class="flex size-10 items-center justify-center rounded-[2px] bg-danger-soft text-unavailable" aria-hidden="true">
                <x-icon name="trash" class="size-5" />
            </span>

            <h2 id="delete-dialog-title" class="mt-4 font-serif text-[1.5rem] font-semibold leading-tight tracking-[-0.015em] text-ink">
                Hapus buku dari koleksi?
            </h2>

            <p class="mt-2.5 text-sm leading-[1.7] text-stone">
                Buku
                <strong class="font-semibold text-ink" data-delete-book-title></strong>
                akan dihapus permanen dari database dan cache layanan model. Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <div class="flex flex-col-reverse gap-2 border-t border-line bg-canvas px-6 py-4 sm:flex-row sm:justify-end">
            <x-button type="button" variant="secondary" data-delete-cancel>Tidak jadi</x-button>
            <x-button type="submit" variant="danger">
                <x-icon name="trash" class="size-4" />
                Hapus buku
            </x-button>
        </div>
    </form>
</dialog>
