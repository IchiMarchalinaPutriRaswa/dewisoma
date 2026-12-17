@extends('layouts.auth')
@section('title', 'Daftar')
@section('content')
    <h2>Buat akun pengunjung.</h2>
    <p>Daftar untuk melakukan reservasi dan memantau kunjungan Anda.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-field">
            <label for="name">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap">
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="nama@email.com">
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="phone">Nomor WhatsApp</label>
            <input id="phone" name="phone" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx">
            @error('phone')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" minlength="8" required placeholder="Minimal 8 karakter">
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="password_confirmation">Konfirmasi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required placeholder="Ulangi password">
        </div>
        <button class="btn btn-primary" type="submit">Buat Akun Pengunjung →</button>
    </form>

    <div class="auth-foot">
        <span>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></span>
        <span>Daftar hanya untuk Pengunjung.</span>
    </div>
@endsection
