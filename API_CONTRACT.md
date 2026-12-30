# Kontrak API — Ruang Baca

Dokumen ini menjelaskan dua hal:

1. **Kontrak layanan model semantik (FastAPI)** yang dipanggil aplikasi Laravel lewat HTTP/JSON.
2. **Endpoint internal aplikasi** yang dipakai antarmuka publik (khususnya tombol *Muat rekomendasi lainnya*).

Aplikasi Laravel **tidak** mengimpor atau menjalankan kode Python. Semua komunikasi ke layanan model dilakukan melalui `App\Services\ModelService` dengan `Http::timeout(...)->connectTimeout(...)->acceptJson()->asJson()`.

---

## 1. Konfigurasi koneksi ke layanan model

| Variabel `.env` | Default | Keterangan |
| --- | --- | --- |
| `ML_SERVICE_URL` | `http://127.0.0.1:8001` | Basis URL layanan FastAPI, tanpa garis miring di akhir. |
| `ML_SEARCH_THRESHOLD` | `0.35` | Ambang kemiripan minimum yang dikirim ke `POST /search`. |
| `ML_SERVICE_TIMEOUT` | `5` | Batas waktu total request (detik). Batas waktu koneksi dibatasi maksimal 2 detik. |

Nilai yang sama tersedia lewat `config('services.ml.url')`, `config('services.ml.threshold')`, dan `config('services.ml.timeout')`.

Konvensi umum:

- Semua request mengirim `Accept: application/json` dan `Content-Type: application/json` (`asJson()`), termasuk request `GET` dan `DELETE`.
- Semua response sukses diharapkan berupa objek JSON.
- Aplikasi menganggap panggilan **berhasil** jika status HTTP 2xx, body berupa objek JSON, dan (untuk mutasi) field `status` bernilai `"ok"`.
- Aplikasi **tidak pernah** meneruskan exception layanan ke pengguna. Kegagalan koneksi, timeout, status non-2xx, atau body tidak valid dicatat ke `storage/logs/laravel.log` (`Log::warning`) lalu diterjemahkan menjadi fallback yang tenang (lihat bagian 3).

---

## 2. Endpoint layanan model

### 2.1 `POST /embed`

Membuat atau memperbarui embedding untuk satu buku. **Alur datanya: Laravel mengirim `judul` dan `abstrak` → layanan model menghitung vektor embedding → layanan mengembalikan vektor di field `embedding` → Laravel menyimpannya ke kolom `buku.embedding` (JSON).** Layanan tidak perlu menulis langsung ke database.

**Request body**

```json
{
  "id_buku": 12,
  "judul": "Cara Kerja Memori Manusia",
  "abstrak": "Buku ini mengajak pembaca memahami bagaimana ingatan dibentuk..."
}
```

| Field | Tipe | Wajib | Keterangan |
| --- | --- | --- | --- |
| `id_buku` | integer | ya | Primary key buku di tabel `buku`. |
| `judul` | string | ya | Judul buku (maks. 255 karakter). |
| `abstrak` | string | ya | Abstrak penuh buku. |

**Response 200**

```json
{
  "status": "ok",
  "embedding": [0.0123, -0.0456, 0.0789, "... dst. sesuai dimensi model ..."]
}
```

| Field | Tipe | Wajib | Keterangan |
| --- | --- | --- | --- |
| `status` | string | ya | Harus bernilai `"ok"`. |
| `embedding` | array of number | ya | Vektor embedding hasil model. Tidak boleh kosong; setiap elemen harus angka (boleh dikirim sebagai string numerik, akan dikonversi ke `float`). Panjang/dimensi bebas selama konsisten dengan model (mis. 384 untuk Sentence-BERT). |

**Kapan dipanggil aplikasi**

- `POST /admin/buku` (tambah buku) — selalu dipanggil setelah record tersimpan.
- `PUT /admin/buku/{id_buku}` (ubah buku) — **hanya** jika `judul` atau `abstrak` berubah.
- `POST /admin/buku/{id_buku}/embed` — tombol **Sinkronkan** per buku (mengisi embedding yang tertunda atau membuat ulang embedding yang sudah ada).
- `POST /admin/buku/sinkronkan-embedding` — tombol **Sinkronkan N embedding** di daftar buku admin; memanggil `POST /embed` berurutan untuk semua buku yang `embedding`-nya masih `NULL` dan berhenti pada kegagalan pertama.
- Tidak dipanggil saat hanya `pengarang`, `kategori`, atau `status_ketersediaan` yang berubah.

