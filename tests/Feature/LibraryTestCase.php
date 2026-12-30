<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

abstract class LibraryTestCase extends TestCase
{
    use RefreshDatabase;

    /**
     * Vektor embedding palsu yang dikembalikan layanan model saat pengujian.
     *
     * @var array<int, float>
     */
    protected const FAKE_EMBEDDING = [0.125, -0.5, 0.75, 0.25];

    protected function createAdmin(string $username = 'admin', string $password = 'admin123'): Admin
    {
        return Admin::query()->create([
            'username' => $username,
            'password_hash' => Hash::make($password),
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function createBook(array $overrides = []): Buku
    {
        $book = new Buku;
        $book->forceFill(array_merge([
            'judul' => 'Buku Contoh',
            'pengarang' => 'Penulis Contoh',
            'kategori' => 'Psikologi',
            'abstrak' => 'Abstrak buku contoh yang menjelaskan isi buku secara ringkas dan jelas untuk pengujian.',
            'status_ketersediaan' => Buku::STATUS_TERSEDIA,
        ], $overrides));
        $book->save();

        return $book;
    }

    /**
     * @param  array<string, mixed>  $searchPayload
     * @param  array<string, mixed>  $recommendPayload
     */
    protected function fakeMlOnline(array $searchPayload = ['results' => []], array $recommendPayload = ['results' => [], 'has_more' => false]): void
    {
        Http::fake([
            '*/embed' => Http::response(['status' => 'ok', 'embedding' => self::FAKE_EMBEDDING], 200),
            '*/cache/*/status' => Http::response(['status' => 'ok'], 200),
            '*/cache/*' => Http::response(['status' => 'ok'], 200),
            '*/search' => Http::response($searchPayload, 200),
            '*/recommend/*' => Http::response($recommendPayload, 200),
        ]);
    }

    protected function fakeMlOffline(): void
    {
        Http::fake(function (): never {
            throw new ConnectionException('Connection refused (simulasi layanan mati).');
        });
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  array<string, mixed>  $expected
     */
    protected function assertRequestBody(Request $request, array $expected): void
    {
        $this->assertSame($expected, $request->data());
    }

    /**
     * @return array<string, string>
     */
    protected function queryOf(Request $request): array
    {
        $query = [];
        parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

        return $query;
    }
}
