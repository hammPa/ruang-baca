<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

class BookDetailTest extends LibraryTestCase
{
    public function test_detail_buku_tersedia_menampilkan_abstrak_dan_rekomendasi_tanpa_filter_ketersediaan(): void
    {
        $buku = $this->createBook([
            'judul' => 'Cara Kerja Memori Manusia',
            'pengarang' => 'Laras Ayuningtyas',
            'abstrak' => 'Buku ini menjelaskan cara manusia menyimpan dan memanggil kembali ingatan sehari-hari.',
        ]);
        $mirip = $this->createBook(['judul' => 'Psikologi Belajar dan Motivasi', 'status_ketersediaan' => Buku::STATUS_TIDAK_TERSEDIA]);

        $this->fakeMlOnline(recommendPayload: [
            'results' => [['id_buku' => $mirip->id_buku, 'score' => 0.82]],
            'has_more' => false,
        ]);

        $response = $this->get("/buku/{$buku->id_buku}");

        $response->assertOk();
        $response->assertSee('Cara Kerja Memori Manusia');
        $response->assertSee('Laras Ayuningtyas');
        $response->assertSee('Buku ini menjelaskan cara manusia menyimpan dan memanggil kembali ingatan sehari-hari.');
        $response->assertSee('Buku lain yang mirip');
        $response->assertDontSee('Rekomendasi buku pengganti yang tersedia');
        $response->assertDontSee('Buku ini sedang tidak tersedia');
        $response->assertSee($mirip->judul);
        $response->assertSee('0.82');

        $response->assertViewHas('onlyAvailable', false);
        $response->assertViewHas('serviceOffline', false);
        $response->assertViewHas('hasMore', false);

        Http::assertSent(function (Request $request) use ($buku) {
            if ($request->method() !== 'GET' || ! str_contains($request->url(), "/recommend/{$buku->id_buku}")) {
                return false;
            }

            return $this->queryOf($request) === [
                'only_available' => 'false',
                'offset' => '0',
                'limit' => '5',
            ];
        });
    }

    public function test_detail_buku_tidak_tersedia_menampilkan_banner_pengganti_dan_hanya_buku_tersedia(): void
    {
        $buku = $this->createBook([
            'judul' => 'Pengantar Kecerdasan Buatan Terapan',
            'status_ketersediaan' => Buku::STATUS_TIDAK_TERSEDIA,
        ]);
        $tersedia = $this->createBook(['judul' => 'Logika dan Algoritma', 'status_ketersediaan' => Buku::STATUS_TERSEDIA]);
        $tidakTersedia = $this->createBook(['judul' => 'Etika Teknologi', 'status_ketersediaan' => Buku::STATUS_TIDAK_TERSEDIA]);

        $this->fakeMlOnline(recommendPayload: [
            'results' => [
                ['id_buku' => $buku->id_buku, 'score' => 1.0],
                ['id_buku' => $tidakTersedia->id_buku, 'score' => 0.90],
                ['id_buku' => $tersedia->id_buku, 'score' => 0.77],
            ],
            'has_more' => true,
        ]);

        $response = $this->get("/buku/{$buku->id_buku}");

        $response->assertOk();
        $response->assertSee('Buku ini sedang tidak tersedia');
        $response->assertSee('Rekomendasi buku pengganti yang tersedia');
        $response->assertSee('Logika dan Algoritma');
        $response->assertDontSee('Etika Teknologi');
        $response->assertSee('Muat rekomendasi lainnya');
        $response->assertSee('0.77');

        $response->assertViewHas('onlyAvailable', true);
        $items = $response->viewData('items');
        $this->assertCount(1, $items);
        $this->assertSame($tersedia->id_buku, $items[0]['book']->id_buku);

        Http::assertSent(function (Request $request) use ($buku) {
            if (! str_contains($request->url(), "/recommend/{$buku->id_buku}")) {
                return false;
            }

            return $this->queryOf($request)['only_available'] === 'true';
        });
    }

    public function test_detail_buku_tetap_tampil_saat_layanan_rekomendasi_mati(): void
    {
        $buku = $this->createBook(['judul' => 'Basis Data Relasional', 'abstrak' => 'Abstrak tetap terbaca saat layanan mati.']);
        $this->fakeMlOffline();

        $response = $this->get("/buku/{$buku->id_buku}");

        $response->assertOk();
        $response->assertSee('Basis Data Relasional');
        $response->assertSee('Abstrak tetap terbaca saat layanan mati.');
        $response->assertSee('Layanan rekomendasi sedang tidak tersedia saat ini.');
        $response->assertDontSee('Muat rekomendasi lainnya');

        $response->assertViewHas('serviceOffline', true);
        $response->assertViewHas('items', []);
        $response->assertViewHas('hasMore', false);
    }