Jika layanan gagal dihubungi, `status` bukan `"ok"`, atau field `embedding` tidak ada / kosong / berisi nilai non-numerik, aplikasi menganggap embedding tertunda: data buku tetap tersimpan, kolom `embedding` dibiarkan `NULL`, dan admin menerima flash peringatan. Saat `judul`/`abstrak` diubah tetapi embedding gagal dibuat, embedding lama dikosongkan lebih dulu agar tidak menyimpan vektor yang sudah tidak sesuai dengan isi buku.

---

### 2.2 `PATCH /cache/{id_buku}/status`

Menyinkronkan status ketersediaan buku ke cache layanan model (dipakai untuk filter `only_available` pada rekomendasi).

**Request body**

```json
{ "status_ketersediaan": "Tidak Tersedia" }
```

Nilai yang sah: `"Tersedia"` atau `"Tidak Tersedia"`.

**Response 200**

```json
{ "status": "ok" }
```

**Kapan dipanggil aplikasi**

- `PATCH /admin/buku/{id_buku}/status` (tombol cepat ubah status di daftar buku).
- `PUT /admin/buku/{id_buku}` — hanya jika `status_ketersediaan` berubah. Jika judul/abstrak juga berubah, `POST /embed` dan `PATCH /cache/{id_buku}/status` sama-sama dipanggil.

Jika gagal, status di database tetap berubah dan admin menerima flash peringatan bahwa sinkronisasi status cache tertunda.

---

### 2.3 `DELETE /cache/{id_buku}`

Menghapus entri cache/embedding buku di layanan model.

**Request body**: tidak ada (request `DELETE` tetap mengirim `Accept: application/json`).

**Response 200**

```json
{ "status": "ok" }
```

**Kapan dipanggil aplikasi**

- `DELETE /admin/buku/{id_buku}` — record dihapus dari database terlebih dahulu, lalu cache dibersihkan. Jika pembersihan cache gagal, buku tetap terhapus dan admin menerima flash peringatan.

---

### 2.4 `POST /search`

Pencarian semantik berdasarkan daftar kata kunci. Semua kata kunci diperlakukan sebagai syarat **AND**: buku harus relevan dengan setiap elemen `keywords`.

**Request body**

```json
{
  "keywords": ["komputer", "python"],
  "threshold": 0.35
}
```

| Field | Tipe | Keterangan |
| --- | --- | --- |
| `keywords` | array of string | Minimal satu elemen, sudah diproses oleh `KeywordParser` (lihat aturan parsing di bawah). |
| `threshold` | number (0–1) | Diambil dari `config('services.ml.threshold')`. |

**Response 200**

```json
{
  "results": [
    { "id_buku": 5, "score": 0.82 },
    { "id_buku": 1, "score": 0.61 }
  ]
}
```

- `results` wajib berupa array; boleh kosong.
- Setiap elemen memakai `id_buku` (integer) dan `score` (float). Elemen yang tidak memiliki `id_buku` numerik diabaikan; `score` yang tidak numerik dianggap `0.0`.
- Urutan `results` dari layanan **dipertahankan** saat aplikasi mencocokkannya dengan tabel `buku`.
- `id_buku` yang tidak ada di database dilewati. Setiap `id_buku` hanya diambil sekali.

**Aturan parsing kata kunci (`App\Support\KeywordParser`)**

| Input pengguna (`?q=`) | `keywords` yang dikirim | Arti |
| --- | --- | --- |
| `komputer python` | `["komputer python"]` | Satu frasa utuh. |
| `"komputer" "python"` | `["komputer", "python"]` | Dua topik terpisah (AND). |
| `“komputer” “python”` | `["komputer", "python"]` | Tanda kutip tipografis dinormalisasi. |
| `"algoritma" basis data` | `["algoritma", "basis data"]` | Kutip menjadi topik sendiri; potongan tanpa kutip menjadi frasa. |
| `"Komputer" "komputer"` | `["Komputer"]` | Duplikat case-insensitive dibuang, urutan pertama dipertahankan. |
| `""` atau hanya spasi/kutip | `[]` | Ditolak di halaman dengan pesan validasi; layanan tidak dipanggil. |

Input kosong (`?q=` atau spasi saja) dan input lebih dari 500 karakter ditolak sebelum memanggil layanan.

