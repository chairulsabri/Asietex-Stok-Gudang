<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Services\StockLedger;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(StockLedger $ledger): void
    {
        $owner = User::create(['name' => 'Pak Hendra', 'email' => 'hendra@tokoatk.test', 'password' => 'password', 'role' => User::ROLE_ADMIN]);
        $staff = collect([
            ['name' => 'Andi', 'email' => 'andi@tokoatk.test'],
            ['name' => 'Budi', 'email' => 'budi@tokoatk.test'],
            ['name' => 'Citra', 'email' => 'citra@tokoatk.test'],
        ])->map(fn ($u) => User::create($u + ['password' => 'password', 'role' => User::ROLE_PETUGAS]));

        // Data master
        $categories = collect(['Kertas', 'Alat Tulis', 'Buku', 'Perekat', 'Perlengkapan Kantor'])
            ->mapWithKeys(fn ($name) => [$name => Category::create(['name' => $name])->id]);
        foreach (['pcs', 'rim', 'box', 'lusin', 'pak', 'roll'] as $name) {
            Unit::create(['name' => $name]);
        }
        $suppliers = ['CV Sinar Kertas', 'PT Alat Tulis Jaya', 'UD Maju Bersama'];
        Supplier::create(['name' => 'CV Sinar Kertas', 'phone' => '0812-1111-2020', 'address' => 'Jl. Merdeka 10']);
        Supplier::create(['name' => 'PT Alat Tulis Jaya', 'phone' => '021-555-0101', 'address' => 'Kawasan Industri Blok C2']);
        Supplier::create(['name' => 'UD Maju Bersama', 'phone' => '0813-2222-3030']);
        // Bukan supplier sungguhan: penanda saldo yang dipindahkan dari Excel, tidak dipakai untuk transaksi baru.
        Supplier::create(['name' => 'Saldo awal dari Excel', 'is_active' => false]);
        Destination::create(['name' => 'Toko depan', 'note' => 'Barang dipajang di toko']);
        Destination::create(['name' => 'Pesanan SDN 3', 'note' => 'Pelanggan tetap']);
        Destination::create(['name' => 'Pesanan Kantor Kelurahan']);

        // [kode, nama, kategori, satuan, stok minimum, stok awal]
        $catalog = [
            ['KRT-A4-70', 'Kertas HVS A4 70gr', 'Kertas', 'rim', 20, 80],
            ['KRT-F4-70', 'Kertas HVS F4 70gr', 'Kertas', 'rim', 15, 40],
            ['PLP-HTM', 'Pulpen Standard Hitam', 'Alat Tulis', 'pak', 10, 30],
            ['PLP-BRU', 'Pulpen Standard Biru', 'Alat Tulis', 'pak', 10, 25],
            ['PNS-2B', 'Pensil 2B', 'Alat Tulis', 'pak', 8, 20],
            ['PHP-KCL', 'Penghapus Kecil', 'Alat Tulis', 'pak', 5, 15],
            ['BKT-38', 'Buku Tulis 38 Lembar', 'Buku', 'pak', 15, 50],
            ['BKT-58', 'Buku Tulis 58 Lembar', 'Buku', 'pak', 10, 30],
            ['SPD-KCL', 'Spidol Whiteboard Hitam', 'Alat Tulis', 'pcs', 24, 60],
            ['LEM-KRT', 'Lem Kertas 35ml', 'Perekat', 'pcs', 24, 48],
            ['STP-10', 'Isi Staples No.10', 'Perlengkapan Kantor', 'box', 10, 30],
            ['MAP-PLS', 'Map Plastik Kancing', 'Perlengkapan Kantor', 'lusin', 5, 12],
            ['AMP-PTH', 'Amplop Putih Panjang', 'Kertas', 'box', 5, 10],
            ['TIP-X', 'Tip-Ex Cair', 'Alat Tulis', 'pcs', 12, 30],
            ['LAK-BNG', 'Lakban Bening 2 inch', 'Perekat', 'roll', 12, 36],
        ];

        $today = Carbon::today();
        $start = $today->copy()->subMonthsNoOverflow(2)->startOfMonth();
        Carbon::setTestNow($start->copy()->setTime(8, 0));
        $items = collect($catalog)->map(function ($row) use ($ledger, $owner, $start, $categories) {
            [$code, $name, $category, $unit, $min, $initial] = $row;
            $item = Item::create(['code' => $code, 'name' => $name, 'category_id' => $categories[$category], 'unit' => $unit, 'min_stock' => $min]);
            $ledger->record(StockMovement::TYPE_IN, $item, [
                'date' => $start->toDateString(), 'quantity' => $initial,
                'supplier' => 'Saldo awal dari Excel', 'note' => 'Pindahan saldo dari catatan Excel',
            ], $owner, (string) Str::uuid());

            return $item;
        });

        $destinations = ['Toko depan', 'Pesanan SDN 3', 'Pesanan Kantor Kelurahan', 'Toko depan', 'Toko depan'];

        // Transaksi harian acak tapi tetap (seed tetap) supaya data contoh selalu sama.
        mt_srand(2026);
        for ($day = $start->copy()->addDay(); $day->lte($today); $day->addDay()) {
            if ($day->isSunday()) {
                continue;
            }

            // Waktu "dicatat" mengikuti hari transaksinya, seperti dipakai sungguhan.
            Carbon::setTestNow($day->copy()->setTime(mt_rand(8, 15), mt_rand(0, 59)));

            foreach ($items->random(4) as $item) {
                $item->refresh();
                $user = $staff->random();
                $qty = mt_rand(1, max(1, intdiv($item->min_stock, 2)));

                if ($item->stock - $qty >= 0) {
                    $ledger->record(StockMovement::TYPE_OUT, $item, [
                        'date' => $day->toDateString(), 'quantity' => $qty,
                        'destination' => $destinations[array_rand($destinations)],
                    ], $user, (string) Str::uuid());
                }

                // Restock bila stok mendekati minimum, kecuali beberapa barang yang sengaja dibiarkan menipis.
                $item->refresh();
                if ($item->stock <= $item->min_stock && ! in_array($item->code, ['PHP-KCL', 'AMP-PTH', 'SPD-KCL'], true)) {
                    $ledger->record(StockMovement::TYPE_IN, $item, [
                        'date' => $day->toDateString(), 'quantity' => $item->min_stock * 3,
                        'supplier' => $suppliers[array_rand($suppliers)], 'note' => 'Faktur '.mt_rand(1000, 9999),
                    ], $user, (string) Str::uuid());
                }
            }
        }

        Carbon::setTestNow();

        // Contoh koreksi: salah ketik jumlah barang masuk.
        $typo = StockMovement::where('type', StockMovement::TYPE_IN)->whereNull('corrects_id')
            ->where('supplier', '!=', 'Saldo awal dari Excel')->orderBy('id')->first();
        if ($typo) {
            $ledger->correct($typo, abs($typo->quantity) - 2, 'Salah hitung, faktur tertulis '.(abs($typo->quantity) - 2), $staff[0], (string) Str::uuid());
        }

        // Contoh stock opname (opname selalu bertanggal hari ini).
        $kertas = Item::where('code', 'KRT-A4-70')->first();
        $ledger->opname([$kertas->id => max(0, $kertas->stock - 1)], (int) StockMovement::max('id'), 'Opname mingguan', $staff[1], (string) Str::uuid());
    }
}
