@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="login-wrap">
    <section class="login-hero">
        <img src="{{ asset('images/asietex-logo.png') }}" alt="PT. Asietex Sinar Indopratama" class="login-logo">
        <h2>Stok gudang yang bisa dipercaya</h2>
        <ul>
            <li>@include('partials.icon', ['name' => 'check']) Stok tidak pernah minus</li>
            <li>@include('partials.icon', ['name' => 'check']) Setiap angka bisa ditelusuri siapa yang mencatat</li>
            <li>@include('partials.icon', ['name' => 'check']) Rekap bulanan otomatis</li>
        </ul>
    </section>

    <section class="login-card">
        <h1>Selamat datang</h1>
        <p class="sub">Masuk untuk mencatat dan melihat stok gudang</p>

        <form method="POST" action="{{ url('/login') }}" class="form-grid">
            @csrf
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       autocomplete="username" placeholder="nama@tokoatk.test" @class(['is-invalid' => $errors->has('email')])>
                @include('partials.field-error', ['name' => 'email'])
            </div>
            <div>
                <label for="password">Kata sandi</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
                @include('partials.field-error', ['name' => 'password'])
            </div>
            <div class="login-row">
                <label class="checkbox"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
                <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block">Masuk</button>
        </form>
    </section>
</div>
@endsection