**Penanganan hasil di aplikasi**

- Hasil kosong → empty state *"Belum ada buku yang cocok"*.
- Layanan gagal dihubungi → halaman menampilkan pesan *"Pencarian semantik sedang offline"* beserta tautan ke katalog.
- Pagination dilakukan di aplikasi (8 hasil per halaman) setelah pencocokan `id_buku`.

---

### 2.5 `GET /recommend/{id_buku}`

Mengambil buku-buku lain yang mirip dengan buku `{id_buku}`.

**Query parameter**

| Parameter | Tipe | Default aplikasi | Keterangan |
| --- | --- | --- | --- |
| `only_available` | boolean (`true`/`false`) | `false` | `true` membatasi rekomendasi pada buku berstatus `Tersedia`. |
| `offset` | integer ≥ 0 | `0` | Jumlah hasil awal yang dilewati. |
| `limit` | integer 1–20 | `5` | Jumlah hasil yang diminta. |

Aplikasi selalu mengirim ketiga parameter secara eksplisit, contoh:

```
GET /recommend/12?only_available=false&offset=0&limit=5
```

**Aturan `only_available`**

- Buku yang sedang dilihat berstatus **Tersedia** → `only_available=false`. Rekomendasi boleh menampilkan buku tersedia maupun tidak tersedia.
- Buku yang sedang dilihat berstatus **Tidak Tersedia** → `only_available=true`. Halaman menampilkan banner dan judul *"Rekomendasi buku pengganti yang tersedia"*; aplikasi juga menyaring ulang hasil di sisi Laravel agar hanya buku `Tersedia` yang tampil.

**Response 200**

```json
{
  "results": [
    { "id_buku": 10, "score": 0.78 },
    { "id_buku": 13, "score": 0.64 }
  ],
  "has_more": true
}
```

| Field | Tipe | Keterangan |
| --- | --- | --- |
| `results` | array of `{id_buku, score}` | Urutan dipertahankan; buku yang sedang dilihat selalu dikecualikan di sisi aplikasi. |
| `has_more` | boolean | Menandakan masih ada hasil setelah jendela `offset + limit`. Aplikasi menganggap `has_more` efektif bernilai `false` bila `results` kosong. |

Aplikasi meminta 5 rekomendasi pertama saat halaman detail dirender. Bila `has_more` bernilai `true`, offset berikutnya dihitung dari `offset + jumlah elemen results mentah` yang dikembalikan layanan.

---

## 3. Perilaku saat layanan model tidak tersedia

Semua panggilan berada dalam `try/catch` di `ModelService::send()` dan tidak pernah melempar exception ke controller. Fallback per fitur:

| Fitur | Perilaku saat layanan mati / timeout / 5xx / JSON rusak |
| --- | --- |
| Detail buku `/buku/{id_buku}` | Halaman tetap tampil lengkap (judul, status, abstrak). Bagian rekomendasi menampilkan pesan **"Layanan rekomendasi sedang tidak tersedia saat ini."** |
| Tombol *Muat rekomendasi lainnya* | Endpoint internal membalas HTTP 200 dengan `ok=false`, `service_available=false`, `message="Layanan rekomendasi sedang tidak tersedia saat ini."`; tombol menyembunyikan diri dan pesan tampil di area feedback. |
| Pencarian `/cari?q=...` | Halaman menampilkan pesan **"Pencarian semantik sedang offline"** dan tautan ke katalog; kata kunci yang sudah diparsing tetap ditampilkan. |
| Tambah buku | Data tersimpan di database dengan `embedding = NULL`; flash sukses + flash peringatan bahwa embedding tertunda dan dapat disinkronkan lewat tombol Sinkronkan. |
| Ubah buku | Data tersimpan; jika judul/abstrak berubah, embedding lama dikosongkan (`NULL`) dan admin menerima flash peringatan bahwa sinkronisasi embedding dan/atau status cache tertunda. |
| Tombol Sinkronkan (per buku) | Flash peringatan; embedding buku tidak berubah (tetap `NULL` atau vektor lama). |
| Tombol Sinkronkan N embedding | Proses berhenti pada kegagalan pertama; buku yang sudah berhasil tetap tersimpan embedding-nya; flash peringatan menyebut jumlah yang berhasil dan sisanya yang masih tertunda. |
| Ubah status cepat | Status di database berubah; flash peringatan bahwa sinkronisasi status cache tertunda. |
| Hapus buku | Record terhapus dari database; flash peringatan bahwa pembersihan cache tertunda. |
| Katalog, beranda, login admin | Tidak memanggil layanan model; tetap berjalan normal. |

