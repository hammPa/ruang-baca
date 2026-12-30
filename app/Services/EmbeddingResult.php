<?php

namespace App\Services;

/**
 * Hasil permintaan embedding ke layanan model.
 *
 * Vektor hanya dianggap valid bila layanan membalas `status: "ok"` beserta
 * array angka yang tidak kosong; controller yang menyimpannya ke database.
 */
final readonly class EmbeddingResult
{
    /**
     * @param  array<int, float>|null  $embedding
     */
    public function __construct(
        public bool $ok,
        public ?array $embedding = null,
        public ?string $error = null,
    ) {}

    /**
     * @param  array<int, float>  $embedding
     */
    public static function success(array $embedding): self
    {
        return new self(ok: true, embedding: $embedding);
    }

    public static function failure(string $error): self
    {
        return new self(ok: false, error: $error);
    }
}
