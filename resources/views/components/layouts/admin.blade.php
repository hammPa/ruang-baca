@props(['title' => 'Ruang Pustakawan'])

@php
    $adminUser = \Illuminate\Support\Facades\Auth::guard('admin')->user();
    $navItems = [
        [
            'label' => 'Daftar buku',
            'href' => route('admin.books.index'),
            'active' => request()->routeIs('admin.books.index', 'admin.books.edit'),
            'icon' => 'library',
        ],
        [
            'label' => 'Tambah buku',
            'href' => route('admin.books.create'),
            'active' => request()->routeIs('admin.books.create'),
            'icon' => 'plus',
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Ruang Pustakawan · Ruang Baca</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#1B4332">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400..600&family=Plus+Jakarta+Sans:ital,wght@0,400..700;1,400..700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400..700;1,8..60,400..700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[70] focus:rounded-[2px] focus:bg-forest focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-[#FAF9F6]"
    >Lewati ke konten utama</a>

    <div class="min-h-screen lg:grid lg:grid-cols-[264px_minmax(0,1fr)]">
        <aside
            id="admin-sidebar"
            class="fixed top-0 bottom-0 left-0 z-50 flex w-[276px] max-w-[86vw] -translate-x-full flex-col border-r border-line bg-paper transition-transform duration-200 data-open:translate-x-0 lg:sticky lg:z-10 lg:h-screen lg:w-auto lg:max-w-none lg:translate-x-0"
            aria-label="Navigasi ruang pustakawan"
        >
            <div class="flex h-[72px] shrink-0 items-center justify-between border-b border-line px-5">
                <x-brand :href="route('home')" :compact="true" />
                <button
                    type="button"
                    class="inline-flex size-10 items-center justify-center rounded-[2px] text-stone hover:bg-[#F5F4F1] hover:text-ink lg:hidden"
                    data-admin-sidebar-close
                >
                    <span class="sr-only">Tutup menu pengelolaan</span>
                    <x-icon name="close" class="size-5" />
                </button>
            </div>

            <div class="flex flex-1 flex-col overflow-y-auto px-4 py-6">
                <p class="px-3 font-serif text-[13px] italic text-stone">Ruang Pustakawan</p>

                <nav class="mt-4 flex flex-col gap-1" aria-label="Menu pengelolaan">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ $item['href'] }}"
                            class="flex min-h-11 items-center gap-[0.7rem] rounded-[2px] border-l-2 px-3 py-[0.55rem] text-sm no-underline transition-colors {{ $item['active'] ? 'border-forest bg-forest-tint font-semibold text-forest' : 'border-transparent font-medium text-stone hover:bg-[#F5F4F1] hover:text-ink' }}"
                            @if ($item['active']) aria-current="page" @endif
                        >
                            <x-icon :name="$item['icon']" class="size-[18px]" />
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="mt-auto pt-10">
                    <div class="border-t border-line pt-5">
                        <div class="flex items-center gap-3 px-1">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-[2px] bg-forest-tint font-serif text-sm font-semibold text-forest" aria-hidden="true">
                                {{ mb_strtoupper(mb_substr($adminUser?->username ?? 'P', 0, 1)) }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold leading-tight text-ink">{{ $adminUser?->username ?? 'Pustakawan' }}</p>
                                <p class="mt-0.5 text-xs text-stone">Pustakawan</p>
                            </div>
                        </div>

                        <form action="{{ route('admin.logout') }}" method="POST" class="mt-4">
                            @csrf
                            <x-button type="submit" variant="secondary" size="sm" class="w-full justify-start">
                                <x-icon name="log-out" class="size-4" />
                                Keluar dari akun
                            </x-button>
                        </form>
                    </div>

                    <a href="{{ route('home') }}" class="mt-4 inline-flex items-center gap-2 px-1 text-xs font-medium text-stone transition-colors hover:text-forest">
                        <x-icon name="arrow-left" class="size-3.5" />
                        Kembali ke katalog publik
                    </a>
                </div>
            </div>
        </aside>

        <div id="admin-sidebar-backdrop" class="fixed inset-0 z-40 bg-ink/45 lg:hidden" data-admin-sidebar-backdrop hidden></div>

        <div class="flex min-h-screen min-w-0 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-canvas px-4 lg:hidden">
                <button
                    type="button"
                    class="inline-flex size-10 shrink-0 items-center justify-center rounded-[2px] border border-line-strong bg-paper text-ink"
                    aria-controls="admin-sidebar"
                    aria-expanded="false"
                    data-admin-sidebar-toggle
                >
                    <span class="sr-only">Buka menu pengelolaan</span>
                    <x-icon name="menu" class="size-5" />
                </button>
                <span class="truncate font-serif text-lg font-semibold tracking-[-0.015em] text-ink">{{ $title }}</span>
            </header>

            <main id="main-content" class="flex-1 px-5 py-8 sm:px-8 lg:px-10 lg:py-10 xl:px-12">
                <div class="mx-auto w-full max-w-[1120px]">
                    <x-flash class="mb-6" />
                    {{ $slot }}
                </div>
            </main>

            <footer class="border-t border-line px-5 py-4 text-xs text-stone sm:px-8 lg:px-10 xl:px-12">
                <div class="mx-auto flex max-w-[1120px] flex-wrap items-center justify-between gap-2">
                    <span>Ruang Baca &middot; Ruang Pustakawan</span>
                    <span>Perubahan data tersimpan langsung di database.</span>
                </div>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
