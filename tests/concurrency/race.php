<?php

/**
 * Uji rebutan stok dengan proses PHP sungguhan yang berjalan bersamaan.
 * Dipanggil oleh race.sh. Bawaan: database SQLite terpisah (database/race.sqlite).
 * Untuk MySQL, set DB_CONNECTION=mysql dan DB_DATABASE ke database uji yang boleh dikosongkan.
 *
 *   php tests/concurrency/race.php setup <stok>
 *   php tests/concurrency/race.php out <idempotency-key>
 *   php tests/concurrency/race.php report
 */

use App\Exceptions\StockException;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\StockLedger;
use Illuminate\Contracts\Console\Kernel;

$database = __DIR__.'/../../database/race.sqlite';
$mysql = getenv('DB_CONNECTION') === 'mysql';

if (! $mysql) {
    putenv('DB_CONNECTION=sqlite');
    putenv("DB_DATABASE={$database}");
}

[$script, $command] = $argv + [null, null];

if ($command === 'setup' && ! $mysql) {
    @unlink($database);
    touch($database);
}

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

switch ($command) {
    case 'setup':
        Illuminate\Support\Facades\Artisan::call($mysql ? 'migrate:fresh' : 'migrate', ['--force' => true]);
        $user = User::create(['name' => 'Penguji', 'email' => 'race@test', 'password' => 'x']);
        $item = Item::create(['code' => 'RACE', 'name' => 'Barang Rebutan', 'unit' => 'pcs', 'min_stock' => 0]);
        app(StockLedger::class)->record('in', $item, ['date' => date('Y-m-d'), 'quantity' => (int) $argv[2], 'supplier' => 'Uji'], $user, 'setup');
        echo "Stok awal: {$item->fresh()->stock}\n";
        break;

    case 'out':
        try {
            [, $created] = app(StockLedger::class)->record('out', Item::first(), ['date' => date('Y-m-d'), 'quantity' => 1, 'destination' => 'Uji'], User::first(), $argv[2]);
            echo $created ? "BERHASIL\n" : "DUPLIKAT (tidak dicatat ulang)\n";
        } catch (StockException) {
            echo "DITOLAK (stok habis)\n";
        }
        break;

    case 'report':
        $item = Item::first();
        $out = StockMovement::where('type', 'out')->count();
        $ledger = (int) StockMovement::sum('quantity');
        echo "Transaksi keluar tercatat: {$out}\nStok akhir: {$item->stock} (jumlah ledger: {$ledger})\n";
        break;
}
