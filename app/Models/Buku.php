<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    public const STATUS_TERSEDIA = 'Tersedia';

    public const STATUS_TIDAK_TERSEDIA = 'Tidak Tersedia';

    public const STATUSES = [
        self::STATUS_TERSEDIA,
        self::STATUS_TIDAK_TERSEDIA,
    ];

    protected $table = 'buku';

    protected $primaryKey = 'id_buku';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'judul',
        'pengarang',
        'kategori',
        'abstrak',
        'status_ketersediaan',
    ];

    protected function casts(): array
    {
        return [
            'embedding' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function isAvailable(): bool
    {
        return $this->status_ketersediaan === self::STATUS_TERSEDIA;
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status_ketersediaan', self::STATUS_TERSEDIA);
    }

    public function scopeSearchText(Builder $query, ?string $term): Builder
    {
        if ($term === null || trim($term) === '') {
            return $query;
        }

        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], trim($term)).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('judul', 'like', $like)
                ->orWhere('pengarang', 'like', $like);
        });
    }
}
