@php($isIn = $movement->type === 'in')
@extends('layouts.app')
@section('title', 'Koreksi Transaksi')

@section('content')
<div class="page-head">
    <div>
        <h1>Koreksi Transaksi #{{ $movement->id }}</h1>
        <p>Transaksi asli tidak diubah. Sistem mencatat transaksi koreksi sebesar selisihnya, lengkap dengan nama Anda dan alasannya.</p>
    </div>
</div>

<div class="card narrow">
    <h2>Transaksi yang dikoreksi</h2>
    <table>
        <tr><th>Jenis</th><td>@include('partials.movement-type')</td></tr>
        <tr><th>Barang</th><td>{{ $movement->item->label() }}</td></tr>
        <tr><th>Tanggal</th><td>{{ $movement->date->translatedFormat('d F Y') }}</td></tr>
        <tr><th>{{ $isIn ? 'Supplier' : 'Tujuan' }}</th><td>{{ $movement->partyLabel() }}</td></tr>
        <tr><th>Jumlah dicatat</th><td>{{ angka(abs($movement->quantity)) }} {{ $movement->item->unit }}</td></tr>
        <tr><th>Dicatat oleh</th><td>{{ $movement->user->name }}, {{ $movement->created_at->translatedFormat('d M Y H:i') }}</td></tr>
        @foreach ($movement->corrections as $correction)
            <tr class="row-correction"><th>Koreksi #{{ $correction->id }}</th>
                <td class="small">{{ $correction->note }}<div class="muted">{{ $correction->user->name }}, {{ $correction->created_at->translatedFormat('d M Y H:i') }}</div></td></tr>
        @endforeach
        <tr class="row-summary"><th>Jumlah berlaku sekarang</th><td>{{ angka($current) }} {{ $movement->item->unit }}</td></tr>
    </table>
</div>

<div class="card narrow">
    <form method="POST" action="{{ route('movements.correction.store', $movement) }}" class="form-grid"
          data-confirm="Simpan koreksi? Koreksi juga tidak bisa dihapus setelah disimpan.">
        @csrf
        <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $idempotencyKey) }}">

        <div>
            <label for="quantity">Jumlah yang benar</label>
            <div class="input-unit">
                <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" min="0" step="1" required inputmode="numeric"
                       @class(['is-invalid' => $errors->has('quantity')])>
                <span>{{ $movement->item->unit }}</span>
            </div>
            <div class="hint">Isi <strong>0</strong> kalau transaksi ini seharusnya tidak ada (misalnya salah pilih barang atau salah tanggal), lalu catat ulang transaksi yang benar.</div>
            @error('quantity')<div class="alert alert-error" style="margin:.5rem 0 0">{{ $message }}</div>@enderror
        </div>

        <div>
            <label for="reason">Alasan koreksi</label>
            <input type="text" id="reason" name="reason" value="{{ old('reason') }}" required maxlength="300"
                   placeholder="Contoh: Salah ketik, faktur tertulis 50 rim" @class(['is-invalid' => $errors->has('reason')])>
            @include('partials.field-error', ['name' => 'reason'])
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary btn-lg">Simpan Koreksi</button>
            <a href="{{ route('items.show', ['item' => $movement->item, 'bulan' => $movement->date->format('Y-m')]) }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>
@endsection
