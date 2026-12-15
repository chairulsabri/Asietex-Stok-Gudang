<?php

namespace App\Http\Controllers;

use App\Models\Category;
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
        $categoryId = $request->integer('kategori') ?: null;

        $items = Item::query()
            ->search($search)
            ->inCategory($categoryId)
            ->with('category')
            ->when($onlyLow, fn ($q) => $q->low())
            // Barang yang menipis selalu tampil paling atas.
            ->orderByRaw('CASE WHEN stock <= min_stock THEN 0 ELSE 1 END')
            ->orderBy('name')
            ->get();

        return view('dashboard', [
            'items' => $items,
            'search' => $search,
            'onlyLow' => $onlyLow,
            'categories' => Category::orderBy('name')->get(),
            'categoryId' => $categoryId,
            'totalItems' => Item::count(),
            'lowCount' => Item::low()->count(),
            'emptyCount' => Item::where('stock', '<=', 0)->count(),
            'todayCount' => StockMovement::whereDate('created_at', Carbon::today())->count(),
        ]);
    }
}
