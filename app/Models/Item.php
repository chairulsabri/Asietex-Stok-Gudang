<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    // `stock` sengaja tidak fillable: hanya StockLedger yang boleh mengubahnya.
    protected $fillable = ['code', 'name', 'category_id', 'unit', 'min_stock'];

    protected function casts(): array
    {
        return [
            'min_stock' => 'integer',
            'stock' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /** Stok sudah mencapai atau di bawah batas minimum: saatnya pesan ulang. */
    public function isLow(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function scopeLow(Builder $query): void
    {
        $query->whereColumn('stock', '<=', 'min_stock');
    }

    /** Cari berdasarkan sebagian kode atau nama barang. Kata kunci kosong tidak menyaring apa pun. */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term !== '') {
            $query->where(fn (Builder $q) => $q->where('code', 'like', "%{$term}%")->orWhere('name', 'like', "%{$term}%"));
        }
    }

    public function scopeInCategory(Builder $query, ?int $categoryId): void
    {
        $query->when($categoryId, fn (Builder $q) => $q->where('category_id', $categoryId));
    }

    public function label(): string
    {
        return "{$this->code} — {$this->name}";
    }
}
