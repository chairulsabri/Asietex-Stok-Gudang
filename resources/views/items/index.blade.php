@extends('layouts.app')
@section('title', 'Data Barang')

@section('content')
<div class="page-head">
    <div>
        <h1>Data Barang</h1>
        <p>Daftar barang yang disimpan di gudang. Stok tidak diubah di sini, tetapi lewat transaksi masuk, keluar, atau opname.</p>
    </div>
    <a href="{{ route('items.create') }}" class="btn btn-primary">+ Tambah Barang</a>
</div>

<div class="card">
    <form method="GET" class="filters" style="margin-bottom: .75rem" data-live-search="#items-table">
        <div style="flex: 1">
            <label for="q">Cari barang</label>
            <input type="search" id="q" name="q" value="{{ $search }}" placeholder="Ketik kode atau nama barang" autocomplete="off">
        </div>
        <button type="submit" class="btn btn-light">Cari</button>
    </form>

    {{-- Isi blok ini diganti oleh pencarian langsung (data-live-search) tanpa memuat ulang halaman. --}}
    <div class="table-wrap" id="items-table" aria-live="polite">
        <table>
            <thead>
            <tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Satuan</th><th class="num">Stok Minimum</th><th class="num">Stok</th><th class="num">Jumlah Transaksi</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td class="nowrap">{{ $item->code }}</td>
                    <td><a href="{{ route('items.show', $item) }}">{{ $item->name }}</a></td>
                    <td class="small">{{ $item->category?->name ?? '–' }}</td>
                    <td>{{ $item->unit }}</td>
                    <td class="num">{{ angka($item->min_stock) }}</td>
                    <td class="num">{{ angka($item->stock) }}</td>
                    <td class="num">{{ angka($item->movements_count) }}</td>
                    <td class="actions">
                        <a href="{{ route('items.edit', $item) }}" class="btn btn-light btn-sm">Ubah</a>
                        @if ($item->movements_count === 0)
                            <form method="POST" action="{{ route('items.destroy', $item) }}" data-confirm="Hapus barang {{ $item->name }}?">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-light btn-sm">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="muted">{{ $search !== '' ? 'Tidak ada barang yang cocok.' : 'Belum ada barang.' }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
