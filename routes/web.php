<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('katalog.index');
Route::get('/cari', SearchController::class)->name('search');
Route::get('/buku/{id_buku}', [BookController::class, 'show'])->name('buku.show');
Route::get('/buku/{id_buku}/rekomendasi', [BookController::class, 'recommendations'])->name('buku.recommendations');

/*
|--------------------------------------------------------------------------
| Rute Admin (Pustakawan)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.attempt');

    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::redirect('/', '/admin/buku')->name('home');

        Route::get('/buku', [AdminBookController::class, 'index'])->name('books.index');
        Route::get('/buku/create', [AdminBookController::class, 'create'])->name('books.create');
        Route::post('/buku', [AdminBookController::class, 'store'])->name('books.store');
        Route::post('/buku/sinkronkan-embedding', [AdminBookController::class, 'syncPendingEmbeddings'])->name('books.embed-pending');
        Route::post('/buku/{id_buku}/embed', [AdminBookController::class, 'syncEmbedding'])->name('books.embed');
        Route::get('/buku/{id_buku}/edit', [AdminBookController::class, 'edit'])->name('books.edit');
        Route::put('/buku/{id_buku}', [AdminBookController::class, 'update'])->name('books.update');
        Route::patch('/buku/{id_buku}/status', [AdminBookController::class, 'updateStatus'])->name('books.status');
        Route::delete('/buku/{id_buku}', [AdminBookController::class, 'destroy'])->name('books.destroy');
    });
});
