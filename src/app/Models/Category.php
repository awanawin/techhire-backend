<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Category extends Model
{
    protected static function booted(): void
    {
        static::deleting(function ($item) {
            if ($item->pekerjaan()->exists()) {
                throw ValidationException::withMessages(['master' => 'Data sudah digunakan. Nonaktifkan, jangan hapus.']);
            }
        });
    }

    protected $fillable = [
        'name',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function pekerjaan(): HasMany
    {
        return $this->hasMany(Pekerjaan::class, 'category_id');
    }
}
