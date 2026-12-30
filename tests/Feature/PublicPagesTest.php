<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Support\Facades\Http;

class PublicPagesTest extends LibraryTestCase
{
    public function test_beranda_menampilkan_hero_panduan_dan_cuplikasi_koleksi(): void
    {
        Http::fake();
        $this->createBook(['judul' => 'Cara Kerja Memori Manusia', 'kategori' => 'Psikologi']);
        $this->createBook(['judul' => 'Logika dan Algoritma', 'kategori' => 'Pemrograman']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Temukan buku dari gagasan yang Anda cari.');
        $response->assertSee('Menelusuri lewat gagasan, bukan sekadar judul.');
        $response->assertSee('"komputer" "python"', false);
        $response->assertSee('Pilihan dari rak');
        $response->assertSee('Cara Kerja Memori Manusia');
        $response->assertSee('Logika dan Algoritma');
        $response->assertViewHas('heroBooks', fn ($books) => $books->count() === 2);
        $response->assertViewHas('stats', [
            'total' => 2,
            'available' => 2,
            'categories' => 2,
        ]);
        Http::assertNothingSent();
    }

    public function test_beranda_tetap_tampil_saat_koleksi_kosong(): void
    {
        Http::fake();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Rak masih kosong');
    }

    public function test_katalog_menampilkan_semua_buku_dengan_pagination(): void
    {
        Http::fake();
        for ($i = 1; $i <= 14; $i++) {
            $this->createBook(['judul' => sprintf('Judul Uji %02d', $i)]);
        }

        $response = $this->get('/katalog');

        $response->assertOk();
        $books = $response->viewData('books');
        $this->assertSame(14, $books->total());
        $this->assertCount(12, $books->items());
        $this->assertSame(2, $books->lastPage());
        $response->assertSee('Halaman 1');
    }

    public function test_katalog_memfilter_kategori_dan_mengurutkan_judul(): void
    {
        Http::fake();
        $this->createBook(['judul' => 'Zoologi Ringkas', 'kategori' => 'Psikologi']);
        $this->createBook(['judul' => 'Anatomi Belajar', 'kategori' => 'Psikologi']);
        $this->createBook(['judul' => 'Algoritma Dasar', 'kategori' => 'Pemrograman']);

        $response = $this->get('/katalog?kategori=Psikologi&urutan=judul_az');

        $response->assertOk();
        $response->assertViewHas('activeCategory', 'Psikologi');
        $response->assertViewHas('activeSort', 'judul_az');

        $titles = collect($response->viewData('books')->items())->pluck('judul')->all();
        $this->assertSame(['Anatomi Belajar', 'Zoologi Ringkas'], $titles);

        $descending = $this->get('/katalog?kategori=Psikologi&urutan=judul_za');
        $descending->assertOk();
        $descTitles = collect($descending->viewData('books')->items())->pluck('judul')->all();
        $this->assertSame(['Zoologi Ringkas', 'Anatomi Belajar'], $descTitles);
    }

    public function test_katalog_mengabaikan_kategori_tidak_dikenal_dan_urutan_tidak_valid(): void
    {
        Http::fake();
        $this->createBook(['judul' => 'Buku Psikologi', 'kategori' => 'Psikologi']);
        $this->createBook(['judul' => 'Buku Ekonomi', 'kategori' => 'Ekonomi']);

        $response = $this->get('/katalog?kategori=Tidak%20Ada&urutan=acak');

        $response->assertOk();
        $response->assertViewHas('activeCategory', null);
        $response->assertViewHas('activeSort', 'terbaru');
        $this->assertSame(2, $response->viewData('books')->total());
    }

    public function test_katalog_menampilkan_empty_state_saat_kategori_tidak_berisi(): void
    {
        Http::fake();

        $response = $this->get('/katalog');

        $response->assertOk();
        $response->assertSee('Katalog masih kosong');
    }

    public function test_detail_buku_tidak_ditemukan_menampilkan_404_ramah(): void
    {
        Http::fake();
        $this->createBook();

        foreach (['/buku/99999', '/buku/abc', '/buku/0'] as $url) {
            $response = $this->get($url);

            $response->assertNotFound();
            $response->assertSee('Buku tidak ditemukan');
            $response->assertSee('Kembali ke beranda');
            $response->assertSee('Buka katalog koleksi');
        }

        Http::assertNothingSent();
    }

    public function test_alamat_tidak_dikenal_menampilkan_halaman_404_bermerek(): void
    {
        $response = $this->get('/alamat-yang-tidak-ada');

        $response->assertNotFound();
        $response->assertSee('Ruang Baca');
        $response->assertSee('Halaman tidak ditemukan');
    }

    public function test_sampul_buku_dirender_tipografis_tanpa_gambar_eksternal(): void
    {
        Http::fake();
        $book = $this->createBook(['judul' => 'Sampul Tipografis', 'kategori' => 'Ekonomi']);

        $response = $this->get("/buku/{$book->id_buku}");

        $response->assertOk();
        $response->assertSee('aspect-[2/3]', false);
        $response->assertSee('--cover-bg:', false);
        $response->assertSee('RB·'.str_pad((string) $book->id_buku, 3, '0', STR_PAD_LEFT));
        $response->assertDontSee('<img', false);
    }

    public function test_metode_helper_model_buku(): void
    {
        $available = $this->createBook(['status_ketersediaan' => Buku::STATUS_TERSEDIA]);
        $unavailable = $this->createBook(['status_ketersediaan' => Buku::STATUS_TIDAK_TERSEDIA]);

        $this->assertTrue($available->isAvailable());
        $this->assertFalse($unavailable->isAvailable());
        $this->assertSame(1, Buku::query()->available()->count());
    }
}
