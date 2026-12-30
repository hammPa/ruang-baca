@php
    $labelClass = 'mb-[0.45rem] block text-[0.8125rem] font-semibold leading-[1.4] text-ink';
    $fieldClass = 'block min-h-[2.875rem] w-full rounded-[3px] border border-line-strong bg-paper px-[0.85rem] py-[0.65rem] font-sans text-[0.9375rem] font-medium leading-[1.5] text-ink transition-[border-color,box-shadow] placeholder:font-normal placeholder:text-[#A8A29E] hover:border-[#B8B2AC] focus:border-forest focus:outline-none focus:ring-[3px] focus:ring-forest/12 aria-invalid:border-unavailable aria-invalid:focus:border-unavailable aria-invalid:focus:ring-unavailable/12';
    $errorClass = 'mt-[0.45rem] flex items-start gap-[0.35rem] text-[0.8125rem] font-medium leading-[1.5] text-unavailable';
@endphp

<x-layouts.auth title="Masuk Pustakawan">
    <div>
        <h1 class="text-balance font-serif text-[2.2rem] font-semibold leading-[1.08] tracking-[-0.026em] text-ink sm:text-[2.45rem]">
            Masuk ke ruang pustakawan
        </h1>
        <p class="mt-3 text-sm leading-[1.7] text-stone">
            Gunakan akun pustakawan untuk mengelola koleksi, status ketersediaan, dan indeks makna buku.
        </p>
    </div>

    <x-flash class="mt-6" />

    <form action="{{ route('admin.login.attempt') }}" method="POST" class="mt-7 flex flex-col gap-5">
        @csrf

        <div>
            <label for="username" class="{{ $labelClass }}">Username</label>
            <input
                id="username"
                name="username"
                type="text"
                value="{{ old('username') }}"
                class="{{ $fieldClass }}"
                placeholder="Masukkan username"
                required
                autofocus
                maxlength="50"
                autocomplete="username"
                autocapitalize="none"
                spellcheck="false"
                @error('username') aria-invalid="true" aria-describedby="username-error" @enderror
            >
            @error('username')
                <p id="username-error" class="{{ $errorClass }}">
                    <x-icon name="alert-triangle" class="mt-px size-3.5" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div>
            <label for="password" class="{{ $labelClass }}">Password</label>
            <div class="relative">
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="{{ $fieldClass }} pr-12"
                    placeholder="Masukkan password"
                    required
                    autocomplete="current-password"
                    data-password-input
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                >
                <button
                    type="button"
                    class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-r-[3px] text-stone transition-colors hover:text-ink"
                    data-toggle-password
                    aria-label="Tampilkan password"
                    aria-pressed="false"
                >
                    <x-icon name="eye" class="size-[18px]" data-password-icon-show />
                    <x-icon name="eye-off" class="hidden size-[18px]" data-password-icon-hide />
                </button>
            </div>
            @error('password')
                <p id="password-error" class="{{ $errorClass }}">
                    <x-icon name="alert-triangle" class="mt-px size-3.5" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <x-button type="submit" size="lg" class="mt-1 w-full">
            Masuk
            <x-icon name="arrow-right" class="size-[18px]" />
        </x-button>
    </form>

    @if (app()->environment('local'))
        <div class="mt-7 border-t border-line pt-5">
            <p class="text-[13px] leading-relaxed text-stone">
                Akun awal untuk pengujian lokal:
                <code class="font-mono text-xs text-ink">admin</code> /
                <code class="font-mono text-xs text-ink">admin123</code>
            </p>
        </div>
    @endif

    <p class="mt-6 text-sm leading-relaxed text-stone">
        Ingin mencari buku tanpa masuk?
        <a href="{{ route('home') }}" class="text-forest underline decoration-forest/35 underline-offset-4 transition-colors hover:text-forest-dark hover:decoration-current">Kembali ke katalog publik</a>
    </p>
</x-layouts.auth>
