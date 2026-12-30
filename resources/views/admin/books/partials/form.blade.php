@php
    $isEdit = $book->exists;
    $statusValue = old('status_ketersediaan', $book->status_ketersediaan ?? \App\Models\Buku::STATUS_TERSEDIA);
    $abstrakValue = old('abstrak', $book->abstrak ?? '');

    $labelClass = 'mb-[0.45rem] block text-[0.8125rem] font-semibold leading-[1.4] text-ink';
    $labelInlineClass = 'block text-[0.8125rem] font-semibold leading-[1.4] text-ink';
    $fieldClass = 'block min-h-[2.875rem] w-full rounded-[3px] border border-line-strong bg-paper px-[0.85rem] py-[0.65rem] font-sans text-[0.9375rem] font-medium leading-[1.5] text-ink transition-[border-color,box-shadow] placeholder:font-normal placeholder:text-[#A8A29E] hover:border-[#B8B2AC] focus:border-forest focus:outline-none focus:ring-[3px] focus:ring-forest/12 aria-invalid:border-unavailable aria-invalid:focus:border-unavailable aria-invalid:focus:ring-unavailable/12';
    $helpClass = 'mt-[0.45rem] text-[0.8125rem] leading-[1.55] text-stone';
    $errorClass = 'mt-[0.45rem] flex items-start gap-[0.35rem] text-[0.8125rem] font-medium leading-[1.5] text-unavailable';
@endphp

