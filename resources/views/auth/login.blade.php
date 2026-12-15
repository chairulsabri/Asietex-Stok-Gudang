@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="login-wrap">
    <div class="card login-card">
        <h1>📦 Stok Gudang</h1>
        <p class="sub">Masuk untuk mencatat dan melihat stok</p>

        <form method="POST" action="{{ url('/login') }}" class="form-grid">
            @csrf
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       autocomplete="username" @class(['is-invalid' => $errors->has('email')])>
                @include('partials.field-error', ['name' => 'email'])
            </div>
            <div>
                <label for="password">Kata sandi</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
                @include('partials.field-error', ['name' => 'password'])
            </div>
            <label class="checkbox"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
            <button type="submit" class="btn btn-primary btn-lg">Masuk</button>
        </form>
    </div>
</div>
@endsection
