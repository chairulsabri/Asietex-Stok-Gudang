@extends('layouts.app')
@section('title', 'Tidak ditemukan')
@section('content')
<div class="card narrow">
    <h1>Halaman tidak ditemukan</h1>
    <p>Data yang Anda cari tidak ada atau alamatnya salah.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Ke halaman utama</a>
</div>
@endsection
