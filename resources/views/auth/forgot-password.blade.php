@extends('layouts.app')
@section('title', 'Lupa Kata Sandi')

@section('content')
<div class="login-wrap login-single">
    <section class="login-card">
        <h1>Lupa kata sandi</h1>
        <p class="sub">Masukkan email akun Anda. Kami kirimkan tautan untuk membuat kata sandi baru.</p>

        <form method="POST" action="{{ route('password.email') }}" class="form-grid">
            @csrf
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       autocomplete="username" @class(['is-invalid' => $errors->has('email')])>
                @include('partials.field-error', ['name' => 'email'])
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block">Kirim Tautan</button>
            <p class="small muted">Tidak menerima email? Minta pemilik toko mengganti kata sandi Anda di menu Petugas.</p>
            <a href="{{ route('login') }}">&larr; Kembali ke halaman masuk</a>
        </form>
    </section>
</div>
@endsection
