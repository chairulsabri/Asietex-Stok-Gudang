<?php

namespace App\Services;

use App\Exceptions\OpnameOutdatedException;
use App\Exceptions\StockException;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Satu-satunya pintu untuk mengubah stok.
 *
 * Aturan yang dijaga di sini:
 *  - Stok tidak pernah minus, di tanggal mana pun (termasuk saat transaksi dicatat dengan tanggal mundur).
 *  - Setiap perubahan stok tercatat sebagai baris ledger baru; items.stock selalu = jumlah ledger.
 *  - Satu idempotency key hanya menghasilkan satu pencatatan (anti dobel klik / kirim ulang).
 *  - Perubahan untuk barang yang sama diproses bergantian (baris barang dikunci dulu).
 */
class StockLedger
{
    /**
     * Catat barang masuk atau keluar.
     *
     * @param  array{date: string, quantity: int, supplier?: ?string, destination?: ?string, note?: ?string}  $data
     * @return array{0: StockMovement, 1: bool} [transaksi, true bila baru dibuat / false bila sudah ada]
     */
    public function record(string $type, Item $item, array $data, User $user, string $key): array
    {
        if (! in_array($type, [StockMovement::TYPE_IN, StockMovement::TYPE_OUT], true)) {
            throw new \InvalidArgumentException("Jenis transaksi tidak dikenal: {$type}");
        }

        $quantity = (int) $data['quantity'];
        $delta = $type === StockMovement::TYPE_IN ? $quantity : -$quantity;

        return $this->write([$item->id], $key, $user, function (array $locked) use ($type, $data, $user, $key, $delta, $quantity) {
            $item = $locked[0];
            $date = Carbon::parse($data['date'])->startOfDay();

            if ($delta < 0) {
                $this->assertNeverNegative($item, $date, $delta, "mengeluarkan {$quantity} {$item->unit}");
            }

            return $this->append($item, [
                'date' => $date,
                'type' => $type,
                'quantity' => $delta,
                'supplier' => $type === StockMovement::TYPE_IN ? ($data['supplier'] ?? null) : null,
                'destination' => $type === StockMovement::TYPE_OUT ? ($data['destination'] ?? null) : null,
                'note' => $data['note'] ?? null,
                'user_id' => $user->id,
                'idempotency_key' => $key,
            ]);
        });
    }

    /**
     * Koreksi transaksi masuk/keluar: buat baris baru sebesar selisih antara jumlah yang benar
     * dan jumlah yang tercatat saat ini. Berlaku pada tanggal transaksi aslinya.
     *
     * @return array{0: StockMovement, 1: bool}
     */
    public function correct(StockMovement $original, int $correctQuantity, string $reason, User $user, string $key): array
    {
        if (! $original->isCorrectable()) {
            throw new StockException('Transaksi ini tidak bisa dikoreksi. Hanya barang masuk/keluar asli yang bisa dikoreksi.');
        }

        return $this->write([$original->item_id], $key, $user, function (array $locked) use ($original, $correctQuantity, $reason, $user, $key) {
            $item = $locked[0];
            $current = $original->effectiveQuantity();

            if ($correctQuantity === $current) {
                throw new StockException("Jumlah yang benar sama dengan yang tercatat ({$current} {$item->unit}). Tidak ada yang perlu dikoreksi.");
            }

            $sign = $original->type === StockMovement::TYPE_IN ? 1 : -1;
            $delta = $sign * ($correctQuantity - $current);

            if ($delta < 0) {
                $this->assertNeverNegative($item, $original->date, $delta, 'melakukan koreksi ini');
            }

            return $this->append($item, [
                'date' => $original->date,
                'type' => $original->type,
                'quantity' => $delta,
                'supplier' => $original->supplier,
                'destination' => $original->destination,
                'note' => "Koreksi dari {$current} menjadi {$correctQuantity} {$item->unit}. Alasan: {$reason}",
                'corrects_id' => $original->id,
                'user_id' => $user->id,
                'idempotency_key' => $key,
            ]);
        });
    }

    /**
     * Stock opname: hasil hitung fisik per barang. Untuk tiap barang dibuat baris penyesuaian sebesar
     * selisihnya (juga bila selisihnya 0, sebagai bukti barang sudah dicek). Bertanggal hari ini.
     *
     * $since = id transaksi terakhir saat halaman opname dibuka. Bila sejak itu ada transaksi untuk barang
     * yang dihitung, hasil hitung fisiknya tidak lagi bisa dibandingkan dengan stok sistem, jadi ditolak.
     *
     * @param  array<int, int>  $counts  item_id => jumlah fisik
     * @return array{0: list<StockMovement>, 1: bool}
     */
    public function opname(array $counts, int $since, ?string $note, User $user, string $key): array
    {
        ksort($counts); // urutan penguncian tetap, menghindari deadlock di MySQL
        $firstKey = $key.':'.array_key_first($counts);

        return $this->write(array_keys($counts), $firstKey, $user, function (array $locked) use ($counts, $since, $note, $user, $key) {
            $changed = StockMovement::whereIn('item_id', array_keys($counts))->where('id', '>', $since)
                ->distinct()->pluck('item_id')->sort()->values()->all();

            if ($changed !== []) {
                $names = collect($locked)->whereIn('id', $changed)->pluck('name')->join(', ');

                throw new OpnameOutdatedException(
                    "Ada transaksi baru untuk {$names} setelah halaman opname dibuka, jadi stok sistemnya sudah berubah. "
                    .'Hitung ulang barang tersebut, lalu simpan lagi. Hasil hitung barang lain tidak hilang.',
                    $changed
                );
            }

            $movements = [];

            foreach ($locked as $item) {
                $itemId = $item->id;
                $physical = (int) $counts[$itemId];
                $delta = $physical - $item->stock;

                $movements[] = $this->append($item, [
                    'date' => Carbon::today(),
                    'type' => StockMovement::TYPE_OPNAME,
                    'quantity' => $delta,
                    'note' => trim("Hitung fisik {$physical}, tercatat di sistem {$item->stock}. ".($note ?? '')),
                    'user_id' => $user->id,
                    'idempotency_key' => "{$key}:{$itemId}",
                ]);
            }

            return $movements;
        }, fn () => StockMovement::where('idempotency_key', 'like', "{$key}:%")->orderBy('id')->get()->all());
    }

