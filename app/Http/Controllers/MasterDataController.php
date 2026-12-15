<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Item;
use App\Models\MasterData;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Data master yang dikelola pemilik: kategori, satuan, supplier, dan tujuan.
 * Keempatnya punya alur yang sama (daftar, tambah, ubah, nonaktifkan, hapus bila belum dipakai);
 * bedanya hanya kolom dan cara menghitung pemakaiannya, yang diatur di definitions().
 */
class MasterDataController extends Controller
{
    public const TYPES = ['kategori', 'satuan', 'supplier', 'tujuan'];

    public function index(Request $request, string $type)
    {
        $def = $this->definition($type);
        $search = trim((string) $request->query('q'));

        $records = $def['model']::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderByDesc('is_active')->orderBy('name')
            ->get();

        $editing = $request->filled('ubah') ? $def['model']::find($request->integer('ubah')) : null;

        return view('master.index', [
            'type' => $type,
            'def' => $def,
            'records' => $records,
            'usage' => $def['usage'](),
            'search' => $search,
            'editing' => $editing,
            'openForm' => $request->boolean('baru') || $editing !== null,
        ]);
    }

    public function store(Request $request, string $type)
    {
        $def = $this->definition($type);
        $record = $def['model']::create($this->validated($request, $def));

        return redirect()->route('master.index', $type)->with('success', "{$def['singular']} {$record->name} ditambahkan.");
    }

    public function update(Request $request, string $type, int $id)
    {
        $def = $this->definition($type);
        $record = $def['model']::findOrFail($id);
        $data = $this->validated($request, $def, $record);
        $used = ($def['usage']()[$def['usageKey']($record)] ?? 0) > 0;

        if ($used && $def['lockNameWhenUsed'] && $data['name'] !== $record->name) {
            return back()->withInput()->withErrors(['name' => "Nama {$def['singular_lower']} yang sudah dipakai di transaksi tidak bisa diganti, supaya riwayat tetap cocok. Nonaktifkan, lalu tambahkan yang baru."]);
        }

        DB::transaction(function () use ($def, $record, $data) {
            $oldName = $record->name;
            $record->update($data);

            // Barang menyimpan nama satuannya, jadi ganti nama satuan ikut mengganti barang yang memakainya.
            if ($def['model'] === Unit::class && $oldName !== $record->name) {
                Item::where('unit', $oldName)->update(['unit' => $record->name, 'updated_at' => now()]);
            }
        });

        return redirect()->route('master.index', $type)->with('success', "{$def['singular']} {$record->name} diperbarui.");
    }

    public function destroy(string $type, int $id)
    {
        $def = $this->definition($type);
        $record = $def['model']::findOrFail($id);

        if (($def['usage']()[$def['usageKey']($record)] ?? 0) > 0) {
            return back()->with('error', "{$def['singular']} {$record->name} sudah dipakai, jadi tidak bisa dihapus. Ubah statusnya menjadi Nonaktif.");
        }

        $record->delete();

        return redirect()->route('master.index', $type)->with('success', "{$def['singular']} {$record->name} dihapus.");
    }

    private function validated(Request $request, array $def, ?MasterData $record = null): array
    {
        $table = (new $def['model'])->getTable();
        $rules = ['is_active' => ['boolean']];

        foreach ($def['fields'] as $field => $f) {
            $rules[$field] = $f['rules'];
        }
        $rules['name'][] = Rule::unique($table, 'name')->ignore($record?->id);

        $data = $request->validate($rules, [], collect($def['fields'])->map(fn ($f) => mb_strtolower($f['label']))->all());
        $data['name'] = trim($data['name']);
        $data['is_active'] = $record ? $request->boolean('is_active') : true;

        return $data;
    }

    private function definition(string $type): array
    {
        return $this->definitions()[$type] ?? abort(404);
    }

