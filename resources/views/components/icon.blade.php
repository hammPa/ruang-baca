@props(['name', 'class' => 'size-5 shrink-0'])

<svg {{ $attributes->merge([
    'class' => $class,
    'viewBox' => '0 0 24 24',
    'fill' => 'none',
    'stroke' => 'currentColor',
    'stroke-width' => '1.7',
    'stroke-linecap' => 'round',
    'stroke-linejoin' => 'round',
    'aria-hidden' => 'true',
    'focusable' => 'false',
]) }}>
    @switch($name)
        @case('search')
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />
            @break

        @case('arrow-right')
            <path d="M4 12h15" />
            <path d="m13 6 6 6-6 6" />
            @break

        @case('arrow-left')
            <path d="M20 12H5" />
            <path d="m11 18-6-6 6-6" />
            @break

        @case('menu')
            <path d="M4 7h16" />
            <path d="M4 12h16" />
            <path d="M4 17h16" />
            @break

        @case('close')
            <path d="m6 6 12 12" />
            <path d="M18 6 6 18" />
            @break

        @case('check')
            <path d="m5 12.5 4.5 4.5L19 7.5" />
            @break

        @case('check-circle')
            <circle cx="12" cy="12" r="9" />
            <path d="m8.2 12.2 2.6 2.6 5-5.2" />
            @break

        @case('alert-triangle')
            <path d="M10.3 4.3 2.7 17.4A1.8 1.8 0 0 0 4.3 20h15.4a1.8 1.8 0 0 0 1.6-2.6L13.7 4.3a2 2 0 0 0-3.4 0Z" />
            <path d="M12 9v4.2" />
            <path d="M12 16.6h.01" />
            @break

        @case('info')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 11v5" />
            <path d="M12 7.8h.01" />
            @break

        @case('plus')
            <path d="M12 5v14" />
            <path d="M5 12h14" />
            @break

        @case('pencil')
            <path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17v3Z" />
            <path d="m14 8 2 2" />
            @break

        @case('trash')
            <path d="M4 7h16" />
            <path d="M9 7V4.8h6V7" />
            <path d="m6.5 7 .8 12.2h9.4L17.5 7" />
            <path d="M10 11v4.5" />
            <path d="M14 11v4.5" />
            @break

        @case('refresh')
            <path d="M20 7v5h-5" />
            <path d="M4 17v-5h5" />
            <path d="M6.1 8.3A7 7 0 0 1 18.8 10" />
            <path d="M17.9 15.7A7 7 0 0 1 5.2 14" />
            @break

        @case('log-out')
            <path d="M10 4H5.5A1.5 1.5 0 0 0 4 5.5v13A1.5 1.5 0 0 0 5.5 20H10" />
            <path d="M14 8l4 4-4 4" />
            <path d="M18 12H9" />
            @break

        @case('eye')
            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z" />
            <circle cx="12" cy="12" r="3" />
            @break

        @case('eye-off')
            <path d="M4 4l16 16" />
            <path d="M9.9 5.8A9.6 9.6 0 0 1 12 5.5C18 5.5 21.5 12 21.5 12a17 17 0 0 1-3.2 4.1" />
            <path d="M6.6 7.2A17 17 0 0 0 2.5 12S6 18.5 12 18.5c1.2 0 2.4-.2 3.4-.6" />
            <path d="M10.2 10.2a3 3 0 0 0 3.6 3.6" />
            @break

        @case('chevron-left')
            <path d="m14.5 5-7 7 7 7" />
            @break

        @case('chevron-right')
            <path d="m9.5 5 7 7-7 7" />
            @break

        @case('chevron-down')
            <path d="m6 9 6 6 6-6" />
            @break

        @case('library')
            <path d="M4 19.5V5.5A1.5 1.5 0 0 1 5.5 4H8" />
            <path d="M8 4v15.5H4" />
            <path d="M8 4h5v15.5H8" />
            <path d="m13 5 4-1 4 14.5-4 1L13 5Z" />
            <path d="M4 19.5h17" />
            @break

        @case('clock')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7.5V12l3 2" />
            @break

        @case('loader')
            <path d="M12 3v4" />
            <path d="M12 17v4" />
            <path d="m5.6 5.6 2.8 2.8" />
            <path d="m15.6 15.6 2.8 2.8" />
            <path d="M3 12h4" />
            <path d="M17 12h4" />
            <path d="m5.6 18.4 2.8-2.8" />
            <path d="m15.6 8.4 2.8-2.8" />
            @break

        @case('book-open')
            <path d="M12 6.5C10.3 5.2 8.1 4.7 4 5v13c4.1-.3 6.3.2 8 1.5 1.7-1.3 3.9-1.8 8-1.5V5c-4.1-.3-6.3.2-8 1.5Z" />
            <path d="M12 6.5v13" />
            @break
    @endswitch
</svg>
