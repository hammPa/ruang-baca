<?php

namespace App\Services;

use App\Models\Buku;
use Illuminate\Support\Collection;

/**
 * Menghubungkan daftar {id_buku, score} dari layanan model dengan baris asli di MariaDB,
 * sambil mempertahankan urutan skor dari layanan.
 */
class CatalogService
{
    /**
     * @param  array<int, array{id_buku: int, score: float}>  $scoredResults
     * @return array<int, array{book: Buku, score: float}>
     */
    public function matchScores(
        array $scoredResults,
        ?int $excludeId = null,
        bool $onlyAvailable = false,
    ): array {
        $scores = collect($scoredResults)
            ->filter(fn ($item) => is_array($item) && isset($item['id_buku'], $item['score']))
            ->map(fn ($item) => [
                'id_buku' => (int) $item['id_buku'],
                'score' => (float) $item['score'],
            ])
            ->unique('id_buku')
            ->values();

        if ($scores->isEmpty()) {
            return [];
        }

        $query = Buku::query()->whereIn('id_buku', $scores->pluck('id_buku'));

        if ($onlyAvailable) {
            $query->available();
        }

        if ($excludeId !== null) {
            $query->where('id_buku', '!=', $excludeId);
        }

        /** @var Collection<int, Buku> $books */
        $books = $query->get()->keyBy('id_buku');

        return $scores
            ->map(function (array $item) use ($books) {
                $book = $books->get($item['id_buku']);

                if (! $book) {
                    return null;
                }

                return [
                    'book' => $book,
                    'score' => $item['score'],
                ];
            })
            ->filter()
            ->values()
            ->all();
    }
}
