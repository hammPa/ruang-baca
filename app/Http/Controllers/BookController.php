<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Services\CatalogService;
use App\Services\ModelService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BookController extends Controller
{
    private const INITIAL_RECOMMENDATIONS = 5;

    public function show(
        string $idBuku,
        ModelService $modelService,
        CatalogService $catalogService,
    ): View|Response {
        $buku = ctype_digit($idBuku) ? Buku::query()->find((int) $idBuku) : null;

        if (! $buku) {
            return response()->view('errors.404', [
                'title' => 'Buku tidak ditemukan',
                'message' => 'Buku yang Anda cari tidak ada dalam koleksi. Mungkin tautannya sudah berubah atau judul tersebut belum tercatat di katalog.',
            ], 404);
        }

        $onlyAvailable = ! $buku->isAvailable();
        $recommendation = $modelService->recommend(
            $buku->id_buku,
            $onlyAvailable,
            offset: 0,
            limit: self::INITIAL_RECOMMENDATIONS,
        );

        $serviceOffline = ! $recommendation->ok;
        $items = [];
        $hasMore = false;
        $nextOffset = self::INITIAL_RECOMMENDATIONS;

        if ($recommendation->ok) {
            $items = $catalogService->matchScores(
                $recommendation->results,
                excludeId: $buku->id_buku,
                onlyAvailable: $onlyAvailable,
            );

            $rawCount = count($recommendation->results);
            $hasMore = $recommendation->hasMore && $rawCount > 0;
            $nextOffset = $rawCount;
        }

        return view('books.show', [
            'book' => $buku,
            'onlyAvailable' => $onlyAvailable,
            'items' => $items,
            'serviceOffline' => $serviceOffline,
            'hasMore' => $hasMore,
            'nextOffset' => $nextOffset,
            'initialLimit' => self::INITIAL_RECOMMENDATIONS,
        ]);
    }

    public function recommendations(
        Request $request,
        string $idBuku,
        ModelService $modelService,
        CatalogService $catalogService,
    ): JsonResponse {
        $buku = ctype_digit($idBuku) ? Buku::query()->find((int) $idBuku) : null;

        if (! $buku) {
            return response()->json([
                'ok' => false,
                'service_available' => true,
                'message' => 'Buku tidak ditemukan.',
                'html' => '',
                'results' => [],
                'has_more' => false,
                'next_offset' => 0,
            ], 404);
        }

        $validated = $request->validate([
            'offset' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $offset = (int) ($validated['offset'] ?? 0);
        $limit = (int) ($validated['limit'] ?? self::INITIAL_RECOMMENDATIONS);
        $onlyAvailable = ! $buku->isAvailable();

        $recommendation = $modelService->recommend($buku->id_buku, $onlyAvailable, $offset, $limit);

        if (! $recommendation->ok) {
            return response()->json([
                'ok' => false,
                'service_available' => false,
                'message' => 'Layanan rekomendasi sedang tidak tersedia saat ini.',
                'html' => '',
                'results' => [],
                'has_more' => false,
                'next_offset' => $offset,
            ]);
        }

        $items = $catalogService->matchScores(
            $recommendation->results,
            excludeId: $buku->id_buku,
            onlyAvailable: $onlyAvailable,
        );

        $rawCount = count($recommendation->results);
        $hasMore = $recommendation->hasMore && $rawCount > 0;
        $nextOffset = $offset + $rawCount;

        $results = array_map(fn (array $item) => [
            'id_buku' => $item['book']->id_buku,
            'judul' => $item['book']->judul,
            'pengarang' => $item['book']->pengarang,
            'kategori' => $item['book']->kategori,
            'status_ketersediaan' => $item['book']->status_ketersediaan,
            'score' => (float) $item['score'],
            'url' => route('buku.show', $item['book']->id_buku),
        ], $items);

        $html = view('partials.recommendation-items', ['items' => $items])->render();

        return response()->json([
            'ok' => true,
            'service_available' => true,
            'message' => null,
            'html' => $html,
            'results' => $results,
            'has_more' => $hasMore,
            'next_offset' => $nextOffset,
        ]);
    }
}