Setiap kegagalan dicatat sebagai `local.WARNING` di log Laravel dengan konteks metode, path, dan alasan.

---

## 4. Endpoint internal aplikasi: rekomendasi AJAX

Endpoint ini bukan bagian dari layanan FastAPI, melainkan route Laravel untuk tombol **"Muat rekomendasi lainnya"**.

```
GET /buku/{id_buku}/rekomendasi?offset=5&limit=5
Accept: application/json
```

**Validasi**

- `offset`: nullable, integer, min 0, max 100000 (default 0).
- `limit`: nullable, integer, min 1, max 20 (default 5).
- Jika validasi gagal, Laravel membalas HTTP 422 dengan format error JSON standar.

**Response 200 — berhasil**

```json
{
  "ok": true,
  "service_available": true,
  "message": null,
  "html": "<article class=\"flex h-full gap-4 rounded-[3px] border border-line bg-paper p-4\">...</article>",
  "results": [
    {
      "id_buku": 10,
      "judul": "Cara Kerja Memori Manusia",
      "pengarang": "Laras Ayuningtyas",
      "kategori": "Psikologi",
      "status_ketersediaan": "Tersedia",
      "score": 0.78,
      "url": "http://localhost:8000/buku/10"
    }
  ],
  "has_more": true,
  "next_offset": 10
}
```

| Field | Tipe | Keterangan |
| --- | --- | --- |
| `ok` | boolean | `true` bila layanan model berhasil dihubungi dan payload valid. |
| `service_available` | boolean | `false` bila layanan model gagal dihubungi. |
| `message` | string \| null | Pesan untuk pengguna saat gagal. |
| `html` | string | Potongan HTML kartu rekomendasi (partial `partials.recommendation-items`) untuk langsung disisipkan ke daftar. |
| `results` | array | Data mentah hasil yang sudah dicocokkan dengan database dan disaring (`only_available`, tanpa buku saat ini). |
| `has_more` | boolean | Apakah masih ada halaman rekomendasi berikutnya. |
| `next_offset` | integer | Nilai `offset` untuk permintaan berikutnya. |

**Response 200 — layanan model tidak tersedia**

```json
{
  "ok": false,
  "service_available": false,
  "message": "Layanan rekomendasi sedang tidak tersedia saat ini.",
  "html": "",
  "results": [],
  "has_more": false,
  "next_offset": 5
}
```

**Response 404 — buku tidak ditemukan**

```json
{
  "ok": false,
  "service_available": true,
  "message": "Buku tidak ditemukan.",
  "html": "",
  "results": [],
  "has_more": false,
  "next_offset": 0
}
```

Catatan: `has_more` dan `next_offset` dihitung dari jumlah elemen `results` mentah layanan model, bukan dari jumlah kartu yang lolos pencocokan database, sehingga offset tetap sejajar dengan jendela layanan.

---

## 5. Ringkasan pemanggilan dari aplikasi

| Aksi di aplikasi Laravel | Panggilan ke layanan model |
| --- | --- |
| `GET /buku/{id_buku}` | `GET /recommend/{id_buku}?only_available=…&offset=0&limit=5` |
| `GET /buku/{id_buku}/rekomendasi?offset=…&limit=…` | `GET /recommend/{id_buku}?only_available=…&offset=…&limit=…` |
| `GET /cari?q=…` | `POST /search` |
| `POST /admin/buku` | `POST /embed` (vektor dikembalikan lalu disimpan Laravel ke `buku.embedding`) |
| `PUT /admin/buku/{id_buku}` | `POST /embed` hanya jika `judul`/`abstrak` berubah; `PATCH /cache/{id_buku}/status` hanya jika status berubah |
| `POST /admin/buku/{id_buku}/embed` | `POST /embed` (tombol Sinkronkan per buku) |
| `POST /admin/buku/sinkronkan-embedding` | `POST /embed` berurutan untuk setiap buku dengan `embedding = NULL`, berhenti saat gagal |
| `PATCH /admin/buku/{id_buku}/status` | `PATCH /cache/{id_buku}/status` |
| `DELETE /admin/buku/{id_buku}` | `DELETE /cache/{id_buku}` |
