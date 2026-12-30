@props(['title' => null, 'description' => null])

@php
    $pageTitle = $title ? $title.' — Ruang Baca' : 'Ruang Baca — Katalog Semantik Perpustakaan';
    $metaDescription = $description ?? 'Telusuri koleksi perpustakaan melalui pencarian makna, temukan buku yang relevan, dan jelajahi rekomendasi bacaan dari Ruang Baca.';
    $isAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->check();
    $navItems = [
        ['label' => 'Beranda', 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Katalog', 'href' => route('katalog.index'), 'active' => request()->routeIs('katalog.*', 'buku.*')],
        ['label' => 'Pencarian semantik', 'href' => route('search'), 'active' => request()->routeIs('search')],
    ];
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-pt-24">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="theme-color" content="#1B4332">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400..600&family=Plus+Jakarta+Sans:ital,wght@0,400..700;1,400..700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400..700;1,8..60,400..700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-canvas font-sans text-ink antialiased">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-[2px] focus:bg-forest focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-[#FAF9F6]"
    >Lewati ke konten utama</a>

    <div class="h-1 bg-forest" aria-hidden="true"></div>

    <header class="sticky top-0 z-40 border-b border-line bg-canvas">
        <div class="mx-auto flex h-[70px] max-w-[1240px] items-center justify-between gap-6 px-5 sm:px-8">
            <x-brand :href="route('home')" />

            <nav aria-label="Navigasi utama" class="hidden items-center gap-8 lg:flex">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['href'] }}"
                        class="relative inline-flex min-h-11 items-center px-0.5 text-sm font-medium no-underline transition-colors {{ $item['active'] ? 'text-ink' : 'text-stone hover:text-ink' }}"
                        @if ($item['active']) aria-current="page" @endif
                    >
                        {{ $item['label'] }}
                        @if ($item['active'])
                            <span class="absolute inset-x-0 bottom-[0.35rem] h-0.5 bg-forest" aria-hidden="true"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-3 lg:flex">
                <span class="h-5 w-px bg-line-strong" aria-hidden="true"></span>
                <x-button :href="$isAdmin ? route('admin.books.index') : route('admin.login')" variant="secondary" size="sm">
                    {{ $isAdmin ? 'Ruang pustakawan' : 'Masuk pustakawan' }}
                </x-button>
            </div>

            <button
                type="button"
                class="inline-flex size-11 items-center justify-center rounded-[2px] border border-line-strong bg-paper text-ink lg:hidden"
                aria-controls="site-mobile-nav"
                aria-expanded="false"
                data-mobile-nav-toggle
            >
                <span class="sr-only" data-mobile-nav-label>Buka menu navigasi</span>
                <x-icon name="menu" class="size-5" data-mobile-nav-icon-open />
                <x-icon name="close" class="hidden size-5" data-mobile-nav-icon-close />
            </button>
        </div>

        <div id="site-mobile-nav" class="border-t border-line bg-paper lg:hidden" hidden>
            <nav aria-label="Navigasi seluler" class="mx-auto max-w-[1240px] px-5 pb-5 pt-2 sm:px-8">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['href'] }}"
                        class="flex min-h-12 items-center justify-between border-b border-line px-1 py-[0.65rem] text-[0.9375rem] no-underline transition-colors {{ $item['active'] ? 'font-semibold text-forest' : 'font-medium text-ink hover:text-forest' }}"
                        @if ($item['active']) aria-current="page" @endif
                    >
                        <span>{{ $item['label'] }}</span>
                        <x-icon name="arrow-right" class="size-4 text-stone" />
                    </a>
                @endforeach

                <x-button :href="$isAdmin ? route('admin.books.index') : route('admin.login')" variant="secondary" class="mt-4 w-full">
                    {{ $isAdmin ? 'Buka ruang pustakawan' : 'Masuk pustakawan' }}
                </x-button>
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-auto border-t border-line bg-paper">
        <div class="mx-auto max-w-[1240px] px-5 py-12 sm:px-8 lg:py-14">
            <div class="grid gap-10 md:grid-cols-12">
                <div class="md:col-span-6 lg:col-span-5">
                    <x-brand :href="route('home')" />
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-stone">
                        Katalog semantik perpustakaan yang membantu pembaca menemukan buku dari gagasan, bukan hanya dari judul yang diingat.
                    </p>
                </div>

                <div class="md:col-span-3 lg:col-start-7">
                    <h2 class="font-serif text-base font-semibold text-ink">Jelajahi</h2>
                    <ul class="mt-4 flex flex-col gap-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="text-stone transition-colors hover:text-forest">Beranda</a></li>
                        <li><a href="{{ route('katalog.index') }}" class="text-stone transition-colors hover:text-forest">Katalog koleksi</a></li>
                        <li><a href="{{ route('search') }}" class="text-stone transition-colors hover:text-forest">Pencarian semantik</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h2 class="font-serif text-base font-semibold text-ink">Ruang pustakawan</h2>
                    <ul class="mt-4 flex flex-col gap-2.5 text-sm">
                        <li>
                            <a href="{{ $isAdmin ? route('admin.books.index') : route('admin.login') }}" class="text-stone transition-colors hover:text-forest">
                                {{ $isAdmin ? 'Kelola data buku' : 'Masuk ke panel admin' }}
                            </a>
                        </li>
                        @if ($isAdmin)
                            <li><a href="{{ route('admin.books.create') }}" class="text-stone transition-colors hover:text-forest">Tambahkan buku baru</a></li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col gap-2 border-t border-line pt-6 text-xs leading-relaxed text-stone sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} Ruang Baca. Katalog semantik perpustakaan.</p>
                <p>Ditenagai pencarian makna dan rekomendasi koleksi.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
