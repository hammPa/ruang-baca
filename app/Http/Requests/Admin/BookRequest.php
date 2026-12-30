<?php

namespace App\Http\Requests\Admin;

use App\Models\Buku;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'pengarang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'status_ketersediaan' => ['required', 'string', Rule::in(Buku::STATUSES)],
            'abstrak' => ['required', 'string', 'max:20000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul buku wajib diisi.',
            'judul.max' => 'Judul buku maksimal 255 karakter.',
            'pengarang.required' => 'Nama pengarang wajib diisi.',
            'pengarang.max' => 'Nama pengarang maksimal 255 karakter.',
            'kategori.required' => 'Kategori wajib diisi.',
            'kategori.max' => 'Kategori maksimal 100 karakter.',
            'status_ketersediaan.required' => 'Status ketersediaan wajib dipilih.',
            'status_ketersediaan.in' => 'Status ketersediaan harus "Tersedia" atau "Tidak Tersedia".',
            'abstrak.required' => 'Abstrak wajib diisi.',
            'abstrak.max' => 'Abstrak maksimal 20.000 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'judul' => 'judul buku',
            'pengarang' => 'pengarang',
            'kategori' => 'kategori',
            'status_ketersediaan' => 'status ketersediaan',
            'abstrak' => 'abstrak',
        ];
    }
}
