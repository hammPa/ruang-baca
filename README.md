# Ruang Baca — Sistem Pencarian dan Rekomendasi Buku Perpustakaan

Aplikasi web katalog perpustakaan berbasis **Laravel 12** (Blade + Tailwind CSS v4) dengan database **MariaDB/MySQL**. Pengunjung dapat menelusuri koleksi, mencari buku berdasarkan makna topik (pencarian semantik), dan melihat rekomendasi buku yang mirip. Pustakawan mengelola data buku melalui ruang admin.

Aplikasi ini hanya berisi sisi Laravel + database. Layanan model semantik (FastAPI) berjalan terpisah dan dihubungi lewat HTTP/JSON menggunakan `ML_SERVICE_URL`.

## Fitur

**Publik**

- **Beranda** (`/`) — hero, panduan multi-kata kunci dengan contoh kueri, dan cuplikan koleksi dari setiap kategori.
- **Katalog** (`/katalog`) — filter kategori, urutan `Terbaru` / `Judul A–Z` / `Judul Z–A`, dan pagination.
- **Pencarian semantik** (`/cari`) — validasi input kosong/terlalu panjang, parsing kata kunci, chip kata kunci, skor kemiripan, dan empty state.
- **Detail buku** (`/buku/{id_buku}`) — sampul tipografis deterministik, status, abstrak, dan rekomendasi. Untuk buku yang sedang *Tidak Tersedia*, tampil banner dan daftar **Rekomendasi Buku Pengganti yang Tersedia**. Tombol **Muat rekomendasi lainnya** memuat 5 rekomendasi berikutnya lewat AJAX.
- **404 ramah** — buku yang tidak ada menampilkan halaman *"Buku tidak ditemukan"*.

**Admin (Ruang Pustakawan)**

- Login/logout dengan autentikasi kustom tabel `admin` (`Hash::check`), seluruh route `/admin/*` dilindungi middleware `admin.auth`.
- Daftar buku dengan pencarian judul/pengarang, filter kategori dan status, pagination, serta tombol cepat ubah status.
- Tambah buku (semua field wajib) — setelah tersimpan, Laravel mengirim `judul` dan `abstrak` lewat `POST /embed`; layanan model mengembalikan vektor embedding dan Laravel menyimpannya ke kolom `buku.embedding` (JSON).
- Ubah buku — `POST /embed` hanya dipanggil bila `judul` atau `abstrak` berubah (embedding lama dikosongkan lalu diganti vektor baru); `PATCH /cache/{id_buku}/status` hanya bila status berubah. Perubahan pengarang/kategori saja tidak memanggil layanan model.
- Status embedding terlihat di daftar buku (`embedding siap` / `embedding tertunda`). Tombol **Sinkronkan** per buku dan tombol **Sinkronkan N embedding** pada ringkasan memanggil ulang `POST /embed` untuk buku yang embedding-nya masih `NULL`; proses massal berhenti pada kegagalan pertama.
- Hapus buku — record dihapus dari database lalu `DELETE /cache/{id_buku}`.

**Ketahanan saat layanan model mati**

Semua panggilan ke layanan model dibungkus `try/catch` di `App\Services\ModelService`. Kegagalan koneksi, timeout, status 5xx, atau respons rusak tidak pernah menjadi error 500 bagi pengguna:

- Detail buku tetap tampil, rekomendasi menampilkan *"Layanan rekomendasi sedang tidak tersedia saat ini."*
- Pencarian menampilkan pesan bahwa layanan semantik sedang offline.
- CRUD admin tetap tersimpan di database dengan flash peringatan bahwa sinkronisasi (embedding / status cache / pembersihan cache) tertunda.

## Kebutuhan

- PHP 8.2+ dengan ekstensi standar Laravel (termasuk `pdo_mysql`)
- Composer
- Node.js 20+ dan npm
- MariaDB atau MySQL (proyek ini diuji dengan MySQL 8.0.30 dari Laragon)

## Instalasi

```bash
composer install
copy .env.example .env        # Windows; gunakan `cp` di Linux/macOS
php artisan key:generate
```

Sesuaikan koneksi database di `.env`, lalu buat database kosong (contoh nama: `perpustakaan_semantik`):

```sql
CREATE DATABASE perpustakaan_semantik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Jalankan migrasi dan seeder, lalu bangun aset:

```bash
php artisan migrate:fresh --seed
npm install
npm run build
```

Jalankan server:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://127.0.0.1:8000`.

## Konfigurasi lingkungan

Variabel penting di `.env` / `.env.example`:

| Variabel | Nilai contoh | Keterangan |
| --- | --- | --- |
| `APP_NAME` | `Ruang Baca` | Nama aplikasi. |
| `APP_URL` | `http://localhost:8000` | URL dasar aplikasi. |
| `DB_CONNECTION` | `mysql` | Driver database (kompatibel MariaDB/MySQL). |
| `DB_DATABASE` | `perpustakaan_semantik` | Nama database. |
| `DB_USERNAME` / `DB_PASSWORD` | `root` / kosong | Kredensial database. |
| `SESSION_DRIVER` | `file` | Sesi admin disimpan sebagai file. |
| `CACHE_STORE` | `file` | Cache aplikasi tanpa tabel tambahan. |
| `ML_SERVICE_URL` | `http://127.0.0.1:8001` | Basis URL layanan model semantik (FastAPI). |
| `ML_SEARCH_THRESHOLD` | `0.35` | Ambang kemiripan minimum untuk `POST /search`. |
| `ML_SERVICE_TIMEOUT` | `5` | Batas waktu request ke layanan model (detik). |