    public function test_ajax_rekomendasi_mengembalikan_json_dan_html_untuk_halaman_berikutnya(): void
    {
        $buku = $this->createBook(['judul' => 'Buku Utama']);
        $mirip = [];
        for ($i = 1; $i <= 3; $i++) {
            $mirip[] = $this->createBook(['judul' => "Rekomendasi Tambahan {$i}"]);
        }

        $this->fakeMlOnline(recommendPayload: [
            'results' => [
                ['id_buku' => $mirip[0]->id_buku, 'score' => 0.80],
                ['id_buku' => $mirip[1]->id_buku, 'score' => 0.70],
                ['id_buku' => $mirip[2]->id_buku, 'score' => 0.60],
            ],
            'has_more' => true,
        ]);

        $response = $this->getJson("/buku/{$buku->id_buku}/rekomendasi?offset=5&limit=2");

        $response->assertOk();
        $response->assertJson([
            'ok' => true,
            'service_available' => true,
            'message' => null,
            'has_more' => true,
            'next_offset' => 8,
        ]);
        $this->assertCount(3, $response->json('results'));
        $this->assertSame([
            'id_buku', 'judul', 'pengarang', 'kategori', 'status_ketersediaan', 'score', 'url',
        ], array_keys($response->json('results.0')));
        $this->assertSame($mirip[0]->judul, $response->json('results.0.judul'));
        $this->assertSame(0.8, $response->json('results.0.score'));
        $response->assertJsonPath('results.0.url', route('buku.show', $mirip[0]->id_buku));

        $html = $response->json('html');
        $this->assertStringContainsString($mirip[0]->judul, $html);
        $this->assertStringContainsString($mirip[1]->judul, $html);
        $this->assertStringContainsString('0.80', $html);
        $this->assertStringNotContainsString($buku->judul.'</a>', $html);

        Http::assertSent(function (Request $request) use ($buku) {
            if ($request->method() !== 'GET' || ! str_contains($request->url(), "/recommend/{$buku->id_buku}")) {
                return false;
            }

            return $this->queryOf($request) === [
                'only_available' => 'false',
                'offset' => '5',
                'limit' => '2',
            ];
        });
    }

    public function test_ajax_rekomendasi_buku_tidak_tersedia_meminta_dan_menyaring_hanya_yang_tersedia(): void
    {
        $buku = $this->createBook([
            'judul' => 'Buku Tidak Tersedia',
            'status_ketersediaan' => Buku::STATUS_TIDAK_TERSEDIA,
        ]);
        $tersedia = $this->createBook(['judul' => 'Pengganti Tersedia']);
        $tidakTersedia = $this->createBook(['judul' => 'Pengganti Tidak Tersedia', 'status_ketersediaan' => Buku::STATUS_TIDAK_TERSEDIA]);

        $this->fakeMlOnline(recommendPayload: [
            'results' => [
                ['id_buku' => $tidakTersedia->id_buku, 'score' => 0.9],
                ['id_buku' => $tersedia->id_buku, 'score' => 0.75],
            ],
            'has_more' => false,
        ]);

        $response = $this->getJson("/buku/{$buku->id_buku}/rekomendasi?offset=5&limit=2");

        $response->assertOk();
        $response->assertJson(['ok' => true, 'has_more' => false, 'next_offset' => 7]);
        $this->assertCount(1, $response->json('results'));
        $response->assertJsonPath('results.0.id_buku', $tersedia->id_buku);
        $this->assertStringNotContainsString('Pengganti Tidak Tersedia', $response->json('html'));

        Http::assertSent(fn (Request $request) => ($this->queryOf($request)['only_available'] ?? null) === 'true');
    }

    public function test_ajax_rekomendasi_has_more_false_bila_layanan_tidak_mengembalikan_hasil(): void
    {
        $buku = $this->createBook();
        $this->createBook();

        $this->fakeMlOnline(recommendPayload: ['results' => [], 'has_more' => true]);

        $response = $this->getJson("/buku/{$buku->id_buku}/rekomendasi?offset=0&limit=5");

        $response->assertOk();
        $response->assertJson([
            'ok' => true,
            'has_more' => false,
            'next_offset' => 0,
            'results' => [],
            'html' => '',
        ]);
    }

    public function test_ajax_rekomendasi_saat_layanan_mati_membalas_200_dengan_pesan_offline(): void
    {
        $buku = $this->createBook();
        $this->fakeMlOffline();

        $response = $this->getJson("/buku/{$buku->id_buku}/rekomendasi?offset=5&limit=5");

        $response->assertOk();
        $response->assertExactJson([
            'ok' => false,
            'service_available' => false,
            'message' => 'Layanan rekomendasi sedang tidak tersedia saat ini.',
            'html' => '',
            'results' => [],
            'has_more' => false,
            'next_offset' => 5,
        ]);
    }

    public function test_ajax_rekomendasi_buku_tidak_ada_membalas_404_json(): void
    {
        Http::fake();

        $response = $this->getJson('/buku/99999/rekomendasi?offset=0&limit=5');

        $response->assertNotFound();
        $response->assertJson([
            'ok' => false,
            'service_available' => true,
            'message' => 'Buku tidak ditemukan.',
            'has_more' => false,
            'next_offset' => 0,
        ]);
        Http::assertNothingSent();
    }

    public function test_ajax_rekomendasi_memvalidasi_offset_dan_limit(): void
    {
        $buku = $this->createBook();
        Http::fake();

        $this->getJson("/buku/{$buku->id_buku}/rekomendasi?offset=-1&limit=0")
            ->assertStatus(422)
            ->assertJsonValidationErrors(['offset', 'limit']);

        $this->getJson("/buku/{$buku->id_buku}/rekomendasi?offset=abc&limit=21")
            ->assertStatus(422)
            ->assertJsonValidationErrors(['offset', 'limit']);

        Http::assertNothingSent();
    }

    public function test_ajax_rekomendasi_limit_default_lima_dan_offset_default_nol(): void
    {
        $buku = $this->createBook();
        $this->fakeMlOnline();

        $this->getJson("/buku/{$buku->id_buku}/rekomendasi")->assertOk();

        Http::assertSent(fn (Request $request) => $this->queryOf($request) === [
            'only_available' => 'false',
            'offset' => '0',
            'limit' => '5',
        ]);
    }
}
