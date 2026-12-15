<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Data master yang dikelola pemilik: kategori barang, satuan, supplier, dan tujuan barang keluar.
 *
 * Transaksi (ledger) tetap menyimpan nama supplier/tujuan sebagai teks, sebagai catatan apa adanya
 * pada saat itu; ledger tidak boleh diubah. Data master menentukan pilihan apa yang boleh dipakai
 * untuk transaksi baru.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name', 20)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('phone', 30)->nullable();
            $table->string('address', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('note', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('items', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('name')->constrained()->restrictOnDelete();
        });

        // Isi data master dari data yang sudah ada, supaya transaksi lama dan barang lama tetap cocok.
        $now = now();
        $fill = function (string $table, $names) use ($now) {
            $rows = collect($names)->map(fn ($n) => trim((string) $n))->filter()->unique(fn ($n) => mb_strtolower($n))
                ->map(fn ($n) => ['name' => $n, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now])->values()->all();
            if ($rows !== []) {
                DB::table($table)->insert($rows);
            }
        };

        $fill('units', DB::table('items')->distinct()->pluck('unit'));
        $fill('suppliers', DB::table('stock_movements')->whereNotNull('supplier')->distinct()->pluck('supplier'));
        $fill('destinations', DB::table('stock_movements')->whereNotNull('destination')->distinct()->pluck('destination'));
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });

        Schema::dropIfExists('destinations');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('units');
        Schema::dropIfExists('categories');
    }
};
