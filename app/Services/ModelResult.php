<?php

namespace App\Services;

/**
 * Hasil pemanggilan layanan model yang selalu aman dikonsumsi controller.
 * Tidak pernah melempar exception ke lapisan tampilan.
 */
final readonly class ModelResult
{
    /**
     * @param  array<int, array{id_buku: int, score: float}>  $results
     */
    public function __construct(
        public bool $ok,
        public array $results = [],
        public bool $hasMore = false,
        public ?string $error = null,
    ) {}

    /**
     * @param  array<int, array{id_buku: int, score: float}>  $results
     */
    public static function success(array $results = [], bool $hasMore = false): self
    {
        return new self(ok: true, results: $results, hasMore: $hasMore);
    }

    public static function failure(string $error): self
    {
        return new self(ok: false, error: $error);
    }
}