    /**
     * Stok awal untuk barang yang baru didaftarkan (dicatat sebagai opname).
     */
    public function openingBalance(Item $item, int $quantity, User $user): StockMovement
    {
        return DB::transaction(function () use ($item, $quantity, $user) {
            $item = $this->lockItem($item->id);

            return $this->append($item, [
                'date' => Carbon::today(),
                'type' => StockMovement::TYPE_OPNAME,
                'quantity' => $quantity,
                'note' => 'Stok awal saat barang didaftarkan.',
                'user_id' => $user->id,
                'idempotency_key' => 'opening:'.$item->id,
            ]);
        });
    }

    /**
     * Jalankan penulisan secara idempoten: bila key sudah pernah dipakai, kembalikan hasil lamanya.
     *
     * @return array{0: mixed, 1: bool}
     */
    private function write(array $itemIds, string $key, User $user, callable $callback, ?callable $existing = null): array
    {
        $existing ??= fn () => StockMovement::where('idempotency_key', $key)->first();

        try {
            return DB::transaction(function () use ($itemIds, $key, $user, $callback, $existing) {
                // Kunci dulu, baru cek key: permintaan kedua dengan key sama menunggu yang pertama
                // selesai, lalu melihat hasilnya dan tidak mencatat ulang.
                $locked = array_map(fn (int $id) => $this->lockItem($id), $itemIds);

                if (StockMovement::where('idempotency_key', $key)->exists()) {
                    return [$this->ownedBy($existing(), $user), false];
                }

                return [$callback($locked), true];
            });
        } catch (UniqueConstraintViolationException) {
            // Dua permintaan dengan key sama lolos pengecekan bersamaan; yang kalah memakai hasil yang menang.
            return [$this->ownedBy($existing(), $user), false];
        }
    }

    private function ownedBy(mixed $result, User $user): mixed
    {
        $first = is_array($result) ? ($result[0] ?? null) : $result;

        if ($first && $first->user_id !== $user->id) {
            throw new StockException('Formulir tidak valid. Muat ulang halaman lalu coba lagi.');
        }

        return $result;
    }

    /**
     * Kunci baris barang sampai transaksi selesai. Diawali UPDATE agar bekerja di MySQL (row lock)
     * maupun SQLite (UPDATE langsung mengambil kunci tulis database).
     */
    private function lockItem(int $itemId): Item
    {
        DB::table('items')->where('id', $itemId)->update(['stock' => DB::raw('stock')]);

        return Item::whereKey($itemId)->lockForUpdate()->firstOrFail();
    }

    /**
     * Pastikan menambahkan $delta (negatif) di akhir tanggal $date tidak membuat saldo minus
     * pada tanggal itu maupun setelahnya.
     */
    private function assertNeverNegative(Item $item, Carbon $date, int $delta, string $action): void
    {
        $day = $date->toDateString();

        $balance = (int) $item->movements()->whereDate('date', '<=', $day)->sum('quantity');

        if ($balance + $delta < 0) {
            throw new StockException(sprintf(
                'Stok %s pada %s hanya %s %s, tidak cukup untuk %s.',
                $item->name, $date->translatedFormat('d F Y'), number_format($balance, 0, ',', '.'), $item->unit, $action
            ));
        }

        $later = $item->movements()
            ->whereDate('date', '>', $day)
            ->orderBy('date')->orderBy('id')
            ->get(['date', 'quantity']);

        foreach ($later as $movement) {
            $balance += $movement->quantity;

            if ($balance + $delta < 0) {
                throw new StockException(sprintf(
                    'Stok %s cukup pada %s, tetapi transaksi ini akan membuat saldo pada %s menjadi minus (%s %s), '
                    .'karena sudah ada barang keluar tercatat setelah tanggal tersebut.',
                    $item->name, $date->translatedFormat('d F Y'), $movement->date->translatedFormat('d F Y'),
                    number_format($balance + $delta, 0, ',', '.'), $item->unit
                ));
            }
        }
    }

    private function append(Item $item, array $attributes): StockMovement
    {
        $movement = $item->movements()->create($attributes);

        DB::table('items')->where('id', $item->id)->update([
            'stock' => DB::raw('stock + '.(int) $attributes['quantity']),
            'updated_at' => now(),
        ]);

        $item->stock += $attributes['quantity'];

        return $movement;
    }
}
