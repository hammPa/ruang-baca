<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

class SearchTest extends LibraryTestCase
{
    public function test_halaman_cari_tanpa_query_menampilkan_panduan_tanpa_memanggil_layanan(): void
    {
        Http::fake();

        $response = $this->get('/cari');

        $response->assertOk();
        $response->assertViewHas('hasSearched', false);
        $response->assertViewHas('errorMessage', null);
        $response->assertSee('Mulai dari satu topik atau gagasan.');
        Http::assertNothingSent();
    }

    public function test_input_kosong_ditolak_dengan_pesan_validasi(): void
    {
        Http::fake();

        foreach (['/cari?q=', '/cari?q=%20%20%20'] as $url) {
            $response = $this->get($url);

            $response->assertOk();
            $response->assertViewHas('hasSearched', false);
            $response->assertSee('Kata kunci belum lengkap');
            $response->assertSee('Kata kunci belum diisi.');
        }

        Http::assertNothingSent();
    }

    public function test_input_terlalu_panjang_ditolak(): void
    {
        Http::fake();

        $response = $this->get('/cari?q='.urlencode(str_repeat('a', 501)));

        $response->assertOk();
        $response->assertSee('Kata kunci terlalu panjang');
        $response->assertSee('maksimal 500 karakter');
        $response->assertViewHas('hasSearched', false);
        $response->assertViewHas('keywords', []);
        Http::assertNothingSent();
    }

    public function test_input_hanya_tanda_kutip_ditolak_tanpa_memanggil_layanan(): void
    {
        Http::fake();

        $response = $this->get('/cari?q='.urlencode('""'));

        $response->assertOk();
        $response->assertSee('Kata kunci belum lengkap');
        $response->assertViewHas('hasSearched', false);
        Http::assertNothingSent();
    }

    public function test_tanpa_kutip_dikirim_sebagai_satu_frasa(): void
    {
        Http::fake([
            '*/search' => Http::response(['results' => []], 200),
        ]);

        $response = $this->get('/cari?q='.urlencode('komputer python'));

        $response->assertOk();
        $response->assertViewHas('keywords', ['komputer python']);
        $response->assertSee('Belum ada buku yang cocok');

        Http::assertSent(function (Request $request) {
            if (! str_ends_with($request->url(), '/search') || $request->method() !== 'POST') {
                return false;
            }

            return $this->queryOf($request) === [] && $request->data() === [
                'keywords' => ['komputer python'],
                'threshold' => 0.35,
            ];
        });
        Http::assertSentCount(1);
    }

    public function test_dua_topik_dalam_kutip_dikirim_terpisah_sebagai_and(): void
    {
        Http::fake([
            '*/search' => Http::response(['results' => []], 200),
        ]);

        $response = $this->get('/cari?q='.urlencode('"komputer" "python"'));

        $response->assertOk();
        $response->assertViewHas('keywords', ['komputer', 'python']);
        $response->assertSee('Diproses sebagai 2 topik (AND)');
        $response->assertSee('"komputer"', false);
        $response->assertSee('"python"', false);
        $response->assertSee('DAN');

        Http::assertSent(fn (Request $request) => $request->data() === [
            'keywords' => ['komputer', 'python'],
            'threshold' => 0.35,
        ]);
    }

    public function test_hasil_online_mencocokkan_id_buku_dan_mempertahankan_urutan_skor(): void
    {
        $satu = $this->createBook(['judul' => 'Buku Skor Tengah']);
        $dua = $this->createBook(['judul' => 'Buku Skor Tertinggi']);
        $tiga = $this->createBook(['judul' => 'Buku Skor Terendah']);

        Http::fake([
            '*/search' => Http::response([
                'results' => [
                    ['id_buku' => $dua->id_buku, 'score' => 0.91],
                    ['id_buku' => 99999, 'score' => 0.88],
                    ['id_buku' => $satu->id_buku, 'score' => 0.64],
                    ['id_buku' => $tiga->id_buku, 'score' => 0.42],
                    ['id_buku' => $dua->id_buku, 'score' => 0.10],
                ],
            ], 200),
        ]);

        $response = $this->get('/cari?q=memori');

        $response->assertOk();
        $response->assertViewHas('hasSearched', true);
        $response->assertViewHas('serviceOffline', false);
        $response->assertViewHas('totalResults', 3);
        $response->assertSee('Hasil pencarian');
        $response->assertSee('3', false);
        $response->assertSeeInOrder(['Buku Skor Tertinggi', 'Buku Skor Tengah', 'Buku Skor Terendah']);

        $results = $response->viewData('results');
        $this->assertSame(3, $results->total());
        $items = collect($results->items());
        $this->assertSame([$dua->id_buku, $satu->id_buku, $tiga->id_buku], $items->pluck('book.id_buku')->all());
        $this->assertSame([0.91, 0.64, 0.42], $items->pluck('score')->all());
        $response->assertSee('0.91');
    }

