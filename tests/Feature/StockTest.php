<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Services\StockLedger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class StockTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;

    private Item $item;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-15 10:00:00');

        $this->petugas = User::factory()->create(['name' => 'Andi', 'role' => User::ROLE_PETUGAS]);

        // Data master yang dipakai di test.
        foreach (['pcs', 'rim', 'pak'] as $unit) {
            Unit::create(['name' => $unit]);
        }
        foreach (['CV Sinar', 'UD Maju'] as $name) {
            Supplier::create(['name' => $name]);
        }
        foreach (['Toko depan', 'Toko', 'X'] as $name) {
            Destination::create(['name' => $name]);
        }
        $this->item = Item::create(['code' => 'KRT-A4', 'name' => 'Kertas A4', 'unit' => 'rim', 'min_stock' => 5]);
    }

    private function masuk(int $qty, string $date = '2026-12-01', ?string $key = null)
    {
        return $this->actingAs($this->petugas)->post('/transaksi/masuk', [
            'idempotency_key' => $key ?? (string) Str::uuid(),
            'item_id' => $this->item->id, 'date' => $date, 'quantity' => $qty, 'supplier' => 'CV Sinar',
        ]);
    }

    private function keluar(int $qty, string $date = '2026-12-10', ?string $key = null)
    {
        return $this->actingAs($this->petugas)->post('/transaksi/keluar', [
            'idempotency_key' => $key ?? (string) Str::uuid(),
            'item_id' => $this->item->id, 'date' => $date, 'quantity' => $qty, 'destination' => 'Toko depan',
        ]);
    }

    /** Posisi ledger saat halaman opname dibuka. */
    private function since(): int
    {
        return (int) StockMovement::max('id');
    }

    private function stock(): int
    {
        return $this->item->fresh()->stock;
    }

    // 1. Stok tidak pernah minus & stok menipis terlihat

    public function test_barang_keluar_melebihi_saldo_ditolak_dengan_pesan_jelas(): void
    {
        $this->masuk(10);

        $this->from('/transaksi/keluar/baru')->keluar(11)
            ->assertRedirect('/transaksi/keluar/baru')
            ->assertSessionHasErrors(['quantity' => 'Stok Kertas A4 pada 10 Desember 2026 hanya 10 rim, tidak cukup untuk mengeluarkan 11 rim.']);

        $this->assertSame(10, $this->stock());
        $this->assertSame(1, StockMovement::count());

        $this->keluar(10)->assertSessionHasNoErrors();
        $this->assertSame(0, $this->stock());
    }

    public function test_barang_di_bawah_stok_minimum_tampil_di_halaman_utama(): void
    {
        $this->masuk(5);

        $this->actingAs($this->petugas)->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Kertas A4', 'Perlu dipesan']);
    }

    public function test_dashboard_bisa_mencari_barang_dengan_kode_atau_nama(): void
    {
        Item::create(['code' => 'PLP-BRU', 'name' => 'Pulpen Biru', 'unit' => 'pak', 'min_stock' => 1]);

        $this->actingAs($this->petugas)->get('/?q=pulpen')->assertOk()
            ->assertSee('Pulpen Biru')->assertDontSee('Kertas A4')->assertSee('data-live-search="#stock-table"', false);
        $this->actingAs($this->petugas)->get('/?q=krt')->assertOk()
            ->assertSee('Kertas A4')->assertDontSee('Pulpen Biru');
        $this->actingAs($this->petugas)->get('/?q=tidakada')->assertOk()->assertSee('Tidak ada barang yang cocok.');
    }

    public function test_data_barang_bisa_dicari_dengan_kode_atau_nama(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_ADMIN]);
        Item::create(['code' => 'PLP-BRU', 'name' => 'Pulpen Biru', 'unit' => 'pak', 'min_stock' => 1]);

        $this->actingAs($owner)->get('/barang?q=pulpen')->assertOk()
            ->assertSee('Pulpen Biru')->assertDontSee('Kertas A4')->assertSee('data-live-search="#items-table"', false);
        $this->actingAs($owner)->get('/barang?q=krt')->assertOk()
            ->assertSee('Kertas A4')->assertDontSee('Pulpen Biru');
        $this->actingAs($owner)->get('/barang?q=tidakada')->assertOk()->assertSee('Tidak ada barang yang cocok.');
    }

    public function test_formulir_transaksi_ada_di_modal_yang_terbuka_bila_diminta_atau_ada_error(): void
    {
        $closed = '<dialog id="movement-dialog" class="modal" aria-labelledby="movement-dialog-title" >';

        $this->actingAs($this->petugas)->get('/transaksi/masuk/baru')->assertOk()
            ->assertSee('Catat Barang Masuk')->assertSee($closed, false);
        $this->actingAs($this->petugas)->get('/transaksi/masuk/baru?baru=1')->assertOk()
            ->assertSee('aria-labelledby="movement-dialog-title"  open', false);
        $this->actingAs($this->petugas)->get("/transaksi/keluar/baru?item={$this->item->id}")->assertOk()
            ->assertSee('aria-labelledby="movement-dialog-title"  open', false);
        $this->actingAs($this->petugas)->get('/')->assertSee(route('movements.create', ['type' => 'masuk', 'baru' => 1]), false);

        // Ditolak: kembali ke halaman dengan modal terbuka dan pesan error di dalamnya.
        $this->from('/transaksi/keluar/baru')->followingRedirects()->keluar(5)->assertOk()
            ->assertSee('aria-labelledby="movement-dialog-title"  open', false)->assertSee('tidak cukup untuk mengeluarkan 5 rim');
    }

    // Data master

    public function test_hanya_pemilik_yang_mengelola_data_master(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_ADMIN]);

        foreach (['kategori', 'satuan', 'supplier', 'tujuan'] as $type) {
            $this->actingAs($owner)->get("/master/{$type}")->assertOk();
            $this->actingAs($owner)->get("/master/{$type}?baru=1")->assertOk()->assertSee('master-dialog-title"  open', false);
            $this->actingAs($this->petugas)->get("/master/{$type}")->assertForbidden();
            $this->actingAs($this->petugas)->post("/master/{$type}", ['name' => 'Coba'])->assertForbidden();
        }
        $this->actingAs($owner)->get('/master/lainnya')->assertNotFound();

        $this->actingAs($owner)->post('/master/supplier', ['name' => 'PT Baru', 'phone' => '0812', 'address' => 'Jl. A'])
            ->assertRedirect('/master/supplier');
        $this->assertDatabaseHas('suppliers', ['name' => 'PT Baru', 'phone' => '0812', 'is_active' => true]);

        // Nama tidak boleh kembar.
        $this->actingAs($owner)->post('/master/supplier', ['name' => 'PT Baru'])->assertSessionHasErrors('name');

        $this->actingAs($owner)->get('/master/supplier?q=baru')->assertOk()->assertSee('PT Baru')->assertDontSee('UD Maju');
    }

    public function test_transaksi_hanya_boleh_memakai_supplier_dan_tujuan_aktif_dari_data_master(): void
    {
        $this->actingAs($this->petugas)->post('/transaksi/masuk', [
            'idempotency_key' => (string) Str::uuid(), 'item_id' => $this->item->id, 'date' => '2026-12-01', 'quantity' => 5, 'supplier' => 'Toko Asal',
        ])->assertSessionHasErrors(['supplier' => 'Supplier ini tidak ada di daftar atau sudah nonaktif. Pilih dari daftar, atau minta pemilik menambahkannya di Data Master.']);

        Supplier::where('name', 'UD Maju')->update(['is_active' => false]);
        $this->actingAs($this->petugas)->post('/transaksi/masuk', [
            'idempotency_key' => (string) Str::uuid(), 'item_id' => $this->item->id, 'date' => '2026-12-01', 'quantity' => 5, 'supplier' => 'UD Maju',
        ])->assertSessionHasErrors('supplier');
        $this->actingAs($this->petugas)->get('/transaksi/masuk/baru')->assertSee('CV Sinar')->assertDontSee('UD Maju');

        $this->masuk(10)->assertSessionHasNoErrors();
        $this->actingAs($this->petugas)->post('/transaksi/keluar', [
            'idempotency_key' => (string) Str::uuid(), 'item_id' => $this->item->id, 'date' => '2026-12-10', 'quantity' => 1, 'destination' => 'Gudang lain',
        ])->assertSessionHasErrors('destination');
        $this->assertSame(10, $this->stock());
    }

    public function test_data_master_yang_sudah_dipakai_tidak_bisa_dihapus_atau_diganti_namanya(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->masuk(10);
        $used = Supplier::where('name', 'CV Sinar')->sole();
        $unused = Supplier::where('name', 'UD Maju')->sole();

        $this->actingAs($owner)->delete("/master/supplier/{$used->id}")->assertSessionHas('error');
        $this->assertModelExists($used);

        $this->actingAs($owner)->from("/master/supplier?ubah={$used->id}")
            ->put("/master/supplier/{$used->id}", ['name' => 'CV Sinar Baru', 'is_active' => '1'])->assertSessionHasErrors('name');

        // Yang boleh: ubah telepon dan nonaktifkan.
        $this->actingAs($owner)->put("/master/supplier/{$used->id}", ['name' => 'CV Sinar', 'phone' => '0899', 'is_active' => '0'])
            ->assertSessionHasNoErrors();
        $this->assertFalse($used->fresh()->is_active);
        $this->assertSame('0899', $used->fresh()->phone);

        $this->actingAs($owner)->delete("/master/supplier/{$unused->id}")->assertSessionHas('success');
        $this->assertModelMissing($unused);
    }

    public function test_ganti_nama_satuan_ikut_mengganti_barang_dan_satuan_terpakai_tidak_bisa_dihapus(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $rim = Unit::where('name', 'rim')->sole();

        $this->actingAs($owner)->delete("/master/satuan/{$rim->id}")->assertSessionHas('error');
        $this->actingAs($owner)->put("/master/satuan/{$rim->id}", ['name' => 'Rim', 'is_active' => '1'])->assertSessionHasNoErrors();
        $this->assertSame('Rim', $this->item->fresh()->unit);
    }

    public function test_barang_memakai_satuan_dan_kategori_dari_data_master(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $kertas = Category::create(['name' => 'Kertas']);
        $lama = Category::create(['name' => 'Lama', 'is_active' => false]);

        $this->actingAs($owner)->post('/barang', ['code' => 'X-1', 'name' => 'Barang X', 'unit' => 'kodi', 'min_stock' => 1])
            ->assertSessionHasErrors('unit');
        $this->actingAs($owner)->post('/barang', ['code' => 'X-1', 'name' => 'Barang X', 'unit' => 'pcs', 'min_stock' => 1, 'category_id' => $lama->id])
            ->assertSessionHasErrors('category_id');

        $this->actingAs($owner)->put("/barang/{$this->item->id}", ['name' => 'Kertas A4', 'unit' => 'rim', 'min_stock' => 5, 'category_id' => $kertas->id])
            ->assertSessionHasNoErrors();
        $this->assertSame($kertas->id, $this->item->fresh()->category_id);

        // Satuan nonaktif yang sedang dipakai barang tetap boleh disimpan untuk barang itu.
        Unit::where('name', 'rim')->update(['is_active' => false]);
        $this->actingAs($owner)->put("/barang/{$this->item->id}", ['name' => 'Kertas A4 Putih', 'unit' => 'rim', 'min_stock' => 5])
            ->assertSessionHasNoErrors();
    }

    public function test_stok_dan_rekap_bisa_disaring_per_kategori(): void
    {
        $kertas = Category::create(['name' => 'Kertas']);
        $tulis = Category::create(['name' => 'Alat Tulis']);
        $this->item->update(['category_id' => $kertas->id]);
        Item::create(['code' => 'PLP', 'name' => 'Pulpen', 'unit' => 'pak', 'min_stock' => 1, 'category_id' => $tulis->id]);

        $this->actingAs($this->petugas)->get("/?kategori={$tulis->id}")->assertOk()->assertSee('Pulpen')->assertDontSee('Kertas A4');
        $this->actingAs($this->petugas)->get("/rekap?bulan=2026-12&kategori={$kertas->id}")->assertOk()->assertSee('Kertas A4')->assertDontSee('Pulpen');
        $csv = $this->actingAs($this->petugas)->get("/rekap/unduh?bulan=2026-12&kategori={$kertas->id}")->assertOk()->streamedContent();
        $this->assertStringContainsString('Kategori Kertas', $csv);
        $this->assertStringNotContainsString('Pulpen', $csv);
    }

    public function test_pemilik_melihat_transaksi_terakhir_semua_petugas_petugas_hanya_miliknya(): void
    {
        $this->masuk(10);
        $this->keluar(2);
        $budi = User::factory()->create(['name' => 'Budi Santoso']);
        $this->actingAs($budi)->post('/transaksi/keluar', [
            'idempotency_key' => (string) Str::uuid(), 'item_id' => $this->item->id, 'date' => '2026-12-10', 'quantity' => 1, 'destination' => 'X',
        ])->assertSessionHas('success');
        $owner = User::factory()->create(['role' => User::ROLE_ADMIN, 'name' => 'Pak Pemilik']);

        $this->actingAs($owner)->get('/transaksi/keluar/baru')->assertOk()
            ->assertSee('Barang Keluar terakhir dari semua petugas')->assertSee('Dicatat oleh')
            ->assertSee('Andi')->assertSee('Budi Santoso');

        $this->actingAs($budi)->get('/transaksi/keluar/baru')->assertOk()
            ->assertSee('Barang Keluar terakhir yang Anda catat')->assertDontSee('Dicatat oleh')
            ->assertSee('Budi Santoso')->assertDontSee('Andi');
    }

    public function test_tanggal_di_masa_depan_ditolak(): void
    {
        $this->masuk(10, '2026-12-16')->assertSessionHasErrors('date');
        $this->assertSame(0, StockMovement::count());
    }

    // 2. Riwayat bisa ditelusuri, transaksi tidak bisa diedit/dihapus, salah input dikoreksi

    public function test_riwayat_mencatat_siapa_yang_menginput(): void
    {
        $this->masuk(10);

        $movement = StockMovement::first();
        $this->assertSame($this->petugas->id, $movement->user_id);

        $this->actingAs($this->petugas)->get("/barang/{$this->item->id}?bulan=2026-12")
            ->assertOk()->assertSee('Andi')->assertSee('CV Sinar');
        $this->actingAs($this->petugas)->get('/riwayat')->assertOk()->assertSee('Andi');
    }

    public function test_transaksi_tersimpan_tidak_bisa_diubah_atau_dihapus(): void
    {
        $this->masuk(10);
        $movement = StockMovement::first();

        try {
            $movement->update(['quantity' => 99]);
            $this->fail('Update lewat model seharusnya ditolak.');
        } catch (\LogicException) {
        }

        try {
            DB::table('stock_movements')->where('id', $movement->id)->update(['quantity' => 99]);
            $this->fail('Update langsung ke database seharusnya ditolak trigger.');
        } catch (\Illuminate\Database\QueryException $e) {
            $this->assertStringContainsString('tidak boleh diubah', $e->getMessage());
        }

        try {
            DB::table('stock_movements')->where('id', $movement->id)->delete();
            $this->fail('Hapus langsung ke database seharusnya ditolak trigger.');
        } catch (\Illuminate\Database\QueryException) {
        }

        $this->assertSame(10, $movement->fresh()->quantity);
    }

    public function test_koreksi_membuat_transaksi_baru_dan_transaksi_asli_tetap(): void
    {
        $this->masuk(50);
        $original = StockMovement::first();

        $this->actingAs($this->petugas)->post("/transaksi/{$original->id}/koreksi", [
            'idempotency_key' => (string) Str::uuid(), 'quantity' => 45, 'reason' => 'Salah ketik',
        ])->assertSessionHasNoErrors();

        $this->assertSame(45, $this->stock());
        $this->assertSame(50, $original->fresh()->quantity);

        $correction = StockMovement::whereNotNull('corrects_id')->sole();
        $this->assertSame(-5, $correction->quantity);
        $this->assertSame('2026-12-01', $correction->date->toDateString());
        $this->assertStringContainsString('Salah ketik', $correction->note);

        // Koreksi kedua dihitung dari jumlah yang berlaku (45), bukan dari 50.
        $this->actingAs($this->petugas)->post("/transaksi/{$original->id}/koreksi", [
            'idempotency_key' => (string) Str::uuid(), 'quantity' => 0, 'reason' => 'Salah pilih barang',
        ])->assertSessionHasNoErrors();
        $this->assertSame(0, $this->stock());
    }

    public function test_koreksi_yang_membuat_stok_minus_ditolak(): void
    {
        $this->masuk(10);
        $this->keluar(8);
        $original = StockMovement::where('type', 'in')->first();

        $this->actingAs($this->petugas)->post("/transaksi/{$original->id}/koreksi", [
            'idempotency_key' => (string) Str::uuid(), 'quantity' => 5, 'reason' => 'Salah hitung',
        ])->assertSessionHasErrors('quantity');

        $this->assertSame(2, $this->stock());
    }

    public function test_tidak_ada_route_untuk_edit_atau_hapus_transaksi(): void
    {
        $this->masuk(10);
        $id = StockMovement::first()->id;

        $this->assertContains($this->actingAs($this->petugas)->put("/transaksi/{$id}", ['quantity' => 1])->status(), [404, 405]);
        $this->assertContains($this->actingAs($this->petugas)->delete("/transaksi/{$id}")->status(), [404, 405]);
        $this->assertSame(10, StockMovement::find($id)->quantity);
    }

    // 3. Rekap bulanan: saldo awal = saldo akhir bulan sebelumnya

    public function test_rekap_bulanan_saldo_awal_sama_dengan_saldo_akhir_bulan_sebelumnya(): void
    {
        $this->masuk(100, '2026-10-05');
        $this->keluar(30, '2026-10-31');
        $this->masuk(20, '2026-11-01');
        $this->keluar(15, '2026-11-30');
        $this->keluar(5, '2026-12-01');

        $report = app(\App\Services\StockReport::class);
        $oct = $report->monthly(Carbon::parse('2026-10-01'))->first();
        $nov = $report->monthly(Carbon::parse('2026-11-01'))->first();
        $dec = $report->monthly(Carbon::parse('2026-12-01'))->first();

        $this->assertSame([0, 100, 30, 70], [$oct->opening, $oct->in, $oct->out, $oct->closing]);
        $this->assertSame([70, 20, 15, 75], [$nov->opening, $nov->in, $nov->out, $nov->closing]);
        $this->assertSame([75, 0, 5, 70], [$dec->opening, $dec->in, $dec->out, $dec->closing]);
        $this->assertSame($oct->closing, $nov->opening);
        $this->assertSame($nov->closing, $dec->opening);
        $this->assertSame($this->stock(), $dec->closing);

        // Transaksi bertanggal mundur ikut menggeser saldo, dan sambungan antarbulan tetap benar.
        $this->masuk(7, '2026-10-20');
        $nov = $report->monthly(Carbon::parse('2026-11-01'))->first();
        $oct = $report->monthly(Carbon::parse('2026-10-01'))->first();
        $this->assertSame($oct->closing, $nov->opening);
        $this->assertSame(77, $nov->opening);

        $this->actingAs($this->petugas)->get('/rekap?bulan=2026-11')->assertOk()->assertSee('Kertas A4');
        $csv = $this->actingAs($this->petugas)->get('/rekap/unduh?bulan=2026-11')->assertOk()->streamedContent();
        $this->assertStringContainsString('KRT-A4;"Kertas A4";rim;77;20;15;0;82;5', $csv);
    }

    // 4. Tidak ada transaksi dobel

    public function test_simpan_berkali_kali_dengan_formulir_yang_sama_hanya_tercatat_sekali(): void
    {
        $this->masuk(10);
        $key = (string) Str::uuid();

        $this->keluar(3, key: $key)->assertSessionHas('success');
        $this->keluar(3, key: $key)->assertSessionHas('info', 'Transaksi ini sudah tersimpan sebelumnya, jadi tidak dicatat dua kali.');
        $this->keluar(3, key: $key);

        $this->assertSame(1, StockMovement::where('type', 'out')->count());
        $this->assertSame(7, $this->stock());
    }

    public function test_koreksi_dan_opname_dikirim_ulang_juga_tidak_dobel(): void
    {
        $this->masuk(10);
        $original = StockMovement::first();
        $key = (string) Str::uuid();

        foreach (range(1, 3) as $_) {
            $this->actingAs($this->petugas)->post("/transaksi/{$original->id}/koreksi", [
                'idempotency_key' => $key, 'quantity' => 8, 'reason' => 'Salah ketik',
            ]);
        }
        $this->assertSame(1, StockMovement::whereNotNull('corrects_id')->count());
        $this->assertSame(8, $this->stock());

        $key = (string) Str::uuid();
        foreach (range(1, 3) as $_) {
            $this->actingAs($this->petugas)->post('/opname', [
                'idempotency_key' => $key, 'since' => $this->since(), 'counts' => [$this->item->id => 6],
            ]);
        }
        $this->assertSame(1, StockMovement::where('type', 'opname')->count());
        $this->assertSame(6, $this->stock());
    }

    public function test_key_milik_petugas_lain_tidak_bisa_dipakai(): void
    {
        $this->masuk(10);
        $key = (string) Str::uuid();
        $this->keluar(3, key: $key);

        $other = User::factory()->create();
        $this->actingAs($other)->post('/transaksi/keluar', [
            'idempotency_key' => $key, 'item_id' => $this->item->id, 'date' => '2026-12-10', 'quantity' => 3, 'destination' => 'X',
        ])->assertSessionHasErrors('quantity');
    }

    // Masalah lanjutan

    public function test_transaksi_tanggal_mundur_tidak_boleh_membuat_saldo_masa_lalu_minus(): void
    {
        $this->masuk(10, '2026-12-01');
        $this->keluar(8, '2026-12-10');

        // Tanggal 5 saldo masih 10, tapi kalau keluar 5 di tanggal 5, saldo tanggal 10 jadi -3.
        $this->from('/transaksi/keluar/baru')->keluar(5, '2026-12-05')
            ->assertSessionHasErrors(['quantity' => 'Stok Kertas A4 cukup pada 05 Desember 2026, tetapi transaksi ini akan membuat saldo pada 10 Desember 2026 menjadi minus (-3 rim), karena sudah ada barang keluar tercatat setelah tanggal tersebut.']);

        $this->keluar(2, '2026-12-05')->assertSessionHasNoErrors();
        $this->assertSame(0, $this->stock());

        // Sebelum barang pertama masuk, stoknya 0.
        $this->masuk(5, '2026-12-12');
        $this->keluar(1, '2026-11-30')->assertSessionHasErrors('quantity');
    }

    public function test_stock_opname_membuat_penyesuaian_sebesar_selisih(): void
    {
        $this->masuk(20);
        $other = Item::create(['code' => 'PLP', 'name' => 'Pulpen', 'unit' => 'pak', 'min_stock' => 1]);

        $this->actingAs($this->petugas)->post('/opname', [
            'idempotency_key' => (string) Str::uuid(), 'since' => $this->since(),
            'counts' => [$this->item->id => 17, $other->id => ''],
        ])->assertSessionHas('success');

        $adjustment = StockMovement::where('type', 'opname')->sole();
        $this->assertSame(-3, $adjustment->quantity);
        $this->assertSame('2026-12-15', $adjustment->date->toDateString());
        $this->assertSame(17, $this->stock());
        $this->assertSame(0, $other->fresh()->stock); // dikosongkan = tidak diubah, tidak ada transaksi
        $this->assertSame(0, $other->movements()->count());

        $dec = app(\App\Services\StockReport::class)->monthly(Carbon::parse('2026-12-01'))->firstWhere('item.id', $this->item->id);
        $this->assertSame(-3, $dec->adjustment);
        $this->assertSame(17, $dec->closing);
    }

    public function test_dua_permintaan_keluar_bergantian_untuk_stok_terakhir_hanya_satu_berhasil(): void
    {
        // Simulasi urutan yang terjadi saat dua petugas menyimpan bersamaan: keduanya membuka formulir
        // ketika stok masih 1. Penguncian membuat yang kedua melihat stok terbaru dan ditolak.
        // (Uji proses paralel sungguhan ada di tests/concurrency/race.sh.)
        $this->masuk(1);
        $ledger = app(StockLedger::class);
        $item = $this->item->fresh();
        $data = ['date' => '2026-12-10', 'quantity' => 1, 'destination' => 'Toko'];

        $ledger->record('out', $item, $data, $this->petugas, (string) Str::uuid());

        $this->expectException(\App\Exceptions\StockException::class);
        $ledger->record('out', $item, $data, User::factory()->create(), (string) Str::uuid());
    }

    public function test_riwayat_bisa_dicari_dengan_kata_kunci_dan_disaring_per_barang(): void
    {
        $this->actingAs($this->petugas)->post('/transaksi/masuk', [
            'idempotency_key' => (string) Str::uuid(), 'item_id' => $this->item->id, 'date' => '2026-12-01',
            'quantity' => 10, 'supplier' => 'CV Sinar', 'note' => 'Faktur 4521',
        ]);
        $this->keluar(2);
        $pulpen = Item::create(['code' => 'PLP', 'name' => 'Pulpen', 'unit' => 'pak', 'min_stock' => 1]);
        $this->actingAs($this->petugas)->post('/transaksi/masuk', [
            'idempotency_key' => (string) Str::uuid(), 'item_id' => $pulpen->id, 'date' => '2026-12-02',
            'quantity' => 5, 'supplier' => 'UD Maju',
        ]);

        $this->actingAs($this->petugas)->get('/riwayat?q=4521')->assertOk()
            ->assertSee('Faktur 4521')->assertDontSee('Toko depan')->assertDontSee('UD Maju');
        $this->actingAs($this->petugas)->get('/riwayat?q=toko')->assertOk()
            ->assertSee('Toko depan')->assertDontSee('UD Maju');
        $this->actingAs($this->petugas)->get('/riwayat?q=plp')->assertOk()
            ->assertSee('UD Maju')->assertDontSee('CV Sinar');
        $this->actingAs($this->petugas)->get("/riwayat?item={$pulpen->id}")->assertOk()
            ->assertSee('UD Maju')->assertDontSee('Faktur 4521');
        $this->actingAs($this->petugas)->get('/riwayat?q=tidakada')->assertOk()
            ->assertSee('Tidak ada transaksi yang cocok dengan saringan.');
    }

    public function test_opname_ditolak_bila_ada_transaksi_setelah_halaman_dibuka(): void
    {
        $this->masuk(20);
        $pulpen = Item::create(['code' => 'PLP', 'name' => 'Pulpen', 'unit' => 'pak', 'min_stock' => 1]);
        $this->actingAs($this->petugas)->post('/transaksi/masuk', [
            'idempotency_key' => (string) Str::uuid(), 'item_id' => $pulpen->id, 'date' => '2026-12-01', 'quantity' => 5, 'supplier' => 'UD Maju',
        ]);
        $since = $this->since(); // halaman opname dibuka, petugas mulai menghitung: kertas 20, pulpen 5
        $this->keluar(3);         // sementara itu kertas keluar 3

        $this->from('/opname')->actingAs($this->petugas)->post('/opname', [
            'idempotency_key' => (string) Str::uuid(), 'since' => $since,
            'counts' => [$this->item->id => 20, $pulpen->id => 4],
        ])->assertRedirect('/opname')
            ->assertSessionHasErrors(['counts', "counts.{$this->item->id}"])
            ->assertSessionHasInput("counts.{$pulpen->id}", 4)
            ->assertSessionMissing("_old_input.counts.{$this->item->id}");

        // Tidak ada yang tersimpan, termasuk pulpen yang tidak berubah.
        $this->assertSame(0, StockMovement::where('type', 'opname')->count());
        $this->assertSame(17, $this->stock());

        // Halaman dibuka ulang dengan stok terbaru, hasil hitung ulang diterima.
        $this->actingAs($this->petugas)->post('/opname', [
            'idempotency_key' => (string) Str::uuid(), 'since' => $this->since(),
            'counts' => [$this->item->id => 16, $pulpen->id => 4],
        ])->assertSessionHas('success');
        $this->assertSame(16, $this->stock());
        $this->assertSame(4, $pulpen->fresh()->stock);
    }

    public function test_transaksi_serupa_dari_formulir_baru_diminta_konfirmasi(): void
    {
        $this->masuk(10);
        $this->keluar(3)->assertSessionHas('success');

        // Petugas membuka formulir baru dan mencatat ulang transaksi yang sama.
        $this->from('/transaksi/keluar/baru')->keluar(3)
            ->assertRedirect('/transaksi/keluar/baru')
            ->assertSessionHas('duplicateWarning')
            ->assertSessionHasInput('quantity', 3);
        $this->assertSame(1, StockMovement::where('type', 'out')->count());

        // Jumlah lain tidak dianggap dobel.
        $this->keluar(2)->assertSessionHas('success');

        // Kalau memang transaksi lain, petugas mengonfirmasi dan transaksinya tersimpan.
        $this->actingAs($this->petugas)->post('/transaksi/keluar', [
            'idempotency_key' => (string) Str::uuid(), 'item_id' => $this->item->id, 'date' => '2026-12-10',
            'quantity' => 3, 'destination' => 'Toko depan', 'confirm_duplicate' => '1',
        ])->assertSessionHas('success');
        $this->assertSame(2, $this->stock());

        // Setelah 30 menit tidak lagi dianggap dobel.
        Carbon::setTestNow('2026-12-15 10:31:00');
        $this->keluar(2)->assertSessionHas('success');
    }

    // Lupa kata sandi

    public function test_lupa_kata_sandi_mengirim_tautan_dan_kata_sandi_bisa_diganti(): void
    {
        \Illuminate\Support\Facades\Notification::fake();
        $user = User::factory()->create(['email' => 'andi@test', 'password' => 'lama12345']);

        $this->get('/login')->assertSee('Lupa kata sandi?');
        $this->get('/lupa-sandi')->assertOk();
        $this->post('/lupa-sandi', ['email' => 'andi@test'])->assertSessionHas('success');

        $token = null;
        \Illuminate\Support\Facades\Notification::assertSentTo($user, \Illuminate\Auth\Notifications\ResetPassword::class,
            function ($notification) use (&$token) {
                $token = $notification->token;

                return true;
            });

        $this->get("/atur-sandi/{$token}?email=andi@test")->assertOk()->assertSee('andi@test');
        $this->post('/atur-sandi', [
            'token' => $token, 'email' => 'andi@test', 'password' => 'baru12345', 'password_confirmation' => 'baru12345',
        ])->assertRedirect('/login')->assertSessionHas('success');

        $this->post('/login', ['email' => 'andi@test', 'password' => 'baru12345']);
        $this->assertAuthenticatedAs($user);
    }

    public function test_lupa_kata_sandi_tidak_membocorkan_email_dan_tidak_untuk_akun_nonaktif(): void
    {
        \Illuminate\Support\Facades\Notification::fake();
        $inactive = User::factory()->create(['email' => 'lama@test', 'is_active' => false]);

        $this->post('/lupa-sandi', ['email' => 'tidakada@test'])->assertSessionHas('success');
        $this->post('/lupa-sandi', ['email' => 'lama@test'])->assertSessionHas('success');

        \Illuminate\Support\Facades\Notification::assertNothingSent();

        $this->post('/atur-sandi', [
            'token' => 'palsu', 'email' => $this->petugas->email, 'password' => 'baru12345', 'password_confirmation' => 'baru12345',
        ])->assertSessionHasErrors('email');
    }

    // Akses

    public function test_petugas_tidak_bisa_membuka_halaman_pemilik(): void
    {
        $this->actingAs($this->petugas)->get('/barang')->assertForbidden();
        $this->actingAs($this->petugas)->get('/petugas')->assertForbidden();
    }

    public function test_akun_nonaktif_tidak_bisa_masuk(): void
    {
        $user = User::factory()->create(['email' => 'x@test', 'password' => 'rahasia123', 'is_active' => false]);

        $this->post('/login', ['email' => 'x@test', 'password' => 'rahasia123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_semua_halaman_bisa_dibuka_pemilik(): void
    {
        $this->masuk(10);
        $owner = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $id = StockMovement::first()->id;

        foreach (['/', '/transaksi/masuk/baru', '/transaksi/keluar/baru', '/riwayat', "/transaksi/{$id}/koreksi",
            '/opname', '/rekap', "/barang/{$this->item->id}", '/barang', '/barang/baru',
            "/barang/{$this->item->id}/ubah", '/petugas', '/petugas/baru', "/petugas/{$owner->id}/ubah"] as $url) {
            $this->actingAs($owner)->get($url)->assertOk();
        }
    }

    public function test_pemilik_menambah_barang_dengan_stok_awal(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($owner)->post('/barang', [
            'code' => 'lem-01', 'name' => 'Lem', 'unit' => 'pcs', 'min_stock' => 2, 'initial_stock' => 12,
        ])->assertSessionHasNoErrors();

        $item = Item::where('code', 'LEM-01')->sole();
        $this->assertSame(12, $item->stock);
        $this->assertSame(12, (int) $item->movements()->sum('quantity'));
    }
}
