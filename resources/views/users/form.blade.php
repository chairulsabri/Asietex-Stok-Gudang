@php($editing = $user->exists)
@extends('layouts.app')
@section('title', $editing ? 'Ubah Akun' : 'Tambah Akun')

@section('content')
<div class="page-head"><div><h1>{{ $editing ? 'Ubah Akun '.$user->name : 'Tambah Akun' }}</h1></div></div>

<div class="card narrow">
    <form method="POST" action="{{ $editing ? route('users.update', $user) : route('users.store') }}" class="form-grid">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div>
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="100" @class(['is-invalid' => $errors->has('name')])>
            @include('partials.field-error', ['name' => 'name'])
        </div>
        <div>
            <label for="email">Email (untuk masuk)</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="100" @class(['is-invalid' => $errors->has('email')])>
            @include('partials.field-error', ['name' => 'email'])
        </div>
        <div class="form-row">
            <div>
                <label for="role">Peran</label>
                <select id="role" name="role">
                    <option value="petugas" @selected(old('role', $user->role) === 'petugas')>Petugas — mencatat transaksi</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Pemilik — semua akses</option>
                </select>
            </div>
            @if ($editing)
                <div>
                    <label for="is_active">Status</label>
                    <select id="is_active" name="is_active">
                        <option value="1" @selected((string) old('is_active', (int) $user->is_active) === '1')>Aktif</option>
                        <option value="0" @selected((string) old('is_active', (int) $user->is_active) === '0')>Nonaktif (tidak bisa masuk)</option>
                    </select>
                </div>
            @endif
        </div>
        <div>
            <label for="password">{{ $editing ? 'Kata sandi baru' : 'Kata sandi' }} @if ($editing)<span class="opt">(kosongkan kalau tidak diganti)</span>@endif</label>
            <input type="password" id="password" name="password" minlength="8" @required(! $editing) autocomplete="new-password"
                   @class(['is-invalid' => $errors->has('password')])>
            <div class="hint">Minimal 8 karakter.</div>
            @include('partials.field-error', ['name' => 'password'])
        </div>
        <div class="actions">
            <button type="submit" class="btn btn-primary btn-lg">Simpan</button>
            <a href="{{ route('users.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>
@endsection
