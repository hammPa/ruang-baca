<?php

namespace Tests\Unit;

use App\Support\KeywordParser;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class KeywordParserTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: array<int, string>}>
     */
    public static function inputs(): array
    {
        return [
            'tanpa kutip menjadi satu frasa' => ['komputer python', ['komputer python']],
            'dua topik dalam kutip' => ['"komputer" "python"', ['komputer', 'python']],
            'kutip tipografis dinormalisasi' => ['“komputer” “python”', ['komputer', 'python']],
            'gabungan kutip dan teks bebas' => ['"algoritma" basis data', ['algoritma', 'basis data']],
            'teks bebas lalu kutip' => ['cara kerja "memori manusia"', ['cara kerja', 'memori manusia']],
            'kutip berisi beberapa kata' => ['"basis data relasional" "kecerdasan buatan"', ['basis data relasional', 'kecerdasan buatan']],
            'duplikat case-insensitive dibuang' => ['"Komputer" "komputer" "PYTHON"', ['Komputer', 'PYTHON']],
            'spasi berlebih dirapikan' => ["  cara   kerja \n memori  ", ['cara kerja memori']],
            'kutip kosong dilewati' => ['"" "python"', ['python']],
            'kutip tanpa penutup dianggap frasa' => ['"komputer python', ['komputer python']],
            'hanya spasi' => ['   ', []],
            'hanya kutip' => ['""', []],
            'string kosong' => ['', []],
        ];
    }

    /**
     * @param  array<int, string>  $expected
     */
    #[DataProvider('inputs')]
    public function test_parse_menghasilkan_daftar_kata_kunci_yang_benar(string $input, array $expected): void
    {
        $this->assertSame($expected, (new KeywordParser)->parse($input));
    }
}
