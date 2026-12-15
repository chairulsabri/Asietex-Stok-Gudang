@extends('layouts.app')
@section('title', 'Tidak diizinkan')
@section('content')
<div class="card narrow">
    <h1>Tidak diizinkan</h1>
    <p>{{ $exception->getMessage() ?: 'Anda tidak punya akses ke halaman ini.' }}</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">Ke halaman Stok Barang</a>
</div>
@endsection
