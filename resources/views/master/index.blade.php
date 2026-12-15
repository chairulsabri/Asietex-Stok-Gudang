@php
    $record = $editing ?? null;
    // Modal terbuka bila diminta (?baru=1 / ?ubah=id) atau bila isian perlu diperbaiki.
    $openForm = $openForm || $errors->any();
    $formAction = $record ? route('master.update', [$type, $record->id]) : route('master.store', $type);
    $closeUrl = route('master.index', array_filter(['type' => $type, 'q' => $search]));
@endphp
@extends('layouts.app')
@section('title', $def['title'])

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $def['title'] }}</h1>
        <p>{{ $def['description'] }}</p>
    </div>
    {{-- Saat modal berisi formulir ubah, tombol Tambah membuka halaman baru (bukan modal yang sama). --}}
    <a href="{{ route('master.index', ['type' => $type, 'baru' => 1]) }}" class="btn btn-primary"
       @unless ($record) data-dialog-open="#master-dialog" @endunless>+ Tambah {{ $def['singular'] }}</a>
</div>

<div class="card">
    <form method="GET" class="filters" style="margin-bottom: .75rem" data-live-search="#master-table">
        <div style="flex: 1">
            <label for="q">Cari {{ $def['singular_lower'] }}</label>
            <input type="search" id="q" name="q" value="{{ $search }}" placeholder="Ketik sebagian nama" autocomplete="off">
        </div>
        <button type="submit" class="btn btn-light">Cari</button>
    </form>

    {{-- Isi blok ini diganti oleh pencarian langsung (data-live-search) tanpa memuat ulang halaman. --}}
    <div class="table-wrap" id="master-table" aria-live="polite">
        <table>
            <thead>
            <tr>
                @foreach ($def['fields'] as $field => $f)<th>{{ $field === 'name' ? 'Nama' : $f['label'] }}</th>@endforeach
                <th>Status</th>
                <th class="num">{{ $def['usageLabel'] }}</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse ($records as $row)
                @php($used = $usage[$def['usageKey']($row)] ?? 0)
                <tr @class(['row-inactive' => ! $row->is_active])>
                    @foreach ($def['fields'] as $field => $f)
                        <td @class(['small' => $field !== 'name'])>@if ($field === 'name')<strong>{{ $row->name }}</strong>@else{{ $row->$field }}@endif</td>
                    @endforeach
                    <td>@if ($row->is_active)<span class="badge badge-ok">Aktif</span>@else<span class="badge badge-gray">Nonaktif</span>@endif</td>
                    <td class="num">
                        @if ($used > 0 && $def['usageLink'])
                            <a href="{{ $def['usageLink']($row) }}">{{ angka($used) }}</a>
                        @else
                            {{ angka($used) }}
                        @endif
                    </td>
                    <td class="actions nowrap">
                        <a href="{{ route('master.index', array_filter(['type' => $type, 'ubah' => $row->id, 'q' => $search])) }}" class="btn btn-light btn-sm">Ubah</a>
                        @if ($used === 0)
                            <form method="POST" action="{{ route('master.destroy', [$type, $row->id]) }}" data-confirm="Hapus {{ $def['singular_lower'] }} {{ $row->name }}?">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-light btn-sm">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($def['fields']) + 3 }}" class="muted">
                    {{ $search !== '' ? 'Tidak ada '.$def['singular_lower'].' yang cocok.' : 'Belum ada '.$def['singular_lower'].'.' }}
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <p class="muted small" style="margin-top:.75rem">
        {{ $def['singular'] }} yang sudah dipakai tidak bisa dihapus. Ubah statusnya menjadi Nonaktif supaya tidak muncul lagi sebagai pilihan;
        data lama yang memakainya tetap utuh.
    </p>
</div>

{{-- Formulir tambah/ubah dalam modal. Tanpa JavaScript, ?baru=1 atau ?ubah=id menampilkannya langsung di halaman. --}}
<dialog id="master-dialog" class="modal" aria-labelledby="master-dialog-title" @if ($openForm) open @endif>
    <div class="modal-head">
        <h2 id="master-dialog-title">{{ $record ? 'Ubah '.$def['singular'] : 'Tambah '.$def['singular'] }}</h2>
        <a href="{{ $closeUrl }}" class="modal-close" data-dialog-close aria-label="Tutup">&times;</a>
    </div>

    <form method="POST" action="{{ $formAction }}" class="form-grid modal-body">
        @csrf
        @if ($record) @method('PUT') @endif

        @foreach ($def['fields'] as $field => $f)
            <div>
                <label for="m-{{ $field }}">{{ $f['label'] }} @if ($f['optional'] ?? false)<span class="opt">(boleh dikosongkan)</span>@endif</label>
                <input type="text" id="m-{{ $field }}" name="{{ $field }}" value="{{ old($field, $record?->$field) }}"
                       placeholder="{{ $f['placeholder'] }}" autocomplete="off" @required(! ($f['optional'] ?? false))
                       @class(['is-invalid' => $errors->has($field)])>
                @include('partials.field-error', ['name' => $field])
            </div>
        @endforeach

        @if ($record)
            <label class="checkbox">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $record->is_active))>
                Aktif (muncul sebagai pilihan saat mencatat)
            </label>
        @endif

        <div class="actions modal-actions">
            <a href="{{ $closeUrl }}" class="btn btn-light" data-dialog-close>Batal</a>
            <button type="submit" class="btn btn-primary btn-lg">Simpan</button>
        </div>
    </form>
</dialog>
@endsection
