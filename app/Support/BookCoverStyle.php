<?php

namespace App\Support;

use App\Models\Buku;

/**
 * Palet sampul tipografis yang deterministik: kategori dan id_buku selalu
 * menghasilkan warna serta varian tata letak yang sama.
 */
class BookCoverStyle
{
    /**
     * @var array<string, array{bg: string, ink: string, accent: string, muted: string, line: string}>
     */
    private const PALETTES = [
        'forest' => ['bg' => '#1B4332', 'ink' => '#FAF9F6', 'accent' => '#A9C4B0', 'muted' => 'rgba(250, 249, 246, 0.72)', 'line' => 'rgba(250, 249, 246, 0.24)'],
        'slate' => ['bg' => '#3D5868', 'ink' => '#FAF9F6', 'accent' => '#B9D2DE', 'muted' => 'rgba(250, 249, 246, 0.74)', 'line' => 'rgba(250, 249, 246, 0.24)'],
        'ochre' => ['bg' => '#C9A45C', 'ink' => '#1C1917', 'accent' => '#5C4418', 'muted' => 'rgba(28, 25, 23, 0.76)', 'line' => 'rgba(28, 25, 23, 0.24)'],
        'brick' => ['bg' => '#9A3F2B', 'ink' => '#FAF9F6', 'accent' => '#F0C4B4', 'muted' => 'rgba(250, 249, 246, 0.76)', 'line' => 'rgba(250, 249, 246, 0.24)'],
        'olive' => ['bg' => '#5F6338', 'ink' => '#FAF9F6', 'accent' => '#D6D3A8', 'muted' => 'rgba(250, 249, 246, 0.74)', 'line' => 'rgba(250, 249, 246, 0.24)'],
        'plum' => ['bg' => '#5D3B4B', 'ink' => '#FAF9F6', 'accent' => '#E2C4D0', 'muted' => 'rgba(250, 249, 246, 0.74)', 'line' => 'rgba(250, 249, 246, 0.24)'],
        'sand' => ['bg' => '#DDCBA8', 'ink' => '#1C1917', 'accent' => '#6B5327', 'muted' => 'rgba(28, 25, 23, 0.76)', 'line' => 'rgba(28, 25, 23, 0.24)'],
    ];

    /**
     * @var array<string, array<int, string>>
     */
    private const CATEGORY_PALETTES = [
        'pemrograman' => ['slate', 'forest', 'plum'],
        'ekonomi' => ['ochre', 'brick', 'sand'],
        'psikologi' => ['plum', 'slate', 'sand'],
        'fiksi sejarah' => ['brick', 'olive', 'forest', 'ochre'],
    ];

    /**
     * @return array{palette: string, bg: string, ink: string, accent: string, muted: string, line: string, variant: string, number: string}
     */
    public static function for(Buku $book): array
    {
        $categoryKey = mb_strtolower(trim((string) $book->kategori));
        $hash = (int) sprintf('%u', crc32($categoryKey));
        $id = max(0, (int) $book->id_buku);

        $paletteKeys = self::CATEGORY_PALETTES[$categoryKey]
            ?? array_keys(self::PALETTES);

        $paletteKey = $paletteKeys[($id + $hash) % count($paletteKeys)];
        $palette = self::PALETTES[$paletteKey];

        $variant = ($id + $hash) % 3;

        return [
            'palette' => $paletteKey,
            ...$palette,
            'variant' => 'v'.$variant,
            'number' => 'RB·'.str_pad((string) $book->id_buku, 3, '0', STR_PAD_LEFT),
        ];
    }
}
