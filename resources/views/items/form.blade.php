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

        <div>
            <label for="category_id">Kategori <span class="opt">(boleh dikosongkan)</span></label>
            <select id="category_id" name="category_id" @class(['is-invalid' => $errors->has('category_id')])>
                <option value="">— Tanpa kategori —</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $item->category_id) === $category->id)>
                        {{ $category->name }}{{ $category->is_active ? '' : ' (nonaktif)' }}
                    </option>
                @endforeach
            </select>
            <div class="hint">Kategori baru bisa ditambahkan di <a href="{{ route('master.index', 'kategori') }}">Data Master › Kategori</a>.</div>
            @include('partials.field-error', ['name' => 'category_id'])
        </div>

        <div class="form-row">
            <div>
                <label for="unit">Satuan</label>
                <select id="unit" name="unit" required @class(['is-invalid' => $errors->has('unit')])>
                    <option value="">— Pilih satuan —</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit->name }}" @selected(old('unit', $item->unit) === $unit->name)>
                            {{ $unit->name }}{{ $unit->is_active ? '' : ' (nonaktif)' }}
                        </option>
                    @endforeach
                </select>
                <div class="hint">Satuan lain? Tambahkan di <a href="{{ route('master.index', 'satuan') }}">Data Master › Satuan</a>.</div>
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
