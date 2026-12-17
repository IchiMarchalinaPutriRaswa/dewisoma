<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DEWISOMA') — Desa Wisata Somongari</title>
    <meta name="description" content="DEWISOMA — Sistem Informasi Pengelolaan Desa Wisata Somongari.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dewisoma.css') }}">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="{{ route('home') }}">
            <img class="brand-logo" src="{{ asset('images/logo.png') }}" alt="DEWISOMA — Desa Wisata Somongari">
        </a>
        <nav class="public-nav" id="publicNav">
            <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Beranda</a>
            <a href="{{ route('profile') }}" @class(['active' => request()->routeIs('profile')])>Profil Desa</a>
            <a href="{{ route('destinations') }}" @class(['active' => request()->routeIs('destinations')])>Destinasi</a>
            <a href="{{ route('umkm') }}" @class(['active' => request()->routeIs('umkm')])>UMKM</a>
            <a href="{{ route('services') }}" @class(['active' => request()->routeIs('services')])>Layanan Wisata</a>
        </nav>
        <div class="header-actions">
            @guest
                <a class="btn btn-outline" href="{{ route('login') }}">Masuk</a>
                <a class="btn btn-primary" href="{{ route('register') }}">Daftar</a>
            @else
                @if (auth()->user()->isAdmin())
                    <a class="btn btn-outline" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                @else
                    <a class="btn btn-outline" href="{{ route('visitor.dashboard') }}">Akun Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-primary" type="submit">Logout</button>
                </form>
            @endguest
        </div>
        <button class="mobile-menu" type="button" aria-label="Buka menu" onclick="document.getElementById('publicNav').classList.toggle('open')">☰</button>
    </div>
</header>

@if (session('success') || session('error'))
    <div class="container public-flash">@include('partials.flash')</div>
@endif

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="brand"><img class="brand-logo card" src="{{ asset('images/logo.png') }}" alt="DEWISOMA — Desa Wisata Somongari"></div>
                <p style="max-width:330px;margin-top:17px">Ruang informasi dan pengelolaan potensi Desa Wisata Somongari, Kecamatan Kaligesing, Kabupaten Purworejo.</p>
            </div>
            <div>
                <h4>JELAJAHI</h4>
                <p><a href="{{ route('profile') }}">Profil Desa</a><br><a href="{{ route('destinations') }}">Destinasi Wisata</a><br><a href="{{ route('umkm') }}">UMKM Lokal</a></p>
            </div>
            <div>
                <h4>LAYANAN</h4>
                <p><a href="{{ route('services') }}">Paket &amp; Layanan Wisata</a><br><a href="{{ route('visitor.reservations.create') }}">Reservasi Wisata</a><br><a href="{{ route('login') }}">Masuk Pengunjung</a></p>
            </div>
        </div>
        <div class="footer-bottom">© {{ date('Y') }} DEWISOMA · Sistem Informasi Pengelolaan Desa Wisata. Foto dokumentasi eksternal digunakan untuk kebutuhan desain dan perlu izin sebelum publikasi.</div>
    </div>
</footer>
@stack('scripts')
</body>
</html>
