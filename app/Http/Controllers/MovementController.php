<?php

namespace App\Http\Controllers;

use App\Exceptions\StockException;
use App\Models\Destination;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use App\Services\StockLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MovementController extends Controller
{
    private const TYPES = ['masuk' => StockMovement::TYPE_IN, 'keluar' => StockMovement::TYPE_OUT];

    /** Transaksi serupa yang dicatat dalam rentang ini dianggap mungkin dobel dan perlu dikonfirmasi. */
    private const DUPLICATE_WINDOW_MINUTES = 30;

    public function create(Request $request, string $type)
    {
        $movementType = self::TYPES[$type];
        // Pemilik mengawasi semua petugas; petugas cukup melihat catatannya sendiri.
        $showAll = $request->user()->isAdmin();

        return view('movements.create', [
            'type' => $type,
            'items' => Item::orderBy('name')->get(),
            'selectedItem' => $request->integer('item') ?: null,
            // Formulir (modal) langsung dibuka bila datang dari tombol "Barang Masuk/Keluar" atau kartu stok.
            'openForm' => $request->boolean('baru') || $request->filled('item'),
            'idempotencyKey' => (string) Str::uuid(),
            // Supplier/tujuan dari data master. Hanya yang aktif yang boleh dipilih.
            'parties' => ($movementType === StockMovement::TYPE_IN ? Supplier::class : Destination::class)::active()->orderBy('name')->pluck('name'),
            // Supaya petugas bisa memastikan transaksinya sudah masuk saat sinyal putus.
            'recent' => StockMovement::with(['item', 'user'])
                ->when(! $showAll, fn ($q) => $q->where('user_id', $request->user()->id))
                ->where('type', $movementType)->latest('created_at')->latest('id')->limit(10)->get(),
            'showAll' => $showAll,
        ]);
    }

    public function store(Request $request, string $type, StockLedger $ledger)
    {
        $movementType = self::TYPES[$type];
        $partyField = $movementType === StockMovement::TYPE_IN ? 'supplier' : 'destination';

        $data = $request->validate([
            'idempotency_key' => ['required', 'uuid'],
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            $partyField => ['required', 'string', 'max:100',
                Rule::exists($movementType === StockMovement::TYPE_IN ? 'suppliers' : 'destinations', 'name')->where('is_active', true)],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            "{$partyField}.exists" => ($movementType === StockMovement::TYPE_IN ? 'Supplier' : 'Tujuan')
                .' ini tidak ada di daftar atau sudah nonaktif. Pilih dari daftar, atau minta pemilik menambahkannya di Data Master.',
        ]);

        $item = Item::findOrFail($data['item_id']);

        if (! $request->boolean('confirm_duplicate') && ($similar = $this->similarRecent($movementType, $data))) {
            return back()->withInput()->with('duplicateWarning', sprintf(
                'Transaksi yang sama sudah dicatat %s pada pukul %s: %s %s %s, tanggal %s. '
                .'Kalau itu transaksi yang sama, tidak perlu disimpan lagi. Kalau memang transaksi lain, centang konfirmasi di bawah lalu simpan.',
                $similar->user_id === $request->user()->id ? 'oleh Anda sendiri' : 'oleh '.$similar->user->name,
                $similar->created_at->format('H:i'), angka($data['quantity']), $item->unit, $item->name,
                $similar->date->translatedFormat('d F Y')
            ));
        }

        try {
            [$movement, $created] = $ledger->record($movementType, $item, $data, $request->user(), $data['idempotency_key']);
        } catch (StockException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        $item->refresh();
        $verb = $movementType === StockMovement::TYPE_IN ? 'Barang masuk' : 'Barang keluar';
        $message = $created
            ? sprintf('%s tersimpan: %s %s %s. Stok sekarang %s %s.', $verb, number_format(abs($movement->quantity), 0, ',', '.'),
                $item->unit, $item->name, number_format($item->stock, 0, ',', '.'), $item->unit)
            : 'Transaksi ini sudah tersimpan sebelumnya, jadi tidak dicatat dua kali.';

        return redirect()->route('movements.create', ['type' => $type])->with($created ? 'success' : 'info', $message);
    }

    /**
     * Cari transaksi barang, jenis, jumlah, dan tanggal yang sama yang baru saja dicatat dari formulir lain,
     * misalnya karena petugas mengira transaksinya belum masuk saat sinyal putus.
     */
    private function similarRecent(string $type, array $data): ?StockMovement
    {
        // Kiriman ulang formulir yang sama sudah ditangani idempotency key; jangan diberi peringatan.
        if (StockMovement::where('idempotency_key', $data['idempotency_key'])->exists()) {
            return null;
        }

        $quantity = (int) $data['quantity'];

        return StockMovement::with('user')
            ->where('item_id', $data['item_id'])
            ->where('type', $type)
            ->whereNull('corrects_id')
            ->where('quantity', $type === StockMovement::TYPE_IN ? $quantity : -$quantity)
            ->whereDate('date', $data['date'])
            ->where('created_at', '>=', now()->subMinutes(self::DUPLICATE_WINDOW_MINUTES))
            ->latest('id')
            ->first();
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'item' => ['nullable', 'integer'],
            'type' => ['nullable', 'in:in,out,opname,koreksi'],
            'user' => ['nullable', 'integer'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $keyword = trim($filters['q'] ?? '');

        $movements = StockMovement::with(['item', 'user', 'original'])
            // Kata kunci dicari di keterangan, supplier, tujuan, serta kode/nama barang.
            ->when($keyword !== '', function ($q) use ($keyword) {
                $like = '%'.$keyword.'%';
                $q->where(fn ($q) => $q
                    ->where('note', 'like', $like)
                    ->orWhere('supplier', 'like', $like)
                    ->orWhere('destination', 'like', $like)
                    ->orWhereHas('item', fn ($q) => $q->where('name', 'like', $like)->orWhere('code', 'like', $like)));
            })
            ->when($filters['item'] ?? null, fn ($q, $id) => $q->where('item_id', $id))
            ->when($filters['type'] ?? null, fn ($q, $type) => $type === 'koreksi'
                ? $q->whereNotNull('corrects_id')
                : $q->where('type', $type))
            ->when($filters['user'] ?? null, fn ($q, $id) => $q->where('user_id', $id))
            ->when($filters['from'] ?? null, fn ($q, $d) => $q->whereDate('date', '>=', $d))
            ->when($filters['to'] ?? null, fn ($q, $d) => $q->whereDate('date', '<=', $d))
            ->latest('id')
            ->paginate(50)
            ->withQueryString();

        return view('movements.index', [
            'movements' => $movements,
            'filters' => $filters,
            'items' => Item::orderBy('name')->get(['id', 'code', 'name']),
            'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function editCorrection(StockMovement $movement)
    {
        if (! $movement->isCorrectable()) {
            return redirect()->route('items.show', $movement->item_id)
                ->with('error', 'Hanya transaksi barang masuk/keluar asli yang bisa dikoreksi.');
        }

        return view('movements.correction', [
            'movement' => $movement->load(['item', 'user', 'corrections.user']),
            'current' => $movement->effectiveQuantity(),
            'idempotencyKey' => (string) Str::uuid(),
        ]);
    }

    public function storeCorrection(Request $request, StockMovement $movement, StockLedger $ledger)
    {
        $data = $request->validate([
            'idempotency_key' => ['required', 'uuid'],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'reason' => ['required', 'string', 'max:300'],
        ]);

        try {
            [, $created] = $ledger->correct($movement, (int) $data['quantity'], $data['reason'], $request->user(), $data['idempotency_key']);
        } catch (StockException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        return redirect()
            ->route('items.show', ['item' => $movement->item_id, 'bulan' => $movement->date->format('Y-m')])
            ->with($created ? 'success' : 'info', $created
                ? 'Koreksi tersimpan. Transaksi asli tetap tercatat, koreksinya tampil di bawahnya.'
                : 'Koreksi ini sudah tersimpan sebelumnya, jadi tidak dicatat dua kali.');
    }
}
