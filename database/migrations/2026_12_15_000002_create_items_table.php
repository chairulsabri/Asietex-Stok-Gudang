<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name');
            $table->string('unit', 20);
            $table->unsignedInteger('min_stock')->default(0);
            // Saldo saat ini. Selalu sama dengan SUM(stock_movements.quantity) barang ini;
            // hanya diubah oleh App\Services\StockLedger di dalam transaksi yang sama.
            $table->integer('stock')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
