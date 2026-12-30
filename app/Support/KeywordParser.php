<?php

namespace App\Support;

/**
 * Mengubah masukan pencarian menjadi array kata kunci untuk POST /search.
 *
 * - Tanpa tanda kutip: seluruh masukan menjadi satu frasa, mis. "komputer python" -> ["komputer python"].
 * - Dengan tanda kutip: setiap topik di dalam kutip menjadi elemen terpisah (logika AND),
 *   mis. '"komputer" "python"' -> ["komputer", "python"].
 */
class KeywordParser
{
    /**
     * @return array<int, string>
     */
    public function parse(string $input): array
    {
        $normalized = str_replace(['“', '”', '„', '‟', '″'], '"', $input);
        $normalized = trim(preg_replace('/\s+/u', ' ', $normalized) ?? '');

        if ($normalized === '') {
            return [];
        }

        if (! str_contains($normalized, '"')) {
            return [$normalized];
        }

        preg_match_all('/"([^"]*)"|([^"]+)/u', $normalized, $matches, PREG_SET_ORDER);

        $keywords = [];

        foreach ($matches as $match) {
            $quoted = $match[1] ?? '';
            $unquoted = $match[2] ?? '';

            $token = trim($quoted !== '' ? $quoted : str_replace('"', ' ', $unquoted));
            $token = trim(preg_replace('/\s+/u', ' ', $token) ?? '');

            if ($token === '') {
                continue;
            }

            $keywords[mb_strtolower($token)] ??= $token;
        }

        return array_values($keywords);
    }
}
