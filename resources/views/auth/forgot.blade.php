@extends('layouts.auth')
@section('title', 'Lupa Password')
@section('content')
    <h2>Atur ulang password.</h2>
    <p>Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat password baru.</p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="form-field">
            <label for="email">Email terdaftar</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <button class="btn btn-primary" type="submit">Kirim Tautan Reset</button>
    </form>

    @if (config('mail.default') === 'log')
        <div class="demo-note">Mode pengembangan: email tidak benar-benar dikirim. Buka <b>storage/logs/laravel.log</b> untuk melihat tautan reset.</div>
    @endif

    <div class="auth-foot"><a href="{{ route('login') }}">← Kembali ke login</a></div>
@endsection
