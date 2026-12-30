<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use App\Services\ModelService;
use App\Support\KeywordParser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class SearchController extends Controller
{
    private const PER_PAGE = 8;

    private const MAX_QUERY_LENGTH = 500;

    public function __invoke(
        Request $request,
        ModelService $modelService,
        CatalogService $catalogService,
        KeywordParser $keywordParser,
    ): View {
        $hasQueryParam = $request->query->has('q');
        $rawQuery = $request->query('q');
        $query = is_string($rawQuery) ? trim($rawQuery) : '';

        $errorMessage = null;
        $keywords = [];
        $result = null;
        $paginator = null;
        $totalResults = 0;
        $serviceOffline = false;
        $hasSearched = false;

        if ($hasQueryParam && $query === '') {
            $errorMessage = 'Kata kunci belum diisi. Tuliskan topik, judul, atau gagasan yang ingin Anda cari.';
        } elseif ($hasQueryParam && mb_strlen($query) > self::MAX_QUERY_LENGTH) {
            $errorMessage = 'Kata kunci terlalu panjang. Gunakan maksimal '.self::MAX_QUERY_LENGTH.' karakter.';
        } elseif ($hasQueryParam) {
            $keywords = $keywordParser->parse($query);

            if ($keywords === []) {
                $errorMessage = 'Kata kunci belum berisi topik yang dapat dicari. Tuliskan kata atau frasa di antara tanda kutip.';
            } else {
                $hasSearched = true;
                $result = $modelService->search($keywords);

                if (! $result->ok) {
                    $serviceOffline = true;
                } else {
                    $matches = $catalogService->matchScores($result->results);
                    $totalResults = count($matches);
                    $page = max(1, (int) $request->query('page', 1));

                    $queryParams = $request->query();
                    unset($queryParams['page']);

                    $paginator = new LengthAwarePaginator(
                        array_slice($matches, ($page - 1) * self::PER_PAGE, self::PER_PAGE),
                        $totalResults,
                        self::PER_PAGE,
                        $page,
                        [
                            'path' => route('search'),
                            'query' => $queryParams,
                        ],
                    );
                }
            }
        }

        return view('search', [
            'query' => $query,
            'keywords' => $keywords,
            'errorMessage' => $errorMessage,
            'hasSearched' => $hasSearched,
            'serviceOffline' => $serviceOffline,
            'results' => $paginator,
            'totalResults' => $totalResults,
            'threshold' => (float) config('services.ml.threshold', 0.35),
        ]);
    }
}