    public function test_hasil_online_kosong_menampilkan_empty_state(): void
    {
        Http::fake([
            '*/search' => Http::response(['results' => []], 200),
        ]);

        $response = $this->get('/cari?q=topik+yang+tidak+ada');

        $response->assertOk();
        $response->assertViewHas('serviceOffline', false);
        $response->assertViewHas('totalResults', 0);
        $response->assertSee('Belum ada buku yang cocok');
        $response->assertSee('Jelajahi katalog');
    }

    public function test_hasil_dipaginasi_8_per_halaman(): void
    {
        $books = [];
        $rawResults = [];
        for ($i = 1; $i <= 10; $i++) {
            $books[] = $this->createBook(['judul' => "Buku Hasil {$i}"]);
        }
        foreach ($books as $index => $book) {
            $rawResults[] = ['id_buku' => $book->id_buku, 'score' => 0.9 - ($index * 0.03)];
        }

        Http::fake([
            '*/search' => Http::response(['results' => $rawResults], 200),
        ]);

        $pageOne = $this->get('/cari?q=belajar');
        $pageOne->assertOk();
        $paginatorOne = $pageOne->viewData('results');
        $this->assertSame(10, $paginatorOne->total());
        $this->assertCount(8, $paginatorOne->items());
        $this->assertSame('Buku Hasil 1', $paginatorOne->items()[0]['book']->judul);
        $pageOne->assertSee('Halaman 1');

        $pageTwo = $this->get('/cari?q=belajar&page=2');
        $pageTwo->assertOk();
        $paginatorTwo = $pageTwo->viewData('results');
        $this->assertCount(2, $paginatorTwo->items());
        $this->assertSame('Buku Hasil 9', $paginatorTwo->items()[0]['book']->judul);
        $pageTwo->assertSeeInOrder(['Buku Hasil 9', 'Buku Hasil 10']);
        $this->assertSame(
            [$books[8]->id_buku, $books[9]->id_buku],
            collect($paginatorTwo->items())->pluck('book.id_buku')->all(),
        );
    }

    public function test_layanan_mati_menampilkan_pesan_offline_dan_tidak_error(): void
    {
        $this->createBook();
        $this->fakeMlOffline();

        $response = $this->get('/cari?q='.urlencode('"komputer" "python"'));

        $response->assertOk();
        $response->assertViewHas('hasSearched', true);
        $response->assertViewHas('serviceOffline', true);
        $response->assertViewHas('results', null);
        $response->assertSee('Pencarian semantik sedang offline');
        $response->assertSee('Buka katalog koleksi');
        $response->assertSee('"komputer"', false);
        $response->assertSee('"python"', false);
    }

    public function test_layanan_membalas_5xx_dianggap_offline(): void
    {
        $this->createBook();
        Http::fake([
            '*/search' => Http::response(['detail' => 'Internal Server Error'], 500),
        ]);

        $response = $this->get('/cari?q=komputer');

        $response->assertOk();
        $response->assertViewHas('serviceOffline', true);
        $response->assertSee('Pencarian semantik sedang offline');
    }

    public function test_respons_search_tidak_valid_dianggap_offline(): void
    {
        $this->createBook();
        Http::fake([
            '*/search' => Http::response(['unexpected' => true], 200),
        ]);

        $response = $this->get('/cari?q=komputer');

        $response->assertOk();
        $response->assertViewHas('serviceOffline', true);
        $response->assertSee('Pencarian semantik sedang offline');
    }

    public function test_threshold_mengikuti_konfigurasi(): void
    {
        config(['services.ml.threshold' => 0.5]);
        Http::fake([
            '*/search' => Http::response(['results' => []], 200),
        ]);

        $this->get('/cari?q=komputer')->assertOk();

        Http::assertSent(fn (Request $request) => ($request->data()['threshold'] ?? null) === 0.5);
    }

    public function test_koneksi_timeout_juga_ditangani(): void
    {
        $this->createBook();
        Http::fake(function (): never {
            throw new ConnectionException('cURL error 28: Operation timed out');
        });

        $response = $this->get('/cari?q=komputer');

        $response->assertOk();
        $response->assertSee('Pencarian semantik sedang offline');
    }
}
