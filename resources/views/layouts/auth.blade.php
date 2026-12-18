<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title') — DEWISOMA</title>
    <link rel="stylesheet" href="{{ asset('css/dewisoma.css') }}">
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-brand">
            <a href="{{ route('home') }}" aria-label="DEWISOMA - Beranda">
                <img src="{{ asset('images/logo.png') }}" alt="DEWISOMA — Desa Wisata Somongari">
            </a>
        </div>

        @include('partials.flash')
        @yield('content')
    </div>
</div>
</body>
</html>