    /** @return array<string, array<string, mixed>> */
    private function definitions(): array
    {
        $countBy = fn (string $column) => fn () => StockMovement::whereNotNull($column)
            ->groupBy($column)->selectRaw("{$column} as name, count(*) as total")->pluck('total', 'name')->all();

        return [
            'kategori' => [
                'model' => Category::class,
                'title' => 'Kategori Barang',
                'singular' => 'Kategori',
                'singular_lower' => 'kategori',
                'description' => 'Mengelompokkan barang, misalnya Kertas atau Alat Tulis. Dipakai untuk menyaring daftar stok dan rekap.',
                'fields' => [
                    'name' => ['label' => 'Nama kategori', 'rules' => ['required', 'string', 'max:50'], 'placeholder' => 'Contoh: Alat Tulis'],
                ],
                'usageLabel' => 'Jumlah Barang',
                'usage' => fn () => Item::whereNotNull('category_id')->groupBy('category_id')->selectRaw('category_id, count(*) as total')->pluck('total', 'category_id')->all(),
                'usageKey' => fn ($r) => $r->id,
                'usageLink' => fn ($r) => route('dashboard', ['kategori' => $r->id]),
                'lockNameWhenUsed' => false,
            ],
            'satuan' => [
                'model' => Unit::class,
                'title' => 'Satuan',
                'singular' => 'Satuan',
                'singular_lower' => 'satuan',
                'description' => 'Satuan yang boleh dipilih untuk barang, misalnya pcs, rim, atau box. Mengganti nama satuan ikut mengganti barang yang memakainya.',
                'fields' => [
                    'name' => ['label' => 'Nama satuan', 'rules' => ['required', 'string', 'max:20'], 'placeholder' => 'Contoh: lusin'],
                ],
                'usageLabel' => 'Jumlah Barang',
                'usage' => fn () => Item::groupBy('unit')->selectRaw('unit, count(*) as total')->pluck('total', 'unit')->all(),
                'usageKey' => fn ($r) => $r->name,
                'usageLink' => null,
                'lockNameWhenUsed' => false,
            ],
            'supplier' => [
                'model' => Supplier::class,
                'title' => 'Supplier',
                'singular' => 'Supplier',
                'singular_lower' => 'supplier',
                'description' => 'Supplier yang boleh dipilih saat mencatat barang masuk.',
                'fields' => [
                    'name' => ['label' => 'Nama supplier', 'rules' => ['required', 'string', 'max:100'], 'placeholder' => 'Contoh: CV Sinar Kertas'],
                    'phone' => ['label' => 'Telepon', 'rules' => ['nullable', 'string', 'max:30'], 'placeholder' => 'Contoh: 0812-3456-7890', 'optional' => true],
                    'address' => ['label' => 'Alamat', 'rules' => ['nullable', 'string', 'max:255'], 'placeholder' => 'Contoh: Jl. Merdeka 10, Bandung', 'optional' => true],
                ],
                'usageLabel' => 'Transaksi',
                'usage' => $countBy('supplier'),
                'usageKey' => fn ($r) => $r->name,
                'usageLink' => fn ($r) => route('movements.index', ['q' => $r->name, 'type' => 'in']),
                'lockNameWhenUsed' => true,
            ],
            'tujuan' => [
                'model' => Destination::class,
                'title' => 'Tujuan Barang Keluar',
                'singular' => 'Tujuan',
                'singular_lower' => 'tujuan',
                'description' => 'Tujuan yang boleh dipilih saat mencatat barang keluar, misalnya Toko depan atau pelanggan tetap.',
                'fields' => [
                    'name' => ['label' => 'Nama tujuan', 'rules' => ['required', 'string', 'max:100'], 'placeholder' => 'Contoh: Toko depan'],
                    'note' => ['label' => 'Keterangan', 'rules' => ['nullable', 'string', 'max:255'], 'placeholder' => 'Contoh: Pelanggan tetap, ambil tiap Senin', 'optional' => true],
                ],
                'usageLabel' => 'Transaksi',
                'usage' => $countBy('destination'),
                'usageKey' => fn ($r) => $r->name,
                'usageLink' => fn ($r) => route('movements.index', ['q' => $r->name, 'type' => 'out']),
                'lockNameWhenUsed' => true,
            ],
        ];
    }
}
