<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Jembatan HTTP/JSON ke layanan model semantik (FastAPI) yang berjalan terpisah.
 *
 * Semua kegagalan koneksi, timeout, respons non-2xx, dan payload rusak
 * diterjemahkan menjadi nilai kegagalan yang tenang agar aplikasi tetap berjalan.
 */
class ModelService
{
    public function embed(int $idBuku, string $judul, string $abstrak): EmbeddingResult
    {
        $result = $this->send('post', '/embed', [
            'id_buku' => $idBuku,
            'judul' => $judul,
            'abstrak' => $abstrak,
        ]);

        if (! $result['ok']) {
            return EmbeddingResult::failure($result['error'] ?? 'Layanan model tidak dapat dihubungi.');
        }

        if (($result['data']['status'] ?? null) !== 'ok') {
            Log::warning('Layanan model tidak mengonfirmasi pembuatan embedding.', [
                'id_buku' => $idBuku,
                'response' => $result['data'],
            ]);

            return EmbeddingResult::failure('Layanan model tidak mengonfirmasi embedding dibuat.');
        }

        $rawEmbedding = $result['data']['embedding'] ?? null;

        if (! is_array($rawEmbedding) || $rawEmbedding === []) {
            Log::warning('Respons /embed tidak menyertakan vektor embedding.', [
                'id_buku' => $idBuku,
            ]);

            return EmbeddingResult::failure('Respons layanan model tidak menyertakan vektor embedding.');
        }

        $embedding = [];

        foreach ($rawEmbedding as $value) {
            if (! is_numeric($value) || ! is_finite((float) $value)) {
                Log::warning('Respons /embed berisi nilai vektor yang tidak valid.', [
                    'id_buku' => $idBuku,
                ]);

                return EmbeddingResult::failure('Vektor embedding dari layanan model tidak valid.');
            }

            $embedding[] = (float) $value;
        }

        return EmbeddingResult::success($embedding);
    }

    public function updateStatus(int $idBuku, string $statusKetersediaan): bool
    {
        $result = $this->send('patch', "/cache/{$idBuku}/status", [
            'status_ketersediaan' => $statusKetersediaan,
        ]);

        return $result['ok'] && ($result['data']['status'] ?? null) === 'ok';
    }

    public function deleteCache(int $idBuku): bool
    {
        $result = $this->send('delete', "/cache/{$idBuku}");

        return $result['ok'] && ($result['data']['status'] ?? null) === 'ok';
    }

    /**
     * @param  array<int, string>  $keywords
     */
    public function search(array $keywords, ?float $threshold = null): ModelResult
    {
        $threshold ??= (float) config('services.ml.threshold', 0.35);

        $result = $this->send('post', '/search', [
            'keywords' => array_values($keywords),
            'threshold' => $threshold,
        ]);

        if (! $result['ok']) {
            return ModelResult::failure($result['error'] ?? 'Layanan pencarian tidak dapat dihubungi.');
        }

        $rawResults = $result['data']['results'] ?? null;

        if (! is_array($rawResults)) {
            Log::warning('ML service mengembalikan payload /search yang tidak valid.', [
                'response' => $result['data'],
            ]);

            return ModelResult::failure('Respons layanan pencarian tidak valid.');
        }

        return ModelResult::success($this->normalizeResults($rawResults));
    }

    public function recommend(int $idBuku, bool $onlyAvailable, int $offset = 0, int $limit = 5): ModelResult
    {
        $query = http_build_query([
            'only_available' => $onlyAvailable ? 'true' : 'false',
            'offset' => max(0, $offset),
            'limit' => max(1, $limit),
        ], '', '&', PHP_QUERY_RFC3986);

        $result = $this->send('get', "/recommend/{$idBuku}?{$query}");

        if (! $result['ok']) {
            return ModelResult::failure($result['error'] ?? 'Layanan rekomendasi tidak dapat dihubungi.');
        }

        $rawResults = $result['data']['results'] ?? null;

        if (! is_array($rawResults)) {
            Log::warning('ML service mengembalikan payload /recommend yang tidak valid.', [
                'id_buku' => $idBuku,
                'response' => $result['data'],
            ]);

            return ModelResult::failure('Respons layanan rekomendasi tidak valid.');
        }

        return ModelResult::success(
            $this->normalizeResults($rawResults),
            (bool) ($result['data']['has_more'] ?? false),
        );
    }

    /**
     * @return array<int, array{id_buku: int, score: float}>
     */
    private function normalizeResults(array $rawResults): array
    {
        $normalized = [];

        foreach ($rawResults as $item) {
            if (! is_array($item) || ! isset($item['id_buku']) || ! is_numeric($item['id_buku'])) {
                continue;
            }

            $normalized[] = [
                'id_buku' => (int) $item['id_buku'],
                'score' => isset($item['score']) && is_numeric($item['score']) ? (float) $item['score'] : 0.0,
            ];
        }

        return $normalized;
    }

    /**
     * @param  array<string, mixed>|null  $payload
     * @return array{ok: bool, data: array<string, mixed>|null, error: string|null}
     */
    private function send(string $method, string $path, ?array $payload = null): array
    {
        $url = $this->baseUrl().$path;

        try {
            $request = Http::timeout($this->timeout())
                ->connectTimeout(min(2, $this->timeout()))
                ->acceptJson()
                ->asJson();

            /** @var Response $response */
            $response = match ($method) {
                'get' => $request->get($url),
                'post' => $request->post($url, $payload ?? []),
                'patch' => $request->patch($url, $payload ?? []),
                'delete' => $request->delete($url, $payload ?? []),
                default => throw new \InvalidArgumentException("Metode HTTP tidak didukung: {$method}"),
            };

            if (! $response->successful()) {
                Log::warning('Layanan model mengembalikan status non-2xx.', [
                    'method' => $method,
                    'path' => $path,
                    'status' => $response->status(),
                    'body' => mb_substr($response->body(), 0, 300),
                ]);

                return [
                    'ok' => false,
                    'data' => null,
                    'error' => "Layanan model membalas dengan status HTTP {$response->status()}.",
                ];
            }

            $data = $response->json();

            if (! is_array($data)) {
                Log::warning('Layanan model mengembalikan body yang bukan JSON object.', [
                    'method' => $method,
                    'path' => $path,
                ]);

                return [
                    'ok' => false,
                    'data' => null,
                    'error' => 'Respons layanan model tidak dapat dibaca.',
                ];
            }

            return ['ok' => true, 'data' => $data, 'error' => null];
        } catch (ConnectionException $exception) {
            Log::warning('Layanan model tidak dapat dihubungi.', [
                'method' => $method,
                'path' => $path,
                'reason' => $exception->getMessage(),
            ]);

            return [
                'ok' => false,
                'data' => null,
                'error' => 'Layanan model tidak dapat dihubungi (koneksi gagal atau waktu habis).',
            ];
        } catch (Throwable $exception) {
            Log::warning('Permintaan ke layanan model gagal tanpa terduga.', [
                'method' => $method,
                'path' => $path,
                'reason' => $exception->getMessage(),
            ]);

            return [
                'ok' => false,
                'data' => null,
                'error' => 'Terjadi kendala saat menghubungi layanan model.',
            ];
        }
    }

    private function baseUrl(): string
    {
        $url = trim((string) config('services.ml.url', 'http://127.0.0.1:8001'));

        return rtrim($url !== '' ? $url : 'http://127.0.0.1:8001', '/');
    }

    private function timeout(): int
    {
        return max(1, (int) config('services.ml.timeout', 5));
    }
}