<div class="grid gap-6 lg:grid-cols-12 lg:items-start">
    <form
        action="{{ $action }}"
        method="POST"
        class="lg:col-span-8"
        novalidate
    >
        @csrf
        @if ($method)
            @method($method)
        @endif

        <div class="rounded-[3px] border border-line bg-paper p-5 sm:p-7">
            @if ($errors->any())
                <div class="mb-6 flex items-start gap-[0.7rem] rounded-[3px] border border-danger-line bg-danger-soft px-4 py-[0.9rem] text-sm leading-[1.6] text-[#8F1D1D]" role="alert">
                    <x-icon name="alert-triangle" class="mt-0.5 size-[18px]" />
                    <div class="min-w-0">
                        <p class="font-semibold text-ink">Periksa kembali isian formulir.</p>
                        <p class="mt-0.5 text-[13px] leading-relaxed">Beberapa kolom belum diisi atau perlu diperbaiki sebelum buku dapat disimpan.</p>
                    </div>
                </div>
            @endif

            <div class="flex flex-col gap-6">
                <div>
                    <label for="judul" class="{{ $labelClass }}">
                        Judul buku <span class="text-unavailable" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="judul"
                        name="judul"
                        type="text"
                        value="{{ old('judul', $book->judul) }}"
                        class="{{ $fieldClass }}"
                        placeholder="Contoh: Logika dan Algoritma"
                        maxlength="255"
                        autocomplete="off"
                        required
                        @error('judul') aria-invalid="true" aria-describedby="judul-error" @enderror
                    >
                    @error('judul')
                        <p id="judul-error" class="{{ $errorClass }}">
                            <x-icon name="alert-triangle" class="mt-px size-3.5" />
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="pengarang" class="{{ $labelClass }}">
                        Pengarang <span class="text-unavailable" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="pengarang"
                        name="pengarang"
                        type="text"
                        value="{{ old('pengarang', $book->pengarang) }}"
                        class="{{ $fieldClass }}"
                        placeholder="Nama penulis atau penyusun"
                        maxlength="255"
                        autocomplete="off"
                        required
                        @error('pengarang') aria-invalid="true" aria-describedby="pengarang-error" @enderror
                    >
                    @error('pengarang')
                        <p id="pengarang-error" class="{{ $errorClass }}">
                            <x-icon name="alert-triangle" class="mt-px size-3.5" />
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div class="grid gap-6 sm:grid-cols-2 sm:gap-5">
                    <div>
                        <label for="kategori" class="{{ $labelClass }}">
                            Kategori <span class="text-unavailable" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="kategori"
                            name="kategori"
                            type="text"
                            value="{{ old('kategori', $book->kategori) }}"
                            class="{{ $fieldClass }}"
                            placeholder="Contoh: Pemrograman"
                            list="category-suggestions"
                            maxlength="100"
                            autocomplete="off"
                            required
                            aria-describedby="kategori-help @error('kategori') kategori-error @enderror"
                            @error('kategori') aria-invalid="true" @enderror
                        >
                        <datalist id="category-suggestions">
                            @foreach ($categories as $category)
                                <option value="{{ $category }}"></option>
                            @endforeach
                        </datalist>
                        <p id="kategori-help" class="{{ $helpClass }}">Pilih kategori yang sudah ada atau tulis kategori baru.</p>
                        @error('kategori')
                            <p id="kategori-error" class="{{ $errorClass }}">
                                <x-icon name="alert-triangle" class="mt-px size-3.5" />
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <fieldset>
                        <legend class="{{ $labelClass }}">
                            Status ketersediaan <span class="text-unavailable" aria-hidden="true">*</span>
                        </legend>

                        <div class="grid grid-cols-2 gap-2.5">
                            @foreach (\App\Models\Buku::STATUSES as $status)
                                @php $isAvailableOption = $status === \App\Models\Buku::STATUS_TERSEDIA; @endphp
                                <label class="flex min-h-[46px] cursor-pointer items-center gap-2.5 rounded-[3px] border border-line-strong bg-paper px-3 py-2.5 text-[13px] font-medium text-stone transition-colors hover:border-[#B8B2AC] has-[:checked]:border-forest has-[:checked]:bg-forest-tint has-[:checked]:text-ink has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-forest">
                                    <input
                                        type="radio"
                                        name="status_ketersediaan"
                                        value="{{ $status }}"
                                        class="peer sr-only"
                                        @checked($statusValue === $status)
                                    >
                                    <span
                                        class="size-2 shrink-0 rounded-full opacity-50 peer-checked:opacity-100 {{ $isAvailableOption ? 'bg-available' : 'bg-unavailable' }}"
                                        aria-hidden="true"
                                    ></span>
                                    <span class="leading-snug">{{ $status }}</span>
                                    <x-icon name="check" class="ml-auto hidden size-3.5 shrink-0 text-forest peer-checked:block" />
                                </label>
                            @endforeach
                        </div>

                        @error('status_ketersediaan')
                            <p class="{{ $errorClass }}">
                                <x-icon name="alert-triangle" class="mt-px size-3.5" />
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </fieldset>
                </div>

                <div>
                    <div class="mb-2 flex items-baseline justify-between gap-3">
                        <label for="abstrak" class="{{ $labelInlineClass }}">
                            Abstrak <span class="text-unavailable" aria-hidden="true">*</span>
                        </label>
                        <span id="abstrak-count" class="font-mono text-[11px] leading-none text-stone" data-abstrak-count>
                            {{ number_format(mb_strlen($abstrakValue), 0, ',', '.') }} / 20.000
                        </span>
                    </div>

                    <textarea
                        id="abstrak"
                        name="abstrak"
                        class="{{ $fieldClass }} min-h-48 resize-y leading-[1.75]"
                        rows="9"
                        maxlength="20000"
                        placeholder="Tuliskan ringkasan isi buku, topik utama, dan untuk siapa buku ini ditujukan..."
                        required
                        aria-describedby="abstrak-help abstrak-count @error('abstrak') abstrak-error @enderror"
                        data-abstrak-input
                        @error('abstrak') aria-invalid="true" @enderror
                    >{{ $abstrakValue }}</textarea>

                    <p id="abstrak-help" class="{{ $helpClass }}">
                        Abstrak menjadi bahan utama pencarian semantik dan rekomendasi. Semakin jelas isinya, semakin tepat hasil yang ditampilkan.
                    </p>

                    @error('abstrak')
                        <p id="abstrak-error" class="{{ $errorClass }}">
                            <x-icon name="alert-triangle" class="mt-px size-3.5" />
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mt-5 flex flex-col-reverse gap-2.5 sm:flex-row sm:items-center sm:justify-between">
            <x-button href="{{ route('admin.books.index') }}" variant="quiet" class="self-start sm:self-auto">
                <x-icon name="arrow-left" class="size-4" />
                Kembali ke daftar
            </x-button>

            <div class="flex flex-col-reverse gap-2.5 sm:flex-row sm:items-center">
                <x-button href="{{ $cancelUrl }}" variant="secondary">Batal</x-button>
                <x-button type="submit">
                    <x-icon name="check" class="size-4" />
                    {{ $submitLabel }}
                </x-button>
            </div>
        </div>
    </form>

    <aside class="lg:col-span-4">
        <div class="rounded-[3px] border border-line bg-paper p-5 sm:p-6 lg:sticky lg:top-6">
            <div class="flex items-center gap-2.5">
                <span class="flex size-8 shrink-0 items-center justify-center rounded-[2px] bg-forest-tint text-forest" aria-hidden="true">
                    <x-icon name="info" class="size-4" />
                </span>
                <h2 class="font-serif text-lg font-semibold leading-tight tracking-[-0.012em] text-ink">
                    {{ $isEdit ? 'Kapan embedding diperbarui?' : 'Tentang embedding buku' }}
                </h2>
            </div>

            @if ($isEdit)
                <div class="mt-4 flex flex-col gap-3.5 text-sm leading-[1.7] text-stone">
                    <p>
                        Embedding <strong class="font-semibold text-ink">hanya diperbarui otomatis jika judul atau abstrak berubah</strong>.
                        Aplikasi mengirim judul dan abstrak ke layanan model, lalu menyimpan vektor yang dikembalikan ke database.
                    </p>
                    <p>
                        Perubahan pada pengarang, kategori, atau status ketersediaan tidak memicu pembuatan ulang embedding. Jika status berubah, aplikasi hanya menyinkronkan status cache ke layanan model.
                    </p>
                </div>
            @else
                <div class="mt-4 flex flex-col gap-3.5 text-sm leading-[1.7] text-stone">
                    <p>
                        Setelah buku disimpan, aplikasi mengirim judul dan abstrak ke layanan model. Vektor embedding yang dikembalikan layanan langsung disimpan ke database agar buku dapat muncul di pencarian semantik dan rekomendasi.
                    </p>
                    <p>
                        Pengarang, kategori, dan status ketersediaan tidak memengaruhi isi embedding, tetapi status tetap disimpan bersama data buku.
                    </p>
                </div>
            @endif

            <div class="mt-5 border-t border-line pt-4">
                <p class="text-sm leading-[1.7] text-stone">
                    Jika layanan model sedang nonaktif atau responsnya tidak valid, perubahan tetap tersimpan di database dan buku ditandai <em class="italic">embedding tertunda</em>. Setelah layanan aktif, klik tombol <strong class="font-semibold text-ink">Sinkronkan</strong> pada daftar buku (atau ubah judul/abstrak) untuk membuat embedding.
                </p>
            </div>
        </div>
    </aside>
</div>
