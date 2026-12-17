@extends('layouts.auth')
@section('title', 'Reset Password')
@section('content')
    <h2>Buat password baru.</h2>
    <p>Masukkan password baru untuk akun Anda.</p>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="form-field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="password">Password baru</label>
            <input id="password" name="password" type="password" minlength="8" required placeholder="Minimal 8 karakter">
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="password_confirmation">Konfirmasi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required>
        </div>
        <button class="btn btn-primary" type="submit">Simpan Password Baru</button>
    </form>
@endsection
