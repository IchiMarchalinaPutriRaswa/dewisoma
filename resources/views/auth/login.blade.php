@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
    <h2>Selamat datang kembali.</h2>
    <p>Masuk untuk mengelola reservasi dan melihat informasi akun Anda.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username" placeholder="nama@email.com">
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required
                   autocomplete="current-password" placeholder="Masukkan password">
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field remember-field">
            <label>
                <input type="checkbox" name="remember" value="1">
                Ingat saya
            </label>
        </div>

        <button class="btn btn-primary" type="submit">Masuk ke DEWISOMA</button>
    </form>

    <div class="auth-foot">
        <span>Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></span>
        <a href="{{ route('password.request') }}">Lupa password?</a>
    </div>
@endsection
