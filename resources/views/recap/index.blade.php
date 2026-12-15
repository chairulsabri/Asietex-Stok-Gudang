@extends('layouts.app')
@section('title', 'Rekap Bulanan')

@section('content')
<div class="page-head">
    <div>
        <h1>Rekap Stok {{ $month->translatedFormat('F Y') }}</h1>
        <p>Dihitung otomatis dari semua transaksi. Saldo awal selalu sama dengan saldo akhir bulan sebelumnya.</p>
    </div>
    <div class="actions">
        <form method="GET" class="filters">
            <div>
                <label for="bulan">Bulan</label>
                <select id="bulan" name="bulan" onchange="this.form.submit()">
                    @foreach ($months as $option)
                        <option value="{{ $option->format('Y-m') }}" @selected($option->isSameMonth($month))>{{ $option->translatedFormat('F Y') }}</option>
                    @endforeach
                </select>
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
        </form>
        <a href="{{ route('recap.export', array_filter(['bulan' => $month->format('Y-m'), 'kategori' => $categoryId])) }}" class="btn btn-light">⬇ Unduh Excel (CSV)</a>
        <button type="button" class="btn btn-light" onclick="window.print()">🖨 Cetak</button>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th class="num">Saldo Awal</th>
                <th class="num">Masuk</th>
                <th class="num">Keluar</th>
                <th class="num">Penyesuaian Opname</th>
                <th class="num">Saldo Akhir</th>
                <th>Satuan</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($rows as $row)
                <tr @class(['row-low' => $row->closing <= $row->item->min_stock])>
                    <td class="nowrap">{{ $row->item->code }}</td>
                    <td><a href="{{ route('items.show', ['item' => $row->item, 'bulan' => $month->format('Y-m')]) }}">{{ $row->item->name }}</a></td>
                    <td class="num">{{ angka($row->opening) }}</td>
                    <td class="num">{{ $row->in ? '+'.angka($row->in) : '0' }}</td>
                    <td class="num">{{ $row->out ? '−'.angka($row->out) : '0' }}</td>
                    <td class="num">{{ $row->adjustment > 0 ? '+' : '' }}{{ angka($row->adjustment) }}</td>
                    <td class="num"><strong>{{ angka($row->closing) }}</strong></td>
                    <td>{{ $row->item->unit }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="muted">{{ $categoryId ? 'Tidak ada barang di kategori ini.' : 'Belum ada barang.' }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <p class="muted small" style="margin-top:.75rem">Saldo Akhir = Saldo Awal + Masuk − Keluar ± Penyesuaian Opname. Koreksi ikut dihitung di kolom Masuk atau Keluar sesuai transaksi yang dikoreksi.</p>
</div>
@endsection
