<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title') — DEWISOMA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dewisoma.css') }}">
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <a class="brand" href="{{ route('home') }}"><img class="brand-logo card" src="{{ asset('images/logo.png') }}" alt="DEWISOMA — Desa Wisata Somongari"></a>
        @include('partials.flash')
        @yield('content')
    </div>
</div>
</body>
</html>
