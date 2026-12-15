@php($editing = $item->exists)
@extends('layouts.app')
@section('title', $editing ? 'Ubah Barang' : 'Tambah Barang')

@section('content')
<div class="page-head">
    <div><h1>{{ $editing ? 'Ubah Data Barang' : 'Tambah Barang' }}</h1></div>
</div>

<div class="card narrow">
    <form method="POST" action="{{ $editing ? route('items.update', $item) : route('items.store') }}" class="form-grid">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div>
            <label for="code">Kode barang</label>
            @if ($editing)
                <input type="text" id="code" value="{{ $item->code }}" readonly>
                <div class="hint">Kode tidak bisa diubah supaya riwayat dan rekap lama tetap cocok.</div>
            @else
                <input type="text" id="code" name="code" value="{{ old('code') }}" required maxlength="30" placeholder="Contoh: KRT-A4-70"
                       style="text-transform:uppercase" @class(['is-invalid' => $errors->has('code')])>
                <div class="hint">Huruf, angka, tanda minus (-), titik, atau garis bawah. Tidak boleh sama dengan barang lain.</div>
                @include('partials.field-error', ['name' => 'code'])
            @endif
        </div>

        <div>
            <label for="name">Nama barang</label>
            <input type="text" id="name" name="name" value="{{ old('name', $item->name) }}" required maxlength="100" @class(['is-invalid' => $errors->has('name')])>
            @include('partials.field-error', ['name' => 'name'])
        </div>

        <div class="form-row">
            <div>
                <label for="unit">Satuan</label>
                <input type="text" id="unit" name="unit" value="{{ old('unit', $item->unit) }}" required maxlength="20" list="units"
                       placeholder="pcs, rim, box, lusin" @class(['is-invalid' => $errors->has('unit')])>
                <datalist id="units">@foreach (['pcs', 'rim', 'box', 'lusin', 'pak', 'buah', 'set', 'roll'] as $unit)<option value="{{ $unit }}">@endforeach</datalist>
                @include('partials.field-error', ['name' => 'unit'])
            </div>
            <div>
                <label for="min_stock">Stok minimum</label>
                <input type="number" id="min_stock" name="min_stock" value="{{ old('min_stock', $item->min_stock ?? 0) }}" required min="0" step="1"
                       @class(['is-invalid' => $errors->has('min_stock')])>
                <div class="hint">Kalau stok sudah sebanyak ini atau kurang, barang ditandai "Perlu dipesan".</div>
                @include('partials.field-error', ['name' => 'min_stock'])
            </div>
        </div>

        @unless ($editing)
            <div>
                <label for="initial_stock">Stok awal saat ini <span class="opt">(boleh dikosongkan)</span></label>
                <input type="number" id="initial_stock" name="initial_stock" value="{{ old('initial_stock') }}" min="0" step="1"
                       @class(['is-invalid' => $errors->has('initial_stock')])>
                <div class="hint">Jumlah barang yang sudah ada di gudang hari ini. Akan tercatat sebagai "Stok awal" di kartu stok.</div>
                @include('partials.field-error', ['name' => 'initial_stock'])
            </div>
        @endunless

        <div class="actions">
            <button type="submit" class="btn btn-primary btn-lg">Simpan</button>
            <a href="{{ route('items.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>
@endsection
