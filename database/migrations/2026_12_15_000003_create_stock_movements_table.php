<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->date('date');
            // in = barang masuk, out = barang keluar, opname = penyesuaian hasil hitung fisik
            $table->string('type', 10);
            // Bertanda: positif menambah stok, negatif mengurangi stok.
            $table->integer('quantity');
            $table->string('supplier')->nullable();
            $table->string('destination')->nullable();
            $table->text('note')->nullable();
            // Diisi bila baris ini adalah koreksi atas transaksi lain.
            $table->foreignId('corrects_id')->nullable()->constrained('stock_movements')->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            // Kunci unik per pengiriman form: mencegah transaksi dobel saat tombol Simpan ditekan berkali-kali.
            $table->string('idempotency_key', 100)->unique();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['item_id', 'date', 'id']);
            $table->index(['date', 'type']);
        });

        // Ledger tidak boleh diubah atau dihapus, bahkan lewat query langsung.
        $message = 'Transaksi stok tidak boleh diubah atau dihapus. Gunakan transaksi koreksi.';

        match (DB::getDriverName()) {
            'sqlite' => $this->sqliteTriggers($message),
            'mysql', 'mariadb' => $this->mysqlTriggers($message),
            default => null,
        };
    }

    private function sqliteTriggers(string $message): void
    {
        foreach (['UPDATE', 'DELETE'] as $event) {
            DB::unprepared("CREATE TRIGGER stock_movements_no_".strtolower($event)."
                BEFORE {$event} ON stock_movements
                BEGIN SELECT RAISE(ABORT, '{$message}'); END");
        }
    }

    private function mysqlTriggers(string $message): void
    {
        foreach (['UPDATE', 'DELETE'] as $event) {
            DB::unprepared("CREATE TRIGGER stock_movements_no_".strtolower($event)."
                BEFORE {$event} ON stock_movements FOR EACH ROW
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = '{$message}'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
