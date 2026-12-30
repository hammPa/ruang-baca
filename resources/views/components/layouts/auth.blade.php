@props(['title' => 'Masuk Pustakawan'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Ruang Baca</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#1B4332">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400..600&family=Plus+Jakarta+Sans:ital,wght@0,400..700;1,400..700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400..700;1,8..60,400..700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <div class="grid min-h-screen lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
        <aside class="relative hidden flex-col justify-between overflow-hidden bg-forest p-10 text-[#FAF9F6] lg:flex xl:p-14">
            <!-- Rak abstrak: garis vertikal tenang yang menggemakan punggung buku -->
            <div class="pointer-events-none absolute bottom-0 right-8 flex h-[62%] items-end gap-2 opacity-[0.14] xl:right-12" aria-hidden="true">
                <span class="h-[68%] w-8 bg-[#FAF9F6]"></span>
                <span class="h-[88%] w-11 bg-[#FAF9F6]"></span>
                <span class="h-[54%] w-7 bg-[#FAF9F6]"></span>
                <span class="h-[78%] w-10 bg-[#FAF9F6]"></span>
                <span class="h-[46%] w-9 bg-[#FAF9F6]"></span>
            </div>

            <x-brand :href="route('home')" :inverted="true" class="relative z-10 self-start" />

            <div class="relative z-10 max-w-lg">
                <p class="font-serif text-[2.5rem] font-medium leading-[1.12] tracking-[-0.02em] xl:text-[3rem]">
                    Ruang tenang untuk merawat koleksi dan gagasan.
                </p>
                <p class="mt-5 max-w-md text-[0.9375rem] leading-relaxed text-[#C9D8CE]">
                    Perbarui data buku, atur ketersediaan, dan biarkan indeks makna koleksi tetap selaras dengan judul serta abstraknya.
                </p>
            </div>

            <p class="relative z-10 font-mono text-[11px] leading-none text-[#A9C4B0]">
                Ruang Baca &middot; Ruang Pustakawan
            </p>
        </aside>

        <main class="flex min-h-screen flex-col bg-canvas">
            <div class="flex items-center justify-between border-b border-line px-5 py-4 lg:hidden">
                <x-brand :href="route('home')" :compact="true" />
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-stone transition-colors hover:text-forest">
                    <x-icon name="arrow-left" class="size-3.5" />
                    Katalog
                </a>
            </div>

            <div class="flex flex-1 items-center justify-center px-5 py-12 sm:px-8">
                <div class="w-full max-w-[400px]">
                    {{ $slot }}
                </div>
            </div>

            <footer class="px-5 pb-6 text-center text-xs leading-relaxed text-stone">
                <a href="{{ route('home') }}" class="text-forest underline decoration-forest/35 underline-offset-4 transition-colors hover:text-forest-dark hover:decoration-current">Kembali ke katalog publik</a>
            </footer>
        </main>
    </div>
</body>
</html>
