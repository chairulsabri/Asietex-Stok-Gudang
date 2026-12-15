<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $onlyLow = $request->query('status') === 'menipis';

        $items = Item::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")))
            ->when($onlyLow, fn ($q) => $q->low())
            // Barang yang menipis selalu tampil paling atas.
            ->orderByRaw('CASE WHEN stock <= min_stock THEN 0 ELSE 1 END')
            ->orderBy('name')
            ->get();

        return view('dashboard', [
            'items' => $items,
            'search' => $search,
            'onlyLow' => $onlyLow,
            'totalItems' => Item::count(),
            'lowCount' => Item::low()->count(),
            'emptyCount' => Item::where('stock', '<=', 0)->count(),
            'todayCount' => StockMovement::whereDate('created_at', Carbon::today())->count(),
        ]);
    }
}
