@extends('layouts.app')
@section('title', 'Riwayat Transaksi')

@section('content')
<div class="page-head">
    <div>
        <h1>Riwayat Transaksi</h1>
        <p>Semua transaksi stok, terbaru di atas. Transaksi tidak bisa diubah atau dihapus; salah input diperbaiki dengan koreksi.</p>
    </div>
</div>

<div class="card">
    <form method="GET" class="filters">
        <div>
            <label for="item">Barang</label>
            <select id="item" name="item">
                <option value="">Semua barang</option>
                @foreach ($items as $item)
                    <option value="{{ $item->id }}" @selected(($filters['item'] ?? null) == $item->id)>{{ $item->name }} ({{ $item->code }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="type">Jenis</label>
            <select id="type" name="type">
                <option value="">Semua jenis</option>
                @foreach (['in' => 'Masuk', 'out' => 'Keluar', 'opname' => 'Opname', 'koreksi' => 'Koreksi'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['type'] ?? null) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="user">Dicatat oleh</label>
            <select id="user" name="user">
                <option value="">Semua petugas</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected(($filters['user'] ?? null) == $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="from">Dari tanggal</label>
            <input type="date" id="from" name="from" value="{{ $filters['from'] ?? '' }}">
        </div>
        <div>
            <label for="to">Sampai tanggal</label>
            <input type="date" id="to" name="to" value="{{ $filters['to'] ?? '' }}">
        </div>
        <div class="actions">
            <button type="submit" class="btn btn-primary">Tampilkan</button>
            <a href="{{ route('movements.index') }}" class="btn btn-light">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Barang</th>
                <th class="num">Jumlah</th>
                <th>Supplier / Tujuan</th>
                <th>Keterangan</th>
                <th>Dicatat oleh</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse ($movements as $movement)
                <tr @class(['row-correction' => $movement->isCorrection()])>
                    <td class="nowrap">{{ $movement->date->translatedFormat('d M Y') }}</td>
                    <td>@include('partials.movement-type')</td>
                    <td><a href="{{ route('items.show', ['item' => $movement->item, 'bulan' => $movement->date->format('Y-m')]) }}">{{ $movement->item->name }}</a>
                        <div class="muted small">{{ $movement->item->code }}</div></td>
                    <td class="num">@include('partials.quantity') {{ $movement->item->unit }}</td>
                    <td>{{ $movement->partyLabel() }}</td>
                    <td class="small">
                        {{ $movement->note }}
                        @if ($movement->isCorrection())
                            <div class="muted">Mengoreksi transaksi #{{ $movement->corrects_id }} tgl {{ $movement->original->date->translatedFormat('d M Y') }}</div>
                        @endif
                    </td>
                    <td class="small nowrap">
                        {{ $movement->user->name }}
                        <div class="muted">{{ $movement->created_at->translatedFormat('d M Y H:i') }}</div>
                    </td>
                    <td class="small muted nowrap">#{{ $movement->id }}
                        @if ($movement->isCorrectable())
                            <div><a href="{{ route('movements.correction', $movement) }}">Koreksi</a></div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="muted">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $movements->links() }}
</div>
@endsection
