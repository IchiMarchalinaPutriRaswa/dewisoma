@extends('layouts.panel')
@section('title', 'Profil Saya')
@section('crumb', 'PROFIL')
@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">AKUN PENGUNJUNG</div>
        <h1>Profil Saya.</h1>
        <p>Informasi akun yang digunakan untuk reservasi wisata.</p>
    </div>
</div>

<div class="panel panel-pad" style="max-width:700px">
    <form method="POST" action="{{ route('visitor.profile.update') }}">
        @csrf
        @method('PUT')
        <div class="form-field">
            <label for="name">Nama lengkap</label>
            <input id="name" name="name" required value="{{ old('name', $user->name) }}">
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="email">Email</label>
            <input id="email" value="{{ $user->email }}" disabled>
        </div>
        <div class="form-field">
            <label for="phone">Nomor WhatsApp</label>
            <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
            @error('phone')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <p class="form-help" style="margin:18px 0 10px"><b>Ubah password</b> (opsional — kosongkan jika tidak ingin mengubah)</p>
        <div class="form-field">
            <label for="current_password">Password saat ini</label>
            <input id="current_password" type="password" name="current_password" autocomplete="current-password">
            @error('current_password')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="password">Password baru</label>
            <input id="password" type="password" name="password" minlength="8" autocomplete="new-password">
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="password_confirmation">Konfirmasi password baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
        </div>
        <button class="btn btn-primary" type="submit">Simpan Profil</button>
    </form>
</div>
@endsection
