@php
    $isIn = $type === 'masuk';
    $partyField = $isIn ? 'supplier' : 'destination';
    $label = $isIn ? 'Barang Masuk' : 'Barang Keluar';
    // Modal langsung terbuka bila diminta (?baru=1 / ?item=), atau bila formulir perlu diperbaiki.
    $openForm = $openForm || $errors->any() || session('duplicateWarning');
@endphp
@extends('layouts.app')
@section('title', $label)

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $label }}</h1>
        <p>{{ $isIn ? 'Barang datang dari supplier dan masuk ke gudang.' : 'Barang diambil dari gudang, misalnya untuk dipajang di toko atau dikirim ke pembeli.' }}</p>
    </div>
    <a href="{{ route('movements.create', ['type' => $type, 'baru' => 1]) }}" class="btn btn-lg {{ $isIn ? 'btn-green' : 'btn-red' }}"
       data-dialog-open="#movement-dialog">@include('partials.icon', ['name' => $isIn ? 'in' : 'out']) Catat {{ $label }}</a>
</div>

<div class="card">
    @if ($showAll)
        <h2>{{ $label }} terakhir dari semua petugas</h2>
        <p class="muted small">
            10 transaksi terakhir, yang terbaru di atas.
            <a href="{{ route('movements.index', ['type' => $isIn ? 'in' : 'out']) }}">Lihat semua di Riwayat</a>.
        </p>
    @else
        <h2>{{ $label }} terakhir yang Anda catat</h2>
        <p class="muted small">Kalau sinyal sempat putus, cek di sini dulu sebelum mencatat ulang.</p>
    @endif
    @if ($recent->isEmpty())
        <p class="muted">Belum ada.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Dicatat</th>
                    @if ($showAll)<th>Dicatat oleh</th>@endif
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th class="num">Jumlah</th>
                    <th>{{ $isIn ? 'Supplier' : 'Tujuan' }}</th>
                    <th>Keterangan</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($recent as $movement)
                    <tr @class(['row-correction' => $movement->isCorrection()])>
                        <td class="nowrap small">{{ $movement->created_at->translatedFormat('d M H:i') }}</td>
                        @if ($showAll)<td class="nowrap">{{ $movement->user->name }}</td>@endif
                        <td class="nowrap">{{ $movement->date->translatedFormat('d M Y') }}</td>
                        <td>
                            <a href="{{ route('items.show', $movement->item) }}">{{ $movement->item->name }}</a>
                            @if ($movement->isCorrection())<span class="badge badge-fix">Koreksi</span>@endif
                        </td>
                        <td class="num nowrap">{{ angka(abs($movement->quantity)) }} {{ $movement->item->unit }}</td>
                        <td>{{ $movement->$partyField }}</td>
                        <td class="small">{{ $movement->note }}</td>
                        <td class="nowrap">
                            @if ($movement->isCorrectable())
                                <a href="{{ route('movements.correction', $movement) }}" class="btn btn-light btn-sm">Koreksi</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Formulir dalam modal. Tanpa JavaScript, ?baru=1 menampilkannya langsung di halaman. --}}
<dialog id="movement-dialog" class="modal" aria-labelledby="movement-dialog-title" @if ($openForm) open @endif>
    <div class="modal-head">
        <h2 id="movement-dialog-title">Catat {{ $label }}</h2>
        <a href="{{ route('movements.create', $type) }}" class="modal-close" data-dialog-close aria-label="Tutup">&times;</a>
    </div>

    <form method="POST" action="{{ route('movements.store', $type) }}" class="form-grid modal-body">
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
            <label for="{{ $partyField }}">{{ $isIn ? 'Supplier' : 'Tujuan' }}</label>
            <select id="{{ $partyField }}" name="{{ $partyField }}" required data-searchable
                    data-placeholder="{{ $isIn ? 'Ketik nama supplier…' : 'Ketik nama tujuan…' }}" data-required-message="Pilih {{ $isIn ? 'supplier' : 'tujuan' }} terlebih dahulu." @class(['is-invalid' => $errors->has($partyField)])>
                <option value="">— Pilih {{ $isIn ? 'supplier' : 'tujuan' }} —</option>
                @foreach ($parties as $party)
                    <option value="{{ $party }}" @selected(old($partyField) === $party)>{{ $party }}</option>
                @endforeach
            </select>
            <div class="hint">
                {{ $isIn ? 'Supplier' : 'Tujuan' }} belum ada di daftar?
                @if (auth()->user()->isAdmin())
                    Tambahkan di <a href="{{ route('master.index', $isIn ? 'supplier' : 'tujuan') }}">Data Master</a>.
                @else
                    Minta pemilik menambahkannya di Data Master.
                @endif
            </div>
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

        <div class="actions modal-actions">
            <a href="{{ route('movements.create', $type) }}" class="btn btn-light" data-dialog-close>Batal</a>
            <button type="submit" class="btn btn-lg {{ $isIn ? 'btn-green' : 'btn-red' }}">Simpan {{ $label }}</button>
        </div>
    </form>
</dialog>
@endsection
