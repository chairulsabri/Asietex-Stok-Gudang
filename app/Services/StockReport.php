<?php

namespace App\Services;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Laporan dihitung langsung dari ledger, jadi saldo awal sebuah bulan selalu
 * sama dengan saldo akhir bulan sebelumnya (keduanya = jumlah semua transaksi sebelum tanggal 1).
 */
class StockReport
{
    /**
     * Rekap satu bulan untuk semua barang.
     *
     * @return Collection<int, object{item: Item, opening: int, in: int, out: int, adjustment: int, closing: int}>
     */
    public function monthly(Carbon $month, ?int $categoryId = null): Collection
    {
        $start = $month->copy()->startOfMonth()->toDateString();
        $end = $month->copy()->endOfMonth()->toDateString();

        $sums = StockMovement::query()
            ->select('item_id')
            ->selectRaw('SUM(CASE WHEN date < ? THEN quantity ELSE 0 END) AS opening', [$start])
            ->selectRaw("SUM(CASE WHEN date BETWEEN ? AND ? AND type = 'in' THEN quantity ELSE 0 END) AS total_in", [$start, $end])
            ->selectRaw("SUM(CASE WHEN date BETWEEN ? AND ? AND type = 'out' THEN -quantity ELSE 0 END) AS total_out", [$start, $end])
            ->selectRaw("SUM(CASE WHEN date BETWEEN ? AND ? AND type = 'opname' THEN quantity ELSE 0 END) AS adjustment", [$start, $end])
            ->whereDate('date', '<=', $end)
            ->groupBy('item_id')
            ->get()
            ->keyBy('item_id');

        return Item::inCategory($categoryId)->orderBy('code')->get()->map(function (Item $item) use ($sums) {
            $row = $sums->get($item->id);
            $opening = (int) ($row->opening ?? 0);
            $in = (int) ($row->total_in ?? 0);
            $out = (int) ($row->total_out ?? 0);
            $adjustment = (int) ($row->adjustment ?? 0);

            return (object) [
                'item' => $item,
                'opening' => $opening,
                'in' => $in,
                'out' => $out,
                'adjustment' => $adjustment,
                'closing' => $opening + $in - $out + $adjustment,
            ];
        });
    }

    /**
     * Kartu stok satu barang untuk satu bulan: saldo awal, transaksi berurutan dengan saldo berjalan, saldo akhir.
     *
     * @return array{opening: int, rows: Collection<int, StockMovement>, closing: int}
     */
    public function itemCard(Item $item, Carbon $month): array
    {
        $start = $month->copy()->startOfMonth()->toDateString();
        $end = $month->copy()->endOfMonth()->toDateString();

        $opening = (int) $item->movements()->whereDate('date', '<', $start)->sum('quantity');

        $balance = $opening;
        $rows = $item->movements()
            ->with(['user', 'original'])
            ->withCount('corrections')
            ->whereDate('date', '>=', $start)
            ->whereDate('date', '<=', $end)
            ->orderBy('date')->orderBy('id')
            ->get()
            ->each(function (StockMovement $movement) use (&$balance) {
                $balance += $movement->quantity;
                $movement->setAttribute('balance', $balance);
            });

        return ['opening' => $opening, 'rows' => $rows, 'closing' => $balance];
    }

    /** Bulan dari parameter 'YYYY-MM'; bulan berjalan bila kosong atau tidak valid. */
    public static function parseMonth(?string $value): Carbon
    {
        return $value && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value)
            ? Carbon::createFromFormat('Y-m-d', "{$value}-01")->startOfDay()
            : Carbon::today()->startOfMonth();
    }

    /** Bulan-bulan yang punya transaksi, terbaru dulu, untuk pilihan di laporan. */
    public function months(): Collection
    {
        $first = StockMovement::min('date');
        $months = collect();
        $cursor = Carbon::today()->startOfMonth();
        $stop = $first ? Carbon::parse($first)->startOfMonth() : $cursor->copy();

        while ($cursor->gte($stop)) {
            $months->push($cursor->copy());
            $cursor->subMonth();
        }

        return $months;
    }
}
