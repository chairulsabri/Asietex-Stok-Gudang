@extends('layouts.app')
@section('title', 'Atur Kata Sandi Baru')

@section('content')
<div class="login-wrap login-single">
    <section class="login-card">
        <h1>Atur kata sandi baru</h1>
        <p class="sub">Kata sandi minimal 8 karakter.</p>

        <form method="POST" action="{{ route('password.update') }}" class="form-grid">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required
                       autocomplete="username" @class(['is-invalid' => $errors->has('email')])>
                @include('partials.field-error', ['name' => 'email'])
            </div>
            <div>
                <label for="password">Kata sandi baru</label>
                <input type="password" id="password" name="password" required minlength="8" autofocus autocomplete="new-password"
                       @class(['is-invalid' => $errors->has('password')])>
                @include('partials.field-error', ['name' => 'password'])
            </div>
            <div>
                <label for="password_confirmation">Ulangi kata sandi baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block">Simpan Kata Sandi</button>
        </form>
    </section>
</div>
@endsection
