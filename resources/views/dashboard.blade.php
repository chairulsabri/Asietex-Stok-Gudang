@extends('layouts.app')
@section('title', 'Stok Barang')

@section('content')
<div class="page-head">
    <div>
        <h1>Stok Barang</h1>
        <p>Saldo terkini semua barang. Barang yang perlu dipesan ulang tampil paling atas.</p>
    </div>
    <div class="actions">
        <a href="{{ route('movements.create', 'masuk') }}" class="btn btn-green">+ Barang Masuk</a>
        <a href="{{ route('movements.create', 'keluar') }}" class="btn btn-red">− Barang Keluar</a>
    </div>
</div>

<div class="stats">
    <a href="{{ route('dashboard') }}" class="stat">
        <div class="label">Jumlah jenis barang</div>
        <div class="value">{{ angka($totalItems) }}</div>
    </a>
    <a href="{{ route('dashboard', ['status' => 'menipis']) }}" @class(['stat', 'warn' => $lowCount > 0])>
        <div class="label">Perlu dipesan ulang (≤ stok minimum)</div>
        <div class="value">{{ angka($lowCount) }}</div>
    </a>
    <a href="{{ route('dashboard', ['status' => 'menipis']) }}" @class(['stat', 'danger' => $emptyCount > 0])>
        <div class="label">Stok habis</div>
        <div class="value">{{ angka($emptyCount) }}</div>
    </a>
    <a href="{{ route('movements.index') }}" class="stat">
        <div class="label">Transaksi dicatat hari ini</div>
        <div class="value">{{ angka($todayCount) }}</div>
    </a>
</div>

<div class="card">
    <form method="GET" class="filters" style="margin-bottom: .75rem">
        <div style="flex: 1">
            <label for="q">Cari barang</label>
            <input type="search" id="q" name="q" value="{{ $search }}" placeholder="Kode atau nama barang">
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

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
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
                <tr><td colspan="6" class="muted">
                    @if ($search !== '' || $onlyLow)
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
