<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Buku;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;

class EmbeddingSyncTest extends LibraryTestCase
{
    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->createAdmin();
    }

    private function actingAsAdmin(): static
    {
        return $this->actingAs($this->admin, 'admin');
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'judul' => 'Buku Baru untuk Embedding',
            'pengarang' => 'Penulis Baru',
            'kategori' => 'Pemrograman',
            'status_ketersediaan' => Buku::STATUS_TERSEDIA,
            'abstrak' => 'Abstrak buku baru yang menjelaskan isi bacaan untuk pengujian penyimpanan embedding.',
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function embedReturns(array $payload, int $status = 200): void
    {
        Http::fake([
            '*/embed' => Http::response($payload, $status),
            '*/cache/*/status' => Http::response(['status' => 'ok'], 200),
            '*/cache/*' => Http::response(['status' => 'ok'], 200),
        ]);
    }

    public function test_tambah_buku_menyimpan_vektor_embedding_dari_layanan_ke_database(): void
    {
        $this->fakeMlOnline();

        $response = $this->actingAsAdmin()->post('/admin/buku', $this->validPayload());

        $response->assertRedirect(route('admin.books.index'));
        $response->assertSessionMissing('warning');

        $book = Buku::query()->firstOrFail();
        $stored = $book->fresh();

        $this->assertSame(self::FAKE_EMBEDDING, $stored->embedding);
        $this->assertNotNull($stored->getRawOriginal('embedding'));

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->method() === 'POST'
            && str_ends_with($request->url(), '/embed')
            && $request->data() === [
                'id_buku' => $book->id_buku,
                'judul' => $book->judul,
                'abstrak' => $book->abstrak,
            ]);
    }

    public function test_vektor_berupa_string_numerik_disimpan_sebagai_float(): void
    {
        $this->embedReturns(['status' => 'ok', 'embedding' => ['0.5', '-1.25', '2']]);

        $this->actingAsAdmin()->post('/admin/buku', $this->validPayload())->assertSessionMissing('warning');

        $this->assertSame([0.5, -1.25, 2], Buku::query()->firstOrFail()->embedding);
    }

    /**
     * @return array<string, array{0: array<string, mixed>, 1: int}>
     */
    public static function invalidEmbedResponses(): array
    {
        return [
            'tanpa field embedding' => [['status' => 'ok'], 200],
            'embedding kosong' => [['status' => 'ok', 'embedding' => []], 200],
            'embedding bukan array' => [['status' => 'ok', 'embedding' => '0.1,0.2'], 200],
            'embedding berisi teks' => [['status' => 'ok', 'embedding' => [0.1, 'bukan angka']], 200],
            'embedding berisi null' => [['status' => 'ok', 'embedding' => [0.1, null]], 200],
            'status bukan ok' => [['status' => 'error', 'embedding' => [0.1, 0.2]], 200],
            'respons 500' => [['detail' => 'Internal Server Error'], 500],
        ];
    }

    /**
     * @param  array<string, mixed>  $embedResponse
     */
    #[DataProvider('invalidEmbedResponses')]
    public function test_respons_embed_tidak_valid_dianggap_tertunda(array $embedResponse, int $status): void
    {
        $this->embedReturns($embedResponse, $status);

        $response = $this->actingAsAdmin()->post('/admin/buku', $this->validPayload());

        $response->assertRedirect(route('admin.books.index'));
        $response->assertSessionHas('warning');
        $this->assertStringContainsString('Embedding buku tertunda', session('warning'));
        $this->assertStringContainsString('Sinkronkan', session('warning'));

        $book = Buku::query()->firstOrFail();
        $this->assertSame('Buku Baru untuk Embedding', $book->judul);
        $this->assertNull($book->embedding);
    }

    public function test_ubah_judul_menyimpan_vektor_baru_menggantikan_embedding_lama(): void
    {
        $book = $this->createBook(['judul' => 'Judul Lama', 'embedding' => [9.0, 9.0]]);
        $this->embedReturns(['status' => 'ok', 'embedding' => [0.2, 0.4, 0.6]]);

        $response = $this->actingAsAdmin()->put("/admin/buku/{$book->id_buku}", [
            'judul' => 'Judul Baru',
            'pengarang' => $book->pengarang,
            'kategori' => $book->kategori,
            'status_ketersediaan' => Buku::STATUS_TERSEDIA,
            'abstrak' => $book->abstrak,
        ]);

        $response->assertRedirect(route('admin.books.edit', $book->id_buku));
        $response->assertSessionMissing('warning');
        $this->assertSame('Judul Baru', $book->fresh()->judul);
        $this->assertSame([0.2, 0.4, 0.6], $book->fresh()->embedding);
        Http::assertSentCount(1);
    }

    public function test_ubah_konten_dengan_respons_tanpa_vektor_mengosongkan_embedding_lama(): void
    {
        $book = $this->createBook(['judul' => 'Judul Lama', 'embedding' => [9.0, 9.0]]);
        $this->embedReturns(['status' => 'ok']);

        $response = $this->actingAsAdmin()->put("/admin/buku/{$book->id_buku}", [
            'judul' => 'Judul Baru',
            'pengarang' => $book->pengarang,
            'kategori' => $book->kategori,
            'status_ketersediaan' => Buku::STATUS_TERSEDIA,
            'abstrak' => $book->abstrak,
        ]);

        $response->assertRedirect(route('admin.books.edit', $book->id_buku));
        $response->assertSessionHas('warning');
        $this->assertStringContainsString('embedding', session('warning'));

        $book->refresh();
        $this->assertSame('Judul Baru', $book->judul);
        $this->assertNull($book->embedding);
    }

    public function test_ubah_pengarang_saja_mempertahankan_embedding_tanpa_memanggil_layanan(): void
    {
        $book = $this->createBook(['judul' => 'Judul Tetap', 'pengarang' => 'Lama', 'embedding' => [0.3, 0.7]]);
        $this->fakeMlOnline();

        $response = $this->actingAsAdmin()->put("/admin/buku/{$book->id_buku}", [
            'judul' => 'Judul Tetap',
            'pengarang' => 'Baru',
            'kategori' => $book->kategori,
            'status_ketersediaan' => Buku::STATUS_TERSEDIA,
            'abstrak' => $book->abstrak,
        ]);

        $response->assertSessionMissing('warning');
        $this->assertSame('Baru', $book->fresh()->pengarang);
        $this->assertSame([0.3, 0.7], $book->fresh()->embedding);
        Http::assertNothingSent();
    }

    public function test_sinkronkan_satu_buku_mengirim_data_ke_layanan_dan_menyimpan_vektornya(): void
    {
        $book = $this->createBook(['judul' => 'Buku Tertunda', 'abstrak' => 'Abstrak buku tertunda.']);
        $this->fakeMlOnline();

        $response = $this->actingAsAdmin()
            ->from('/admin/buku')
            ->post("/admin/buku/{$book->id_buku}/embed");

        $response->assertRedirect('/admin/buku');
        $response->assertSessionHas('success');
        $this->assertStringContainsString('berhasil dibuat dan disimpan', session('success'));
        $response->assertSessionMissing('warning');

        $this->assertSame(self::FAKE_EMBEDDING, $book->fresh()->embedding);

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->method() === 'POST'
            && str_ends_with($request->url(), '/embed')
            && $request->data() === [
                'id_buku' => $book->id_buku,
                'judul' => 'Buku Tertunda',
                'abstrak' => 'Abstrak buku tertunda.',
            ]);
    }

    public function test_sinkronkan_satu_buku_dapat_membuat_ulang_embedding_yang_sudah_ada(): void
    {
        $book = $this->createBook(['embedding' => [9.0, 9.0]]);
        $this->fakeMlOnline();

        $this->actingAsAdmin()
            ->from('/admin/buku')
            ->post("/admin/buku/{$book->id_buku}/embed")
            ->assertRedirect('/admin/buku')
            ->assertSessionHas('success');

        $this->assertSame(self::FAKE_EMBEDDING, $book->fresh()->embedding);
    }

    public function test_sinkronkan_satu_buku_saat_respons_tidak_valid_atau_layanan_mati_tetap_tertunda(): void
    {
        $book = $this->createBook(['judul' => 'Buku Tertunda']);
        $this->embedReturns(['status' => 'ok']);

        $response = $this->actingAsAdmin()->from('/admin/buku')->post("/admin/buku/{$book->id_buku}/embed");

        $response->assertRedirect('/admin/buku');
        $response->assertSessionHas('warning');
        $this->assertStringContainsString('tetap tertunda', session('warning'));
        $this->assertNull($book->fresh()->embedding);

        $this->fakeMlOffline();

        $offline = $this->actingAsAdmin()->from('/admin/buku')->post("/admin/buku/{$book->id_buku}/embed");

        $offline->assertRedirect('/admin/buku');
        $offline->assertSessionHas('warning');
        $this->assertNull($book->fresh()->embedding);
    }

    public function test_sinkronkan_buku_yang_tidak_ada_menampilkan_404_ramah(): void
    {
        Http::fake();

        $this->actingAsAdmin()->post('/admin/buku/99999/embed')
            ->assertNotFound()
            ->assertSee('Buku tidak ditemukan');

        Http::assertNothingSent();
    }

    public function test_sinkronkan_semua_embedding_tertunda_hanya_memproses_buku_tanpa_embedding(): void
    {
        $first = $this->createBook(['judul' => 'Tertunda Satu']);
        $second = $this->createBook(['judul' => 'Tertunda Dua']);
        $ready = $this->createBook(['judul' => 'Sudah Siap', 'embedding' => [7.5, 8.5]]);
        $this->fakeMlOnline();

        $response = $this->actingAsAdmin()
            ->from('/admin/buku')
            ->post('/admin/buku/sinkronkan-embedding');

        $response->assertRedirect(route('admin.books.index'));
        $response->assertSessionHas('success');
        $this->assertStringContainsString('2 embedding berhasil dibuat dan disimpan', session('success'));
        $response->assertSessionMissing('warning');

        $this->assertSame(self::FAKE_EMBEDDING, $first->fresh()->embedding);
        $this->assertSame(self::FAKE_EMBEDDING, $second->fresh()->embedding);
        $this->assertSame([7.5, 8.5], $ready->fresh()->embedding);

        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request) => $request->method() === 'POST'
            && str_ends_with($request->url(), '/embed')
            && $request->data()['id_buku'] === $first->id_buku);
        Http::assertSent(fn (Request $request) => $request->method() === 'POST'
            && str_ends_with($request->url(), '/embed')
            && $request->data()['id_buku'] === $second->id_buku);
    }

    public function test_sinkronkan_semua_tanpa_buku_tertunda_tidak_memanggil_layanan(): void
    {
        $this->createBook(['embedding' => [0.1, 0.2]]);
        $this->fakeMlOnline();

        $response = $this->actingAsAdmin()
            ->from('/admin/buku')
            ->post('/admin/buku/sinkronkan-embedding');

        $response->assertRedirect(route('admin.books.index'));
        $response->assertSessionHas('info', 'Semua buku sudah memiliki embedding; tidak ada yang perlu disinkronkan.');
        $response->assertSessionMissing('warning');
        Http::assertNothingSent();
    }

    public function test_sinkronkan_semua_berhenti_pada_kegagalan_pertama_dan_melaporkan_sisanya(): void
    {
        $first = $this->createBook(['judul' => 'Pertama']);
        $second = $this->createBook(['judul' => 'Kedua']);
        $third = $this->createBook(['judul' => 'Ketiga']);

        Http::fake([
            '*/embed' => Http::sequence()
                ->push(['status' => 'ok', 'embedding' => [0.1, 0.2]], 200)
                ->push(['status' => 'ok'], 200)
                ->push(['status' => 'ok', 'embedding' => [0.3, 0.4]], 200),
        ]);

        $response = $this->actingAsAdmin()
            ->from('/admin/buku')
            ->post('/admin/buku/sinkronkan-embedding');

        $response->assertRedirect(route('admin.books.index'));
        $response->assertSessionHas('warning');
        $this->assertStringContainsString('1 embedding berhasil dibuat dan disimpan, tetapi sinkronisasi berhenti', session('warning'));
        $this->assertStringContainsString('2 buku masih menunggu sinkronisasi', session('warning'));

        $this->assertSame([0.1, 0.2], $first->fresh()->embedding);
        $this->assertNull($second->fresh()->embedding);
        $this->assertNull($third->fresh()->embedding);
        Http::assertSentCount(2);
    }

    public function test_sinkronkan_semua_saat_layanan_mati_tidak_mengubah_embedding_dan_memberi_peringatan(): void
    {
        $first = $this->createBook();
        $second = $this->createBook();
        $third = $this->createBook();
        $attempts = 0;

        Http::fake(function () use (&$attempts): never {
            $attempts++;

            throw new ConnectionException('Connection refused (simulasi layanan mati).');
        });

        $response = $this->actingAsAdmin()
            ->from('/admin/buku')
            ->post('/admin/buku/sinkronkan-embedding');

        $response->assertRedirect(route('admin.books.index'));
        $response->assertSessionHas('warning');
        $this->assertStringContainsString('Sinkronisasi embedding berhenti', session('warning'));
        $this->assertStringContainsString('3 buku masih menunggu sinkronisasi', session('warning'));

        foreach ([$first, $second, $third] as $book) {
            $this->assertNull($book->fresh()->embedding);
        }

        // Berhenti pada kegagalan pertama: buku kedua dan ketiga tidak ikut dipanggil.
        $this->assertSame(1, $attempts);
    }

    public function test_daftar_buku_menampilkan_tombol_sinkronkan_sesuai_status_embedding(): void
    {
        Http::fake();
        $pending = $this->createBook(['judul' => 'Buku Belum Terembed']);
        $ready = $this->createBook(['judul' => 'Buku Sudah Terembed', 'embedding' => [0.1, 0.2]]);

        $response = $this->actingAsAdmin()->get('/admin/buku');

        $response->assertOk();
        $response->assertSee('embedding tertunda');
        $response->assertSee('embedding siap');
        $response->assertSee('1 belum tersinkron');
        $response->assertSee('Sinkronkan 1 embedding');
        $response->assertSee('action="'.route('admin.books.embed-pending').'"', false);
        $response->assertSee('action="'.route('admin.books.embed', $pending->id_buku).'"', false);
        $response->assertDontSee('action="'.route('admin.books.embed', $ready->id_buku).'"', false);
        Http::assertNothingSent();
    }

    public function test_daftar_buku_tanpa_embedding_tertunda_tidak_menampilkan_tombol_sinkronkan(): void
    {
        Http::fake();
        $ready = $this->createBook(['embedding' => [0.1, 0.2]]);

        $response = $this->actingAsAdmin()->get('/admin/buku');

        $response->assertOk();
        $response->assertDontSee('belum tersinkron');
        $response->assertDontSee('Sinkronkan');
        $response->assertDontSee('action="'.route('admin.books.embed-pending').'"', false);
        $response->assertDontSee('action="'.route('admin.books.embed', $ready->id_buku).'"', false);
    }

    public function test_tombol_sinkronkan_wajib_login_admin(): void
    {
        Http::fake();
        $book = $this->createBook();

        $this->from('/admin/buku')
            ->post("/admin/buku/{$book->id_buku}/embed")
            ->assertRedirect(route('admin.login'));

        $this->from('/admin/buku')
            ->post('/admin/buku/sinkronkan-embedding')
            ->assertRedirect(route('admin.login'));

        $this->assertNull($book->fresh()->embedding);
        Http::assertNothingSent();
    }
}
