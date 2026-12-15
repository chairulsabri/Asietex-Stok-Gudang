<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use LogicException;

/**
 * Satu baris ledger stok. Sekali tersimpan tidak bisa diubah atau dihapus
 * (dijaga di sini dan oleh trigger database); kesalahan diperbaiki dengan
 * baris koreksi baru yang menunjuk ke baris aslinya lewat `corrects_id`.
 */
class StockMovement extends Model
{
    public const TYPE_IN = 'in';

    public const TYPE_OUT = 'out';

    public const TYPE_OPNAME = 'opname';

    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Transaksi stok tidak boleh diubah.'));
        static::deleting(fn () => throw new LogicException('Transaksi stok tidak boleh dihapus.'));
    }

    /** Disimpan sebagai 'Y-m-d' murni agar perbandingan tanggal di SQL konsisten di semua database. */
    protected function date(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value === null ? null : Carbon::parse($value)->startOfDay(),
            set: fn ($value) => Carbon::parse($value)->toDateString(),
        );
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function original(): BelongsTo
    {
        return $this->belongsTo(self::class, 'corrects_id');
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(self::class, 'corrects_id');
    }

    public function isCorrection(): bool
    {
        return $this->corrects_id !== null;
    }

    /** Hanya barang masuk/keluar asli (bukan koreksi, bukan opname) yang bisa dikoreksi. */
    public function isCorrectable(): bool
    {
        return ! $this->isCorrection() && in_array($this->type, [self::TYPE_IN, self::TYPE_OUT], true);
    }

    /**
     * Jumlah (positif) transaksi ini setelah memperhitungkan semua koreksinya.
     */
    public function effectiveQuantity(): int
    {
        $total = $this->quantity + (int) $this->corrections()->sum('quantity');

        return abs($total);
    }

    public function typeLabel(): string
    {
        $label = match ($this->type) {
            self::TYPE_IN => 'Masuk',
            self::TYPE_OUT => 'Keluar',
            self::TYPE_OPNAME => 'Opname',
        };

        return $this->isCorrection() ? "Koreksi {$label}" : $label;
    }

    public function partyLabel(): ?string
    {
        return $this->type === self::TYPE_IN ? $this->supplier : $this->destination;
    }
}
