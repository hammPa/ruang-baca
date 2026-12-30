<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BookRequest;
use App\Models\Buku;
use App\Services\ModelService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $requestedCategory = trim((string) $request->query('kategori', ''));
        $requestedStatus = trim((string) $request->query('status', ''));

        $categories = $this->categories();
        $category = $categories->contains($requestedCategory) ? $requestedCategory : null;
        $status = in_array($requestedStatus, Buku::STATUSES, true) ? $requestedStatus : null;

        $books = Buku::query()
            ->searchText($search)
            ->when($category, fn ($query) => $query->where('kategori', $category))
            ->when($status, fn ($query) => $query->where('status_ketersediaan', $status))
            ->orderByDesc('created_at')
            ->orderByDesc('id_buku')
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'total' => Buku::query()->count(),
            'available' => Buku::query()->available()->count(),
            'embedded' => Buku::query()->whereNotNull('embedding')->count(),
        ];

        return view('admin.books.index', [
            'books' => $books,
            'categories' => $categories,
            'search' => $search,
            'activeCategory' => $category,
            'activeStatus' => $status,
            'summary' => $summary,
        ]);
    }

    public function create(): View
    {
        return view('admin.books.create', [
            'book' => new Buku([
                'status_ketersediaan' => Buku::STATUS_TERSEDIA,
            ]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(BookRequest $request, ModelService $modelService): RedirectResponse
    {
        $book = Buku::query()->create($request->validated());

        $embedded = $this->syncBookEmbedding($book, $modelService);

        $redirect = redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan ke koleksi.');

        if (! $embedded) {
            $redirect->with(
                'warning',
                'Embedding buku tertunda karena layanan model tidak aktif atau responsnya tidak valid. Data buku tetap tersimpan di database; setelah layanan aktif, klik "Sinkronkan" pada daftar buku untuk membuat embedding.',
            );
        }

        return $redirect;
    }

    public function edit(string $idBuku): View|Response
    {
        $book = $this->findBook($idBuku);

        if (! $book) {
            return response()->view('errors.404', [
                'title' => 'Buku tidak ditemukan',
                'message' => 'Data buku yang ingin Anda ubah tidak ada dalam koleksi.',
            ], 404);
        }

        return view('admin.books.edit', [
            'book' => $book,
            'categories' => $this->categories(),
        ]);
    }

    public function update(BookRequest $request, string $idBuku, ModelService $modelService): RedirectResponse|Response
    {
        $book = $this->findBook($idBuku);

        if (! $book) {
            return response()->view('errors.404', [
                'title' => 'Buku tidak ditemukan',
                'message' => 'Data buku yang ingin Anda ubah tidak ada dalam koleksi.',
            ], 404);
        }

        $book->fill($request->validated());

        // Tentukan pemicu sebelum save(), karena isDirty() membaca perubahan terhadap nilai asli.
        $contentChanged = $book->isDirty(['judul', 'abstrak']);
        $statusChanged = $book->isDirty('status_ketersediaan');

        if ($contentChanged) {
            // Embedding lama tidak lagi mewakili isi buku yang baru.
            $book->embedding = null;
        }

        $book->save();

        $syncWarnings = [];

        if ($contentChanged) {
            $embedded = $this->syncBookEmbedding($book, $modelService);

            if (! $embedded) {
                $syncWarnings[] = 'embedding';
            }
        }

        if ($statusChanged) {
            $statusSynced = $modelService->updateStatus($book->id_buku, $book->status_ketersediaan);

            if (! $statusSynced) {
                $syncWarnings[] = 'status cache';
            }
        }

        $redirect = redirect()
            ->route('admin.books.edit', $book->id_buku);

        if (! $book->wasChanged()) {
            $redirect->with('success', 'Tidak ada perubahan pada data buku.');
        } elseif (! $contentChanged && ! $statusChanged) {
            $redirect->with(
                'success',
                'Perubahan tersimpan. Embedding tidak perlu diperbarui karena judul dan abstrak tidak berubah.',
            );
        } else {
            $redirect->with('success', 'Perubahan buku berhasil disimpan.');
        }

        if ($syncWarnings !== []) {
            $redirect->with(
                'warning',
                'Perubahan tersimpan di database, tetapi sinkronisasi '.implode(' dan ', $syncWarnings).' tertunda karena layanan model tidak aktif.',
            );
        }

        return $redirect;
    }

    /**
     * Tombol "Sinkronkan" per buku: minta ulang vektor embedding lalu simpan ke database.
     */
    public function syncEmbedding(string $idBuku, ModelService $modelService): RedirectResponse|Response
    {
        $book = $this->findBook($idBuku);

        if (! $book) {
            return response()->view('errors.404', [
                'title' => 'Buku tidak ditemukan',
                'message' => 'Data buku yang ingin Anda sinkronkan embedding-nya tidak ada dalam koleksi.',
            ], 404);
        }

        if ($this->syncBookEmbedding($book, $modelService)) {
            return back()->with(
                'success',
                "Embedding buku \"{$book->judul}\" berhasil dibuat dan disimpan.",
            );
        }

        return back()->with(
            'warning',
            "Embedding buku \"{$book->judul}\" tetap tertunda karena layanan model tidak aktif atau responsnya tidak valid. Coba lagi saat layanan tersedia.",
        );
    }

    /**
     * Tombol "Sinkronkan N embedding": proses semua buku yang embedding-nya masih NULL.
     * Berhenti pada kegagalan pertama agar tidak menunggu timeout berulang kali saat layanan mati.
     */
    public function syncPendingEmbeddings(ModelService $modelService): RedirectResponse
    {
        $pendingBooks = Buku::query()
            ->whereNull('embedding')
            ->orderBy('id_buku')
            ->get();

        if ($pendingBooks->isEmpty()) {
            return redirect()
                ->route('admin.books.index')
                ->with('info', 'Semua buku sudah memiliki embedding; tidak ada yang perlu disinkronkan.');
        }

        $total = $pendingBooks->count();
        $synced = 0;

        foreach ($pendingBooks as $book) {
            if (! $this->syncBookEmbedding($book, $modelService)) {
                break;
            }

            $synced++;
        }

        if ($synced === $total) {
            return redirect()
                ->route('admin.books.index')
                ->with('success', "{$synced} embedding berhasil dibuat dan disimpan.");
        }

        $remaining = $total - $synced;
        $reason = 'layanan model tidak aktif atau responsnya tidak valid';
        $suffix = "{$remaining} buku masih menunggu sinkronisasi; coba lagi saat layanan tersedia.";

        $message = $synced > 0
            ? "{$synced} embedding berhasil dibuat dan disimpan, tetapi sinkronisasi berhenti karena {$reason}. {$suffix}"
            : "Sinkronisasi embedding berhenti karena {$reason}. {$suffix}";

        return redirect()
            ->route('admin.books.index')
            ->with('warning', $message);
    }

    public function updateStatus(string $idBuku, ModelService $modelService): RedirectResponse|Response
    {
        $book = $this->findBook($idBuku);

        if (! $book) {
            return response()->view('errors.404', [
                'title' => 'Buku tidak ditemukan',
                'message' => 'Data buku yang ingin Anda ubah statusnya tidak ada dalam koleksi.',
            ], 404);
        }

        $newStatus = $book->isAvailable()
            ? Buku::STATUS_TIDAK_TERSEDIA
            : Buku::STATUS_TERSEDIA;

        $book->status_ketersediaan = $newStatus;
        $book->save();

        $synced = $modelService->updateStatus($book->id_buku, $newStatus);

        $redirect = back()
            ->with('success', "Status buku diubah menjadi \"{$newStatus}\".");

        if (! $synced) {
            $redirect->with(
                'warning',
                'Sinkronisasi status cache tertunda karena layanan model tidak aktif. Perubahan status tetap tersimpan di database.',
            );
        }

        return $redirect;
    }

    public function destroy(string $idBuku, ModelService $modelService): RedirectResponse|Response
    {
        $book = $this->findBook($idBuku);

        if (! $book) {
            return response()->view('errors.404', [
                'title' => 'Buku tidak ditemukan',
                'message' => 'Data buku yang ingin Anda hapus tidak ada dalam koleksi.',
            ], 404);
        }

        $deletedId = $book->id_buku;
        $book->delete();

        $cacheDeleted = $modelService->deleteCache($deletedId);

        $redirect = redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus dari koleksi.');

        if (! $cacheDeleted) {
            $redirect->with(
                'warning',
                'Buku telah dihapus dari database, tetapi pembersihan cache layanan model tertunda karena layanan model tidak aktif.',
            );
        }

        return $redirect;
    }

    /**
     * Mengirim judul dan abstrak ke layanan model, lalu menyimpan vektor yang
     * dikembalikan layanan ke kolom `embedding` milik buku.
     */
    private function syncBookEmbedding(Buku $book, ModelService $modelService): bool
    {
        $result = $modelService->embed($book->id_buku, $book->judul, $book->abstrak);

        if (! $result->ok || $result->embedding === null) {
            return false;
        }

        $book->forceFill(['embedding' => $result->embedding])->saveQuietly();

        return true;
    }

    private function findBook(string $idBuku): ?Buku
    {
        return ctype_digit($idBuku) ? Buku::query()->find((int) $idBuku) : null;
    }

    /**
     * @return Collection<int, string>
     */
    private function categories()
    {
        return Buku::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');
    }
}
