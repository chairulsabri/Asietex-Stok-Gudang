<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\StockLedger;
use App\Services\StockReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        return view('items.index', [
            'items' => Item::withCount('movements')->search($search)->orderBy('code')->get(),
            'search' => $search,
        ]);
    }

    public function show(Request $request, Item $item, StockReport $report)
    {
        $month = StockReport::parseMonth($request->query('bulan'));

        return view('items.show', [
            'item' => $item,
            'month' => $month,
            'months' => $report->months(),
            'card' => $report->itemCard($item, $month),
        ]);
    }

    public function create()
    {
        return view('items.form', ['item' => new Item]);
    }

    public function store(Request $request, StockLedger $ledger)
    {
        $data = $request->validate($this->rules() + [
            'code' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9\-_.]+$/', 'unique:items,code'],
            'initial_stock' => ['nullable', 'integer', 'min:0', 'max:1000000'],
        ]);
        $data['code'] = strtoupper($data['code']);

        $item = DB::transaction(function () use ($data, $ledger, $request) {
            $item = Item::create($data);

            if (($data['initial_stock'] ?? 0) > 0) {
                $ledger->openingBalance($item, (int) $data['initial_stock'], $request->user());
            }

            return $item;
        });

        return redirect()->route('items.show', $item)->with('success', "Barang {$item->label()} berhasil ditambahkan.");
    }

    public function edit(Item $item)
    {
        return view('items.form', ['item' => $item]);
    }

    public function update(Request $request, Item $item)
    {
        $item->update($request->validate($this->rules()));

        return redirect()->route('items.index')->with('success', "Data barang {$item->label()} diperbarui.");
    }

    public function destroy(Item $item)
    {
        if ($item->movements()->exists()) {
            return back()->with('error', 'Barang yang sudah punya transaksi tidak bisa dihapus, supaya riwayatnya tetap utuh.');
        }

        $item->delete();

        return redirect()->route('items.index')->with('success', "Barang {$item->label()} dihapus.");
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:20'],
            'min_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
        ];
    }
}
