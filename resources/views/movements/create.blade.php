@php
    $isIn = $type === 'masuk';
    $partyField = $isIn ? 'supplier' : 'destination';
@endphp
@extends('layouts.app')
@section('title', $isIn ? 'Barang Masuk' : 'Barang Keluar')

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $isIn ? 'Catat Barang Masuk' : 'Catat Barang Keluar' }}</h1>
        <p>{{ $isIn ? 'Barang datang dari supplier dan masuk ke gudang.' : 'Barang diambil dari gudang, misalnya untuk dipajang di toko atau dikirim ke pembeli.' }}</p>
    </div>
</div>

<div class="card narrow">
    <form method="POST" action="{{ route('movements.store', $type) }}" class="form-grid">
        @csrf
        <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $idempotencyKey) }}">

        <div>
            <label for="item_id">Barang</label>
            <select id="item_id" name="item_id" required data-searchable data-placeholder="Ketik kode atau nama barang…" data-item-select="#stock-info" @class(['is-invalid' => $errors->has('item_id')])>
                <option value="">— Pilih barang —</option>
                @foreach ($items as $item)
                    <option value="{{ $item->id }}" data-stock="{{ $item->stock }}" data-min="{{ $item->min_stock }}" data-unit="{{ $item->unit }}"
                        @selected((int) old('item_id', $selectedItem) === $item->id)>
                        {{ $item->name }} ({{ $item->code }})
                    </option>
                @endforeach
            </select>
            <div id="stock-info" class="stock-info"></div>
            @include('partials.field-error', ['name' => 'item_id'])
        </div>

        <div class="form-row">
            <div>
                <label for="quantity">Jumlah</label>
                <div class="input-unit">
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" min="1" step="1" required
                           inputmode="numeric" @class(['is-invalid' => $errors->has('quantity')])>
                    <span data-unit-label>satuan</span>
                </div>
            </div>
            <div>
                <label for="date">Tanggal</label>
                <input type="date" id="date" name="date" value="{{ old('date', now()->toDateString()) }}"
                       max="{{ now()->toDateString() }}" required @class(['is-invalid' => $errors->has('date')])>
                <div class="hint">Isi tanggal barang benar-benar {{ $isIn ? 'datang' : 'keluar' }}.</div>
            </div>
        </div>
        @error('quantity')<div class="alert alert-error" style="margin:0">{{ $message }}</div>@enderror
        @include('partials.field-error', ['name' => 'date'])

        <div>
            <label for="{{ $partyField }}">{{ $isIn ? 'Nama supplier' : 'Tujuan' }}</label>
            <input type="text" id="{{ $partyField }}" name="{{ $partyField }}" value="{{ old($partyField) }}" required maxlength="100"
                   list="parties" autocomplete="off" placeholder="{{ $isIn ? 'Contoh: CV Sinar Kertas' : 'Contoh: Toko depan, Pesanan Bu Ani' }}"
                   @class(['is-invalid' => $errors->has($partyField)])>
            <datalist id="parties">
                @foreach ($parties as $party)<option value="{{ $party }}">@endforeach
            </datalist>
            @include('partials.field-error', ['name' => $partyField])
        </div>

        <div>
            <label for="note">Keterangan <span class="opt">(boleh dikosongkan)</span></label>
            <textarea id="note" name="note" rows="2" maxlength="500" placeholder="{{ $isIn ? 'Contoh: No. faktur 1234' : 'Contoh: No. nota 567' }}">{{ old('note') }}</textarea>
            @include('partials.field-error', ['name' => 'note'])
        </div>

        @if (session('duplicateWarning'))
            <div class="alert alert-warn" role="alert" style="margin:0">
                <div>
                    <strong>Mungkin dobel.</strong> {{ session('duplicateWarning') }}
                    <label class="checkbox" style="margin-top:.6rem">
                        <input type="checkbox" name="confirm_duplicate" value="1" required>
                        Ya, ini transaksi yang berbeda, tetap simpan
                    </label>
                </div>
            </div>
        @endif

        <div class="actions">
            <button type="submit" class="btn btn-lg {{ $isIn ? 'btn-green' : 'btn-red' }}">Simpan {{ $isIn ? 'Barang Masuk' : 'Barang Keluar' }}</button>
        </div>
    </form>
</div>

<div class="card narrow">
    <h2>{{ $isIn ? 'Barang masuk' : 'Barang keluar' }} terakhir yang Anda catat</h2>
    <p class="muted small">Kalau sinyal sempat putus, cek di sini dulu sebelum mencatat ulang.</p>
    @if ($recent->isEmpty())
        <p class="muted">Belum ada.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Dicatat</th><th>Tanggal</th><th>Barang</th><th class="num">Jumlah</th></tr></thead>
                <tbody>
                @foreach ($recent as $movement)
                    <tr @class(['row-correction' => $movement->isCorrection()])>
                        <td class="nowrap small">{{ $movement->created_at->translatedFormat('d M H:i') }}</td>
                        <td class="nowrap">{{ $movement->date->translatedFormat('d M Y') }}</td>
                        <td>
                            <a href="{{ route('items.show', $movement->item) }}">{{ $movement->item->name }}</a>
                            @if ($movement->isCorrection())<span class="badge badge-fix">Koreksi</span>@endif
                        </td>
                        <td class="num">{{ angka(abs($movement->quantity)) }} {{ $movement->item->unit }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
