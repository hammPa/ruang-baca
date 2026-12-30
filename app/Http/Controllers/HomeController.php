<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $latest = Buku::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id_buku')
            ->limit(8)
            ->get();

        $heroBooks = $this->heroSelection($latest);

        $preview = $this->curatedPreview();

        $stats = [
            'total' => Buku::query()->count(),
            'available' => Buku::query()->available()->count(),
            'categories' => Buku::query()->distinct()->count('kategori'),
        ];

        return view('home', [
            'heroBooks' => $heroBooks,
            'preview' => $preview,
            'stats' => $stats,
        ]);
    }

    /**
     * Tiga sampul di hero diambil dari kategori berbeda agar komposisi rak beragam.
     *
     * @param  Collection<int, Buku>  $latest
     * @return Collection<int, Buku>
     */
    private function heroSelection(Collection $latest): Collection
    {
        $columns = ['id_buku', 'judul', 'pengarang', 'kategori', 'status_ketersediaan'];

        $available = Buku::query()
            ->available()
            ->orderByDesc('created_at')
            ->orderByDesc('id_buku')
            ->get($columns);

        $selected = $available->unique('kategori')->take(3)->values();

        if ($selected->count() < 3) {
            $selected = $selected
                ->concat($available->whereNotIn('id_buku', $selected->pluck('id_buku'))->take(3 - $selected->count()))
                ->values();
        }

        if ($selected->count() < 3) {
            $selected = $selected
                ->concat($latest->whereNotIn('id_buku', $selected->pluck('id_buku'))->take(3 - $selected->count()))
                ->values();
        }

        return $selected;
    }

    /**
     * Dua judul terbaru dari setiap kategori, lalu diurutkan kembali berdasarkan waktu unggah.
     *
     * @return Collection<int, Buku>
     */
    private function curatedPreview(): Collection
    {
        $categories = Buku::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $books = collect();

        foreach ($categories as $category) {
            $books = $books->concat(
                Buku::query()
                    ->where('kategori', $category)
                    ->orderByDesc('created_at')
                    ->orderByDesc('id_buku')
                    ->limit(2)
                    ->get()
            );
        }

        return $books
            ->sortByDesc(fn (Buku $book) => sprintf(
                '%020d-%020d',
                $book->created_at?->timestamp ?? 0,
                $book->id_buku,
            ))
            ->take(8)
            ->values();
    }
}
