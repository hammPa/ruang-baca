<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Buku;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

class AdminBookTest extends LibraryTestCase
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
            'judul' => 'Buku Baru untuk Diuji',
            'pengarang' => 'Penulis Baru',
            'kategori' => 'Pemrograman',
            'status_ketersediaan' => Buku::STATUS_TERSEDIA,
            'abstrak' => 'Abstrak lengkap buku baru yang menjelaskan topik utama dan manfaat bacaan bagi pembaca.',
        ], $overrides);
    }

    public function test_daftar_buku_admin_menampilkan_ringkasan_dan_filter(): void
    {
        Http::fake();
        $this->createBook(['judul' => 'Cara Kerja Memori Manusia', 'pengarang' => 'Laras Ayuningtyas', 'kategori' => 'Psikologi']);
        $this->createBook(['judul' => 'Logika dan Algoritma', 'pengarang' => 'Raka Pramudita', 'kategori' => 'Pemrograman']);
        $this->createBook(['judul' => 'Ekonomi Kreatif', 'pengarang' => 'Maya Puspitasari', 'kategori' => 'Ekonomi', 'status_ketersediaan' => Buku::STATUS_TIDAK_TERSEDIA]);

        $response = $this->actingAsAdmin()->get('/admin/buku');

        $response->assertOk();
        $response->assertSee('Kelola data buku');
        $response->assertSee('Cara Kerja Memori Manusia');
        $response->assertSee('Logika dan Algoritma');
        $response->assertSee('Ekonomi Kreatif');
        $response->assertViewHas('summary', [
            'total' => 3,
            'available' => 2,
            'embedded' => 0,
        ]);

        $byTitle = $this->actingAsAdmin()->get('/admin/buku?q=memori');
        $byTitle->assertOk();
        $byTitle->assertViewHas('search', 'memori');
        $this->assertSame(1, $byTitle->viewData('books')->total());
        $byTitle->assertSee('Cara Kerja Memori Manusia');
        $byTitle->assertDontSee('Logika dan Algoritma');

        $byAuthor = $this->actingAsAdmin()->get('/admin/buku?q=Raka');
        $this->assertSame(1, $byAuthor->viewData('books')->total());
        $this->assertSame('Logika dan Algoritma', $byAuthor->viewData('books')->items()[0]->judul);

        $byCategory = $this->actingAsAdmin()->get('/admin/buku?kategori=Ekonomi');
        $byCategory->assertViewHas('activeCategory', 'Ekonomi');
        $this->assertSame(1, $byCategory->viewData('books')->total());

        $byStatus = $this->actingAsAdmin()->get('/admin/buku?status=Tidak+Tersedia');
        $byStatus->assertViewHas('activeStatus', Buku::STATUS_TIDAK_TERSEDIA);
        $this->assertSame(1, $byStatus->viewData('books')->total());

        $combined = $this->actingAsAdmin()->get('/admin/buku?q=logika&kategori=Psikologi');
        $this->assertSame(0, $combined->viewData('books')->total());
        $combined->assertSee('Tidak ada buku yang sesuai filter');

        Http::assertNothingSent();
    }

    public function test_daftar_buku_admin_menampilkan_pagination_sepuluh_per_halaman(): void
    {
        Http::fake();
        for ($i = 1; $i <= 12; $i++) {
            $this->createBook(['judul' => sprintf('Judul Admin %02d', $i)]);
        }

        $response = $this->actingAsAdmin()->get('/admin/buku');

        $response->assertOk();
        $books = $response->viewData('books');
        $this->assertSame(12, $books->total());
        $this->assertCount(10, $books->items());
        $this->assertSame(2, $books->lastPage());
        $response->assertSee('Halaman 1');
    }

    public function test_halaman_tambah_dan_ubah_buku_dapat_diakses(): void
    {
        Http::fake();
        $book = $this->createBook(['judul' => 'Buku yang Diubah', 'kategori' => 'Psikologi']);

        $create = $this->actingAsAdmin()->get('/admin/buku/create');
        $create->assertOk();
        $create->assertSee('Tambah buku baru');
        $create->assertSee('name="judul"', false);
        $create->assertSee('name="pengarang"', false);
        $create->assertSee('name="kategori"', false);
        $create->assertSee('name="status_ketersediaan"', false);
        $create->assertSee('name="abstrak"', false);
        $create->assertSee('Tentang embedding buku');

        $edit = $this->actingAsAdmin()->get("/admin/buku/{$book->id_buku}/edit");
        $edit->assertOk();
        $edit->assertSee('Ubah data buku');
        $edit->assertSee('Buku yang Diubah');
        $edit->assertSee('Kapan embedding diperbarui?');
        $edit->assertSee('hanya diperbarui otomatis jika judul atau abstrak berubah');

        Http::assertNothingSent();
    }

    public function test_halaman_ubah_buku_tidak_ada_menampilkan_404_ramah(): void
    {
        $this->actingAsAdmin()->get('/admin/buku/99999/edit')
            ->assertNotFound()
            ->assertSee('Buku tidak ditemukan');

        $this->actingAsAdmin()->put('/admin/buku/99999', $this->validPayload())
            ->assertNotFound()
            ->assertSee('Buku tidak ditemukan');

        $this->actingAsAdmin()->patch('/admin/buku/99999/status')
            ->assertNotFound()
            ->assertSee('Buku tidak ditemukan');

        $this->actingAsAdmin()->delete('/admin/buku/99999')
            ->assertNotFound()
            ->assertSee('Buku tidak ditemukan');
    }

    public function test_tambah_buku_memvalidasi_semua_field_wajib(): void
    {
        Http::fake();

        $response = $this->actingAsAdmin()
            ->from('/admin/buku/create')
            ->post('/admin/buku', []);

        $response->assertRedirect('/admin/buku/create');
        $response->assertSessionHasErrors([
            'judul', 'pengarang', 'kategori', 'status_ketersediaan', 'abstrak',
        ]);

        $invalidStatus = $this->actingAsAdmin()
            ->from('/admin/buku/create')
            ->post('/admin/buku', $this->validPayload(['status_ketersediaan' => 'Hilang']));

        $invalidStatus->assertSessionHasErrors(['status_ketersediaan' => 'Status ketersediaan harus "Tersedia" atau "Tidak Tersedia".']);

        $this->assertSame(0, Buku::query()->count());
        Http::assertNothingSent();
    }

    public function test_tambah_buku_menyimpan_data_lalu_memanggil_embed(): void
    {
        $this->fakeMlOnline();
        $payload = $this->validPayload();

        $response = $this->actingAsAdmin()->post('/admin/buku', $payload);

        $response->assertRedirect(route('admin.books.index'));
        $response->assertSessionHas('success', 'Buku berhasil ditambahkan ke koleksi.');
        $response->assertSessionMissing('warning');

        $book = Buku::query()->firstOrFail();
        $this->assertSame($payload['judul'], $book->judul);
        $this->assertSame($payload['abstrak'], $book->abstrak);
        $this->assertSame($payload['kategori'], $book->kategori);
        $this->assertSame(self::FAKE_EMBEDDING, $book->fresh()->embedding);

        Http::assertSentCount(1);
        Http::assertSent(function (Request $request) use ($book, $payload) {
            if ($request->method() !== 'POST' || ! str_ends_with($request->url(), '/embed')) {
                return false;
            }

            return $request->data() === [
                'id_buku' => $book->id_buku,
                'judul' => $payload['judul'],
                'abstrak' => $payload['abstrak'],
            ];
        });
    }

    public function test_tambah_buku_saat_layanan_mati_tetap_tersimpan_dengan_peringatan(): void
    {
        $this->fakeMlOffline();

        $response = $this->actingAsAdmin()->post('/admin/buku', $this->validPayload());

        $response->assertRedirect(route('admin.books.index'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('warning');
        $this->assertStringContainsString('Embedding buku tertunda', session('warning'));
        $this->assertStringContainsString('tetap tersimpan', session('warning'));
        $this->assertStringContainsString('Sinkronkan', session('warning'));

        $this->assertSame(1, Buku::query()->count());
        $this->assertNull(Buku::query()->firstOrFail()->embedding);
    }

    public function test_ubah_pengarang_dan_kategori_saja_tidak_memanggil_layanan_model(): void
    {
        $book = $this->createBook([
            'judul' => 'Judul Tetap',
            'pengarang' => 'Pengarang Lama',
            'kategori' => 'Psikologi',
            'abstrak' => 'Abstrak tetap sama persis.',
            'embedding' => [0.3, 0.7],
        ]);
        $this->fakeMlOnline();

        $response = $this->actingAsAdmin()->put("/admin/buku/{$book->id_buku}", [
            'judul' => 'Judul Tetap',
            'pengarang' => 'Pengarang Baru',
            'kategori' => 'Ekonomi',
            'status_ketersediaan' => Buku::STATUS_TERSEDIA,
            'abstrak' => 'Abstrak tetap sama persis.',
        ]);

        $response->assertRedirect(route('admin.books.edit', $book->id_buku));
        $response->assertSessionHas('success');
        $this->assertStringContainsString('Embedding tidak perlu diperbarui', session('success'));
        $response->assertSessionMissing('warning');

        $book->refresh();
        $this->assertSame('Pengarang Baru', $book->pengarang);
        $this->assertSame('Ekonomi', $book->kategori);
        $this->assertSame('Judul Tetap', $book->judul);
        $this->assertSame([0.3, 0.7], $book->embedding);

        Http::assertNothingSent();
    }

    public function test_ubah_judul_saja_hanya_memanggil_embed(): void
    {
        $book = $this->createBook([
            'judul' => 'Judul Lama',
            'pengarang' => 'Pengarang Tetap',
            'kategori' => 'Psikologi',
            'abstrak' => 'Abstrak tetap.',
        ]);
        $this->fakeMlOnline();

        $response = $this->actingAsAdmin()->put("/admin/buku/{$book->id_buku}", [
            'judul' => 'Judul Baru',
            'pengarang' => 'Pengarang Tetap',
            'kategori' => 'Psikologi',
            'status_ketersediaan' => Buku::STATUS_TERSEDIA,
            'abstrak' => 'Abstrak tetap.',
        ]);

        $response->assertRedirect(route('admin.books.edit', $book->id_buku));
        $response->assertSessionHas('success', 'Perubahan buku berhasil disimpan.');
        $response->assertSessionMissing('warning');
        $this->assertSame('Judul Baru', $book->fresh()->judul);
        $this->assertSame(self::FAKE_EMBEDDING, $book->fresh()->embedding);

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->method() === 'POST'
            && str_ends_with($request->url(), '/embed')
            && $request->data() === [
                'id_buku' => $book->id_buku,
                'judul' => 'Judul Baru',
                'abstrak' => 'Abstrak tetap.',
            ]);
    }

    public function test_ubah_abstrak_saja_memanggil_embed_tanpa_status(): void
    {
        $book = $this->createBook(['judul' => 'Judul Tetap', 'abstrak' => 'Abstrak lama.']);
        $this->fakeMlOnline();

        $this->actingAsAdmin()->put("/admin/buku/{$book->id_buku}", [
            'judul' => 'Judul Tetap',
            'pengarang' => $book->pengarang,
            'kategori' => $book->kategori,
            'status_ketersediaan' => Buku::STATUS_TERSEDIA,
            'abstrak' => 'Abstrak baru yang lebih lengkap.',
        ])->assertRedirect(route('admin.books.edit', $book->id_buku));

        $this->assertSame('Abstrak baru yang lebih lengkap.', $book->fresh()->abstrak);
        $this->assertSame(self::FAKE_EMBEDDING, $book->fresh()->embedding);

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->method() === 'POST'
            && str_ends_with($request->url(), '/embed')
            && $request->data()['abstrak'] === 'Abstrak baru yang lebih lengkap.');
    }

    public function test_ubah_status_saja_hanya_memanggil_patch_status_cache(): void
    {
        $book = $this->createBook(['judul' => 'Judul Tetap', 'status_ketersediaan' => Buku::STATUS_TERSEDIA]);
        $this->fakeMlOnline();

        $response = $this->actingAsAdmin()->put("/admin/buku/{$book->id_buku}", [
            'judul' => $book->judul,
            'pengarang' => $book->pengarang,
            'kategori' => $book->kategori,
            'status_ketersediaan' => Buku::STATUS_TIDAK_TERSEDIA,
            'abstrak' => $book->abstrak,
        ]);

        $response->assertRedirect(route('admin.books.edit', $book->id_buku));
        $response->assertSessionHas('success', 'Perubahan buku berhasil disimpan.');
        $response->assertSessionMissing('warning');
        $this->assertSame(Buku::STATUS_TIDAK_TERSEDIA, $book->fresh()->status_ketersediaan);

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->method() === 'PATCH'
            && str_ends_with($request->url(), "/cache/{$book->id_buku}/status")
            && $request->data() === ['status_ketersediaan' => Buku::STATUS_TIDAK_TERSEDIA]);
    }

    public function test_ubah_judul_dan_status_sekaligus_memanggil_embed_dan_patch_status(): void
    {
        $book = $this->createBook(['judul' => 'Judul Lama', 'status_ketersediaan' => Buku::STATUS_TERSEDIA]);
        $this->fakeMlOnline();

        $this->actingAsAdmin()->put("/admin/buku/{$book->id_buku}", [
            'judul' => 'Judul Baru',
            'pengarang' => $book->pengarang,
            'kategori' => $book->kategori,
            'status_ketersediaan' => Buku::STATUS_TIDAK_TERSEDIA,
            'abstrak' => $book->abstrak,
        ])->assertRedirect(route('admin.books.edit', $book->id_buku));

        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request) => $request->method() === 'POST' && str_ends_with($request->url(), '/embed'));
        Http::assertSent(fn (Request $request) => $request->method() === 'PATCH' && str_ends_with($request->url(), "/cache/{$book->id_buku}/status"));
    }

    public function test_ubah_tanpa_perubahan_tidak_memanggil_layanan_model(): void
    {
        $book = $this->createBook(['judul' => 'Judul Sama']);
        $this->fakeMlOnline();

        $response = $this->actingAsAdmin()->put("/admin/buku/{$book->id_buku}", [
            'judul' => $book->judul,
            'pengarang' => $book->pengarang,
            'kategori' => $book->kategori,
            'status_ketersediaan' => $book->status_ketersediaan,
            'abstrak' => $book->abstrak,
        ]);

        $response->assertRedirect(route('admin.books.edit', $book->id_buku));
        $response->assertSessionHas('success', 'Tidak ada perubahan pada data buku.');
        Http::assertNothingSent();
    }

    public function test_ubah_buku_saat_layanan_mati_memberi_peringatan_sinkronisasi_tertunda(): void
    {
        $book = $this->createBook(['judul' => 'Judul Lama', 'abstrak' => 'Abstrak lama.', 'status_ketersediaan' => Buku::STATUS_TERSEDIA]);
        $this->fakeMlOffline();

        $response = $this->actingAsAdmin()->put("/admin/buku/{$book->id_buku}", [
            'judul' => 'Judul Baru',
            'pengarang' => $book->pengarang,
            'kategori' => $book->kategori,
            'status_ketersediaan' => Buku::STATUS_TIDAK_TERSEDIA,
            'abstrak' => 'Abstrak baru.',
        ]);

        $response->assertRedirect(route('admin.books.edit', $book->id_buku));
        $response->assertSessionHas('success', 'Perubahan buku berhasil disimpan.');
        $response->assertSessionHas('warning');
        $this->assertStringContainsString('embedding dan status cache tertunda', session('warning'));

        $book->refresh();
        $this->assertSame('Judul Baru', $book->judul);
        $this->assertSame('Abstrak baru.', $book->abstrak);
        $this->assertSame(Buku::STATUS_TIDAK_TERSEDIA, $book->status_ketersediaan);
        $this->assertNull($book->embedding);
    }

    public function test_ubah_buku_dengan_status_saja_saat_offline_hanya_memperingatkan_status_cache(): void
    {
        $book = $this->createBook(['status_ketersediaan' => Buku::STATUS_TERSEDIA]);
        $this->fakeMlOffline();

        $response = $this->actingAsAdmin()->put("/admin/buku/{$book->id_buku}", [
            'judul' => $book->judul,
            'pengarang' => $book->pengarang,
            'kategori' => $book->kategori,
            'status_ketersediaan' => Buku::STATUS_TIDAK_TERSEDIA,
            'abstrak' => $book->abstrak,
        ]);

        $response->assertSessionHas('warning');
        $this->assertStringContainsString('sinkronisasi status cache tertunda', session('warning'));
        $this->assertStringNotContainsString('embedding', session('warning'));
    }

    public function test_tombol_cepat_ubah_status_mengubah_database_dan_memanggil_cache(): void
    {
        $book = $this->createBook(['status_ketersediaan' => Buku::STATUS_TERSEDIA]);
        $this->fakeMlOnline();

        $response = $this->actingAsAdmin()
            ->from('/admin/buku')
            ->patch("/admin/buku/{$book->id_buku}/status");

        $response->assertRedirect('/admin/buku');
        $response->assertSessionHas('success');
        $response->assertSessionMissing('warning');
        $this->assertSame(Buku::STATUS_TIDAK_TERSEDIA, $book->fresh()->status_ketersediaan);

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->method() === 'PATCH'
            && str_ends_with($request->url(), "/cache/{$book->id_buku}/status")
            && $request->data() === ['status_ketersediaan' => Buku::STATUS_TIDAK_TERSEDIA]);

        // Kembali ke Tersedia dari Tidak Tersedia.
        $this->actingAsAdmin()
            ->from('/admin/buku')
            ->patch("/admin/buku/{$book->id_buku}/status")
            ->assertRedirect('/admin/buku');
        $this->assertSame(Buku::STATUS_TERSEDIA, $book->fresh()->status_ketersediaan);
        Http::assertSentCount(2);
    }

    public function test_tombol_cepat_ubah_status_saat_layanan_mati_tetap_mengubah_database(): void
    {
        $book = $this->createBook(['status_ketersediaan' => Buku::STATUS_TERSEDIA]);
        $this->fakeMlOffline();

        $response = $this->actingAsAdmin()
            ->from('/admin/buku')
            ->patch("/admin/buku/{$book->id_buku}/status");

        $response->assertRedirect('/admin/buku');
        $response->assertSessionHas('success');
        $response->assertSessionHas('warning');
        $this->assertStringContainsString('Sinkronisasi status cache tertunda', session('warning'));
        $this->assertSame(Buku::STATUS_TIDAK_TERSEDIA, $book->fresh()->status_ketersediaan);
    }

    public function test_hapus_buku_menghapus_record_lalu_membersihkan_cache(): void
    {
        $book = $this->createBook();
        $this->fakeMlOnline();

        $response = $this->actingAsAdmin()->delete("/admin/buku/{$book->id_buku}");

        $response->assertRedirect(route('admin.books.index'));
        $response->assertSessionHas('success', 'Buku berhasil dihapus dari koleksi.');
        $response->assertSessionMissing('warning');
        $this->assertDatabaseMissing('buku', ['id_buku' => $book->id_buku]);

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->method() === 'DELETE'
            && str_ends_with($request->url(), "/cache/{$book->id_buku}"));
    }

    public function test_hapus_buku_saat_layanan_mati_tetap_menghapus_dengan_peringatan(): void
    {
        $book = $this->createBook();
        $this->fakeMlOffline();

        $response = $this->actingAsAdmin()->delete("/admin/buku/{$book->id_buku}");

        $response->assertRedirect(route('admin.books.index'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('warning');
        $this->assertStringContainsString('pembersihan cache layanan model tertunda', session('warning'));
        $this->assertDatabaseMissing('buku', ['id_buku' => $book->id_buku]);
    }

    public function test_flash_peringatan_ditampilkan_di_halaman_admin(): void
    {
        Http::fake();
        $book = $this->createBook();

        $this->actingAsAdmin()
            ->from("/admin/buku/{$book->id_buku}/edit")
            ->withSession(['warning' => 'Contoh peringatan sinkronisasi tertunda.'])
            ->get("/admin/buku/{$book->id_buku}/edit")
            ->assertOk()
            ->assertSee('Contoh peringatan sinkronisasi tertunda.');
    }
}
