@extends('layouts.app')
@section('title', 'Stok Barang')

@section('content')
<div class="page-head">
    <div>
        <h1>Stok Barang</h1>
        <p>Saldo terkini semua barang. Barang yang perlu dipesan ulang tampil paling atas.</p>
    </div>
    <div class="actions">
        <a href="{{ route('movements.create', ['type' => 'masuk', 'baru' => 1]) }}" class="btn btn-green">@include('partials.icon', ['name' => 'in']) Barang Masuk</a>
        <a href="{{ route('movements.create', ['type' => 'keluar', 'baru' => 1]) }}" class="btn btn-red">@include('partials.icon', ['name' => 'out']) Barang Keluar</a>
    </div>
</div>

<div class="stats">
    <a href="{{ route('dashboard') }}" class="stat">
        <span class="stat-icon">@include('partials.icon', ['name' => 'box'])</span>
        <div><div class="label">Jumlah jenis barang</div><div class="value">{{ angka($totalItems) }}</div></div>
    </a>
    <a href="{{ route('dashboard', ['status' => 'menipis']) }}" @class(['stat', 'warn' => $lowCount > 0])>
        <span class="stat-icon">@include('partials.icon', ['name' => 'alert'])</span>
        <div><div class="label">Perlu dipesan ulang</div><div class="value">{{ angka($lowCount) }}</div></div>
    </a>
    <a href="{{ route('dashboard', ['status' => 'menipis']) }}" @class(['stat', 'danger' => $emptyCount > 0])>
        <span class="stat-icon">@include('partials.icon', ['name' => 'x'])</span>
        <div><div class="label">Stok habis</div><div class="value">{{ angka($emptyCount) }}</div></div>
    </a>
    <a href="{{ route('movements.index') }}" class="stat green">
        <span class="stat-icon">@include('partials.icon', ['name' => 'clock'])</span>
        <div><div class="label">Transaksi dicatat hari ini</div><div class="value">{{ angka($todayCount) }}</div></div>
    </a>
</div>

<div class="card">
    <form method="GET" class="filters" style="margin-bottom: .75rem" data-live-search="#stock-table">
        <div style="flex: 1">
            <label for="q">Cari barang</label>
            <input type="search" id="q" name="q" value="{{ $search }}" placeholder="Ketik kode atau nama barang" autocomplete="off">
        </div>
        <div>
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status">Tampilkan</label>
            <select id="status" name="status" onchange="this.form.submit()">
                <option value="">Semua barang</option>
                <option value="menipis" @selected($onlyLow)>Hanya yang perlu dipesan</option>
            </select>
        </div>
        <button type="submit" class="btn btn-light">Cari</button>
    </form>

    {{-- Isi blok ini diganti oleh pencarian langsung (data-live-search) tanpa memuat ulang halaman. --}}
    <div class="table-wrap" id="stock-table" aria-live="polite">
        <table>
            <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th class="num">Stok</th>
                <th class="num">Stok Minimum</th>
                <th>Status</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse ($items as $item)
                <tr @class(['row-empty' => $item->stock <= 0, 'row-low' => $item->stock > 0 && $item->isLow()])>
                    <td class="nowrap">{{ $item->code }}</td>
                    <td><a href="{{ route('items.show', $item) }}">{{ $item->name }}</a></td>
                    <td class="small">{{ $item->category?->name ?? '–' }}</td>
                    <td class="num"><strong>{{ angka($item->stock) }}</strong> {{ $item->unit }}</td>
                    <td class="num">{{ angka($item->min_stock) }} {{ $item->unit }}</td>
                    <td>
                        @if ($item->stock <= 0)
                            <span class="badge badge-empty">Habis</span>
                        @elseif ($item->isLow())
                            <span class="badge badge-low">Perlu dipesan</span>
                        @else
                            <span class="badge badge-ok">Aman</span>
                        @endif
                    </td>
                    <td class="nowrap"><a href="{{ route('items.show', $item) }}" class="btn btn-light btn-sm">Kartu stok</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">
                    @if ($search !== '' || $onlyLow || $categoryId)
                        Tidak ada barang yang cocok.
                    @else
                        Belum ada barang. @if(auth()->user()->isAdmin())<a href="{{ route('items.create') }}">Tambah barang pertama</a>.@endif
                    @endif
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
