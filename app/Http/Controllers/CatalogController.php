<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Buku::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $requestedCategory = trim((string) $request->query('kategori', ''));
        $category = $categories->contains($requestedCategory) ? $requestedCategory : null;

        $sort = (string) $request->query('urutan', 'terbaru');
        if (! in_array($sort, ['terbaru', 'judul_az', 'judul_za'], true)) {
            $sort = 'terbaru';
        }

        $books = Buku::query()
            ->when($category, fn ($query) => $query->where('kategori', $category))
            ->when($sort === 'judul_az', fn ($query) => $query->orderBy('judul'))
            ->when($sort === 'judul_za', fn ($query) => $query->orderByDesc('judul'))
            ->when($sort === 'terbaru', fn ($query) => $query->orderByDesc('created_at')->orderByDesc('id_buku'))
            ->paginate(12)
            ->withQueryString();

        return view('katalog', [
            'books' => $books,
            'categories' => $categories,
            'activeCategory' => $category,
            'activeSort' => $sort,
        ]);
    }
}
