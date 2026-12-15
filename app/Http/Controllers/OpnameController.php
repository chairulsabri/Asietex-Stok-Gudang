<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\StockLedger;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OpnameController extends Controller
{
    public function create()
    {
        return view('opname.create', [
            'items' => Item::orderBy('name')->get(),
            'idempotencyKey' => (string) Str::uuid(),
        ]);
    }

    public function store(Request $request, StockLedger $ledger)
    {
        $data = $request->validate([
            'idempotency_key' => ['required', 'uuid'],
            'counts' => ['required', 'array'],
            'counts.*' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'note' => ['nullable', 'string', 'max:300'],
        ]);

        // Kolom yang dikosongkan berarti barang itu tidak ikut dihitung.
        $counts = collect($data['counts'])
            ->reject(fn ($value) => $value === null || $value === '')
            ->mapWithKeys(fn ($value, $id) => [(int) $id => (int) $value])
            ->all();

        if ($counts === [] ) {
            return back()->withInput()->withErrors(['counts' => 'Isi hasil hitung fisik minimal untuk satu barang.']);
        }

        $known = Item::whereIn('id', array_keys($counts))->count();
        abort_if($known !== count($counts), 422, 'Ada barang yang tidak ditemukan.');

        [$movements, $created] = $ledger->opname($counts, $data['note'] ?? null, $request->user(), $data['idempotency_key']);

        $summary = (new EloquentCollection($movements))->load('item')->map(fn ($m) => [
            'item' => $m->item->label(),
            'unit' => $m->item->unit,
            'difference' => $m->quantity,
        ])->all();

        return redirect()->route('opname.create')
            ->with($created ? 'success' : 'info', $created
                ? 'Stock opname tersimpan. Stok sistem sudah disesuaikan dengan hasil hitung fisik.'
                : 'Stock opname ini sudah tersimpan sebelumnya, jadi tidak dicatat dua kali.')
            ->with('opnameSummary', $summary);
    }
}
