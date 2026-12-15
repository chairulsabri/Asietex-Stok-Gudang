@extends('layouts.app')
@section('title', 'Petugas')

@section('content')
<div class="page-head">
    <div>
        <h1>Akun Petugas</h1>
        <p>Setiap petugas punya akun sendiri, supaya setiap transaksi tercatat atas nama orang yang menginput.</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Tambah Akun</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th class="num">Transaksi Dicatat</th><th></th></tr></thead>
            <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->roleLabel() }}</td>
                    <td>@if ($user->is_active)<span class="badge badge-ok">Aktif</span>@else<span class="badge badge-gray">Nonaktif</span>@endif</td>
                    <td class="num"><a href="{{ route('movements.index', ['user' => $user->id]) }}">{{ angka($user->movements_count) }}</a></td>
                    <td><a href="{{ route('users.edit', $user) }}" class="btn btn-light btn-sm">Ubah</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <p class="muted small" style="margin-top:.75rem">Akun tidak bisa dihapus supaya nama pencatat di riwayat tetap ada. Untuk petugas yang sudah berhenti, ubah statusnya menjadi Nonaktif.</p>
</div>
@endsection
