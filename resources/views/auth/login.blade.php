@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
    <h2>Selamat datang kembali.</h2>
    <p>Masuk untuk mengelola reservasi dan melihat informasi akun Anda.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required placeholder="Masukkan password">
        </div>
        <div class="form-field">
            <label style="display:flex;gap:8px;align-items:center;font-weight:600"><input type="checkbox" name="remember" value="1" style="width:auto"> Ingat saya</label>
        </div>
        <button class="btn btn-primary" type="submit">Masuk ke DEWISOMA →</button>
    </form>

    <div class="auth-foot">
        <span>Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></span>
        <a href="{{ route('password.request') }}">Lupa password?</a>
    </div>

    @if (app()->environment('local'))
        <div class="demo-note">
            <b>Akun demo (hasil seeder):</b><br>
            Admin: admin@dewisoma.id / Admin123!<br>
            Pengunjung: pengunjung@demo.id / Pengunjung123!
        </div>
    @endif
@endsection