Detail kontrak HTTP/JSON ke layanan model, aturan `only_available`, daftar endpoint, dan contoh payload ada di [`API_CONTRACT.md`](API_CONTRACT.md).

## Akun admin awal

Seeder membuat satu akun pustakawan:

| Username | Password |
| --- | --- |
| `admin` | `admin123` |

Password disimpan sebagai hash pada kolom `admin.password_hash`. Segera ganti password untuk lingkungan produksi; halaman login hanya menampilkan petunjuk akun lokal saat `APP_ENV=local`.

## Skema database

- **`admin`** — `id_admin` (INT, PK, auto increment), `username` (VARCHAR 50, unik), `password_hash` (VARCHAR 255).
- **`buku`** — `id_buku` (INT, PK, auto increment), `judul` (VARCHAR 255), `pengarang` (VARCHAR 255), `kategori` (VARCHAR 100, terindeks), `abstrak` (TEXT), `status_ketersediaan` (ENUM `Tersedia` / `Tidak Tersedia`, terindeks, default `Tersedia`), `embedding` (JSON, nullable), `created_at`, `updated_at`.

Seeder `BukuSeeder` mengisi 18 buku contoh dari empat kategori (Pemrograman, Ekonomi, Psikologi, Fiksi Sejarah) dengan abstrak paragraf penuh dan status ketersediaan campuran. Kolom `embedding` dibiarkan `NULL`; vektor baru tersimpan setelah buku ditambahkan/diubah lewat admin atau disinkronkan dengan tombol **Sinkronkan** saat layanan model aktif.

## Arsitektur singkat

| Lapisan | Lokasi | Peran |
| --- | --- | --- |
| Rute | `routes/web.php` | Rute publik dan admin. |
| Controller publik | `app/Http/Controllers/{HomeController,CatalogController,SearchController,BookController}.php` | Beranda, katalog, pencarian, detail + rekomendasi AJAX. |
| Controller admin | `app/Http/Controllers/Admin/{AuthController,BookController}.php` | Login/logout, CRUD buku, ubah status, hapus. |
| Validasi admin | `app/Http/Requests/Admin/BookRequest.php` | Aturan dan pesan validasi berbahasa Indonesia. |
| Middleware | `app/Http/Middleware/EnsureAdminAuthenticated.php` | Alias `admin.auth`; mengalihkan tamu ke `/admin/login`. |
| Integrasi model | `app/Services/ModelService.php`, `ModelResult.php` | HTTP/JSON ke layanan semantik dengan fallback aman. |
| Pencocokan hasil | `app/Services/CatalogService.php` | Mempertahankan urutan skor, mencocokkan `id_buku`, filter `only_available`. |
| Parsing kueri | `app/Support/KeywordParser.php` | Mengubah input menjadi `keywords` untuk `POST /search`. |
| Sampul buku | `app/Support/BookCoverStyle.php`, `resources/views/components/book-cover.blade.php` | Sampul tipografis deterministik dari `id_buku` + kategori; tanpa gambar eksternal. |
| Tampilan | `resources/views/` | Layout publik/admin/auth, komponen Blade, halaman, pagination kustom, halaman error. |
| Gaya & interaksi | `resources/css/app.css`, `resources/js/app.js` | `app.css` hanya berisi impor Tailwind, `@source`, dan token `@theme`; seluruh tampilan memakai utility class Tailwind langsung di Blade (tanpa CSS kustom/vanilla). Interaksi ringan tanpa framework JS. |

Prinsip desain antarmuka: editorial academic library / modern OPAC — latar kertas `#FAF9F6`, permukaan putih, garis 1px `#E7E5E4`, aksen hijau tua `#1B4332`, tipografi `Source Serif 4` untuk judul, `Plus Jakarta Sans` untuk teks, dan `JetBrains Mono` untuk skor/label teknis.

## Pengujian

```bash
php artisan test
```

Tes fitur memakai SQLite in-memory (`RefreshDatabase`) dan `Http::fake()` sehingga tidak membutuhkan layanan FastAPI. Cakupan mencakup halaman publik, parsing dan pencarian online/offline, rekomendasi AJAX beserta `only_available`, autentikasi admin, CRUD, penyimpanan vektor embedding dari respons `POST /embed` (termasuk respons tidak valid), tombol sinkron satu buku dan massal, serta aturan re-embedding dan fallback peringatan.

## Catatan pengembangan

- Aset dikelola Vite: `npm run dev` untuk mode pengembangan atau `npm run build` untuk produksi.
- Saat layanan model belum berjalan, seluruh halaman publik dan admin tetap dapat digunakan; peringatan sinkronisasi muncul di panel admin dan log aplikasi.
- Jika layanan model diaktifkan kembali, klik **Sinkronkan** pada buku yang tertunda atau **Sinkronkan N embedding** di daftar buku admin (atau ubah judul/abstrak / tambahkan buku baru) untuk memicu `POST /embed` dan menyimpan vektornya ke database.

## Lisensi

Laravel bersifat open-source di bawah lisensi [MIT](https://opensource.org/licenses/MIT).
