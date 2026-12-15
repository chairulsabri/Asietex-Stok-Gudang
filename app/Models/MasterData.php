<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Dasar data master yang dikelola pemilik (kategori, satuan, supplier, tujuan).
 * Data yang sudah dipakai tidak dihapus, tetapi dinonaktifkan: tidak muncul lagi sebagai pilihan baru.
 */
abstract class MasterData extends Model
{
    protected $attributes = ['is_active' => true];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Pilihan untuk formulir: yang aktif, ditambah nilai yang sedang dipakai (walau sudah nonaktif)
     * supaya data lama tetap bisa disimpan tanpa harus diganti.
     */
    public static function options(?string $current = null): \Illuminate\Support\Collection
    {
        return static::query()
            ->where(fn (Builder $q) => $q->where('is_active', true)->when($current !== null, fn ($q) => $q->orWhere('name', $current)))
            ->orderBy('name')
            ->get();
    }
}
