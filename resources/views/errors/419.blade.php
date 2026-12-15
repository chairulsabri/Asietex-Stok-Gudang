@extends('layouts.app')
@section('title', 'Halaman kedaluwarsa')
@section('content')
<div class="card narrow">
    <h1>Halaman sudah terlalu lama dibuka</h1>
    <p>Data <strong>belum</strong> tersimpan. Kembali ke halaman sebelumnya, muat ulang (refresh), lalu isi dan simpan lagi.</p>
    <a href="{{ url()->previous() }}" class="btn btn-primary">Kembali</a>
</div>
@endsection
