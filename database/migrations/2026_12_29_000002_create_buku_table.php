<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Koleksi buku. Kolom embedding diisi oleh layanan model melalui kontrak HTTP.
     */
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->increments('id_buku');
            $table->string('judul', 255);
            $table->string('pengarang', 255);
            $table->string('kategori', 100)->index();
            $table->text('abstrak');
            $table->enum('status_ketersediaan', ['Tersedia', 'Tidak Tersedia'])
                ->default('Tersedia')
                ->index();
            $table->json('embedding')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
