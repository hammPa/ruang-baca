<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Auth;

class AdminAuthTest extends LibraryTestCase
{
    public function test_halaman_login_dapat_diakses_tamu(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertSee('Masuk ke ruang pustakawan');
        $response->assertSee('name="username"', false);
        $response->assertSee('name="password"', false);
    }

    public function test_tamu_yang_mengakses_area_admin_dialihkan_ke_halaman_login(): void
    {
        $book = $this->createBook();

        $requests = [
            ['GET', '/admin'],
            ['GET', '/admin/buku'],
            ['GET', '/admin/buku/create'],
            ['GET', "/admin/buku/{$book->id_buku}/edit"],
            ['POST', '/admin/buku'],
            ['PUT', "/admin/buku/{$book->id_buku}"],
            ['PATCH', "/admin/buku/{$book->id_buku}/status"],
            ['DELETE', "/admin/buku/{$book->id_buku}"],
            ['POST', '/admin/logout'],
        ];

        foreach ($requests as [$method, $uri]) {
            $response = $this->call($method, $uri);

            $response->assertRedirect(route('admin.login'));
        }

        $this->assertGuest('admin');
        $this->assertDatabaseHas('buku', ['id_buku' => $book->id_buku]);
    }

    public function test_tamu_yang_mengakses_area_admin_via_json_mendapat_401(): void
    {
        $this->getJson('/admin/buku')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Sesi pustakawan tidak ditemukan. Silakan masuk kembali.']);
    }

    public function test_login_dengan_password_salah_ditolak(): void
    {
        $this->createAdmin();

        $response = $this->from('/admin/login')->post('/admin/login', [
            'username' => 'admin',
            'password' => 'password-salah',
        ]);

        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest('admin');
    }

    public function test_login_dengan_username_tidak_dikenal_ditolak(): void
    {
        $this->createAdmin();

        $response = $this->from('/admin/login')->post('/admin/login', [
            'username' => 'tidak-ada',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest('admin');
    }

    public function test_login_tanpa_mengisi_field_menampilkan_error_validasi(): void
    {
        $this->createAdmin();

        $response = $this->from('/admin/login')->post('/admin/login', []);

        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors(['username', 'password']);
        $this->assertGuest('admin');
    }

    public function test_login_berhasil_dengan_kredensial_benar(): void
    {
        $admin = $this->createAdmin();

        $response = $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('admin.books.index'));
        $response->assertSessionHas('success');
        $this->assertAuthenticatedAs($admin, 'admin');

        $this->get('/admin/buku')->assertOk();
    }

    public function test_login_mengarahkan_kembali_ke_halaman_admin_yang_semula_dituju(): void
    {
        $admin = $this->createAdmin();

        $this->get('/admin/buku/create')->assertRedirect(route('admin.login'));

        $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.books.create'));

        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_admin_yang_sudah_masuk_dialihkan_dari_halaman_login(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin, 'admin')
            ->get('/admin/login')
            ->assertRedirect(route('admin.books.index'));
    }

    public function test_logout_mengakhiri_sesi_admin(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin, 'admin')
            ->post('/admin/logout')
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('success');

        $this->assertGuest('admin');

        $this->get('/admin/buku')->assertRedirect(route('admin.login'));
    }

    public function test_kata_sandi_admin_disimpan_sebagai_hash_bukan_teks_biasa(): void
    {
        $admin = $this->createAdmin('pustakawan', 'rahasia-sekali');

        $this->assertNotSame('rahasia-sekali', $admin->password_hash);
        $this->assertTrue(Auth::guard('admin')->getProvider()->validateCredentials($admin, ['password' => 'rahasia-sekali']));
    }
}
