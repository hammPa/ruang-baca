<?php

namespace Tests\Unit;

use App\Models\Buku;
use App\Support\BookCoverStyle;
use PHPUnit\Framework\TestCase;

class BookCoverStyleTest extends TestCase
{
    public function test_gaya_sampul_deterministik_untuk_buku_yang_sama(): void
    {
        $book = new Buku(['judul' => 'Buku Uji', 'kategori' => 'Psikologi']);
        $book->id_buku = 7;

        $first = BookCoverStyle::for($book);
        $second = BookCoverStyle::for($book);

        $this->assertSame($first, $second);
        $this->assertSame('RB·007', $first['number']);
        $this->assertContains($first['palette'], ['plum', 'slate', 'sand']);
        $this->assertContains($first['variant'], ['v0', 'v1', 'v2']);
    }

    public function test_kategori_tidak_dikenal_memakai_palet_bawaan(): void
    {
        $book = new Buku(['judul' => 'Buku Uji', 'kategori' => 'Sejarah Umum']);
        $book->id_buku = 42;

        $style = BookCoverStyle::for($book);

        $this->assertSame('RB·042', $style['number']);
        $this->assertArrayHasKey('bg', $style);
        $this->assertMatchesRegularExpression('/^#[0-9A-F]{6}$/', $style['bg']);
    }

    public function test_kategori_berbeda_memakai_kelompok_palet_masing_masing(): void
    {
        $book = new Buku(['judul' => 'Buku Uji', 'kategori' => 'Pemrograman']);
        $book->id_buku = 3;

        $style = BookCoverStyle::for($book);

        $this->assertContains($style['palette'], ['slate', 'forest', 'plum']);
    }
}
