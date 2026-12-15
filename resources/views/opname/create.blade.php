@extends('layouts.app')
@section('title', 'Stock Opname')

@section('content')
<div class="page-head">
    <div>
        <h1>Stock Opname</h1>
        <p>Hitung barang di gudang, isi jumlah fisiknya, lalu simpan. Sistem membuat transaksi penyesuaian sebesar selisihnya.</p>
    </div>
</div>

@if (session('opnameSummary'))
    <div class="card">
        <h2>Hasil opname yang baru disimpan</h2>
        <table>
            <thead><tr><th>Barang</th><th class="num">Selisih</th></tr></thead>
            <tbody>
            @foreach (session('opnameSummary') as $row)
                <tr>
                    <td>{{ $row['item'] }}</td>
                    <td class="num">
                        @if ($row['difference'] === 0)
                            <span class="badge badge-ok">Cocok</span>
                        @else
                            <span class="{{ $row['difference'] > 0 ? 'plus' : 'minus' }}">{{ $row['difference'] > 0 ? '+' : '' }}{{ angka($row['difference']) }}</span> {{ $row['unit'] }}
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif

<div class="alert alert-warn">
    Buka halaman ini tepat sebelum mulai menghitung, dan sebaiknya opname dilakukan saat tidak ada barang keluar-masuk.
    Kalau ada transaksi untuk barang yang dihitung setelah halaman ini dibuka, sistem menolak barang itu dan meminta hitung ulang.
    Kosongkan kolom barang yang tidak dihitung; barang itu tidak akan diubah.
</div>

<form method="POST" action="{{ route('opname.store') }}" data-confirm="Simpan hasil opname? Stok sistem akan disamakan dengan hasil hitung fisik.">
    @csrf
    <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $idempotencyKey) }}">
    {{-- Selalu nilai terbaru (bukan old()), karena stok sistem di halaman ini juga dibaca ulang. --}}
    <input type="hidden" name="since" value="{{ $since }}">

    <div class="card">
        @error('counts')<div class="alert alert-error">{{ $message }}</div>@enderror
        <div style="margin-bottom:.75rem; max-width:360px">
            <label for="filter">Cari barang di daftar</label>
            <input type="search" id="filter" placeholder="Kode atau nama barang" data-filter-rows="#opname-rows tr">
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th class="num">Stok di Sistem</th>
                    <th style="width:180px">Hasil Hitung Fisik</th>
                    <th class="num">Selisih</th>
                </tr>
                </thead>
                <tbody id="opname-rows">
                @foreach ($items as $item)
                    <tr>
                        <td class="nowrap">{{ $item->code }}</td>
                        <td>{{ $item->name }}</td>
                        <td class="num">{{ angka($item->stock) }} {{ $item->unit }}</td>
                        <td>
                            <div class="input-unit">
                                <input type="number" name="counts[{{ $item->id }}]" value="{{ old('counts.'.$item->id) }}" min="0" step="1"
                                       inputmode="numeric" data-opname-input="diff-{{ $item->id }}" data-system="{{ $item->stock }}"
                                       aria-label="Hasil hitung {{ $item->name }}" @class(['is-invalid' => $errors->has('counts.'.$item->id)])>
                                <span>{{ $item->unit }}</span>
                            </div>
                            @include('partials.field-error', ['name' => 'counts.'.$item->id])
                        </td>
                        <td id="diff-{{ $item->id }}" class="num"></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card narrow">
        <div class="form-grid">
            <div>
                <label for="note">Catatan <span class="opt">(boleh dikosongkan)</span></label>
                <input type="text" id="note" name="note" value="{{ old('note') }}" maxlength="300" placeholder="Contoh: Opname akhir bulan, dihitung Andi dan Budi">
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary btn-lg">Simpan Hasil Opname</button>
            </div>
        </div>
    </div>
</form>
@endsection
