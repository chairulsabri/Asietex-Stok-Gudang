@extends('layouts.app')
@section('title', 'Kartu Stok '.$item->name)

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $item->name }}</h1>
        <p>Kode {{ $item->code }} · Satuan {{ $item->unit }} · Stok minimum {{ angka($item->min_stock) }} {{ $item->unit }}</p>
    </div>
    <div class="actions">
        <a href="{{ route('movements.create', ['type' => 'masuk', 'item' => $item->id]) }}" class="btn btn-green">@include('partials.icon', ['name' => 'in']) Barang Masuk</a>
        <a href="{{ route('movements.create', ['type' => 'keluar', 'item' => $item->id]) }}" class="btn btn-red">@include('partials.icon', ['name' => 'out']) Barang Keluar</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('items.edit', $item) }}" class="btn btn-light">Ubah data barang</a>
        @endif
    </div>
</div>

<div class="stats">
    <div @class(['stat', 'danger' => $item->stock <= 0, 'warn' => $item->stock > 0 && $item->isLow()])>
        <span class="stat-icon">@include('partials.icon', ['name' => 'box'])</span>
        <div><div class="label">Stok saat ini</div><div class="value">{{ angka($item->stock) }} <small>{{ $item->unit }}</small></div></div>
    </div>
    <div class="stat">
        <span class="stat-icon">@include('partials.icon', ['name' => 'alert'])</span>
        <div><div class="label">Stok minimum</div><div class="value">{{ angka($item->min_stock) }} <small>{{ $item->unit }}</small></div></div>
    </div>
    <div class="stat green">
        <span class="stat-icon">@include('partials.icon', ['name' => 'clock'])</span>
        <div><div class="label">Transaksi bulan ini</div><div class="value">{{ angka($card['rows']->count()) }}</div></div>
    </div>
</div>

<div class="card">
    <div class="page-head" style="margin-bottom:.5rem">
        <h2 style="margin:0">Kartu stok {{ $month->translatedFormat('F Y') }}</h2>
        <form method="GET" class="filters">
            <div>
                <label for="bulan">Bulan</label>
                <select id="bulan" name="bulan" onchange="this.form.submit()">
                    @foreach ($months as $option)
                        <option value="{{ $option->format('Y-m') }}" @selected($option->isSameMonth($month))>{{ $option->translatedFormat('F Y') }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Supplier / Tujuan</th>
                <th>Keterangan</th>
                <th class="num">Jumlah</th>
                <th class="num">Saldo</th>
                <th>Dicatat oleh</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <tr class="row-summary">
                <td colspan="5">Saldo awal 1 {{ $month->translatedFormat('F Y') }}</td>
                <td class="num">{{ angka($card['opening']) }}</td>
                <td colspan="2"></td>
            </tr>
            @forelse ($card['rows'] as $movement)
                <tr @class(['row-correction' => $movement->isCorrection()])>
                    <td class="nowrap">{{ $movement->date->translatedFormat('d M Y') }}</td>
                    <td>@include('partials.movement-type')</td>
                    <td>{{ $movement->partyLabel() }}</td>
                    <td class="small">
                        {{ $movement->note }}
                        @if ($movement->isCorrection())<div class="muted">Mengoreksi transaksi #{{ $movement->corrects_id }}</div>@endif
                        @if ($movement->corrections_count)<div class="muted">Sudah dikoreksi {{ $movement->corrections_count }}×</div>@endif
                    </td>
                    <td class="num">@include('partials.quantity')</td>
                    <td class="num">{{ angka($movement->balance) }}</td>
                    <td class="small nowrap">{{ $movement->user->name }}
                        <div class="muted">{{ $movement->created_at->translatedFormat('d M Y H:i') }}</div></td>
                    <td class="small nowrap"><span class="muted">#{{ $movement->id }}</span>
                        @if ($movement->isCorrectable())
                            <div><a href="{{ route('movements.correction', $movement) }}">Koreksi</a></div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="muted">Tidak ada transaksi di bulan ini.</td></tr>
            @endforelse
            <tr class="row-summary">
                <td colspan="5">
                    @if ($month->isSameMonth(now()))
                        Saldo hari ini, {{ now()->translatedFormat('d F Y') }}
                    @else
                        Saldo akhir {{ $month->copy()->endOfMonth()->translatedFormat('d F Y') }}
                    @endif
                </td>
                <td class="num">{{ angka($card['closing']) }}</td>
                <td colspan="2"></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
