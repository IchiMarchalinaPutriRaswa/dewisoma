<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — DEWISOMA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dewisoma.css') }}">
</head>
<body>
@php($user = auth()->user())
<div class="workspace">
    <aside class="sidebar">
        <div class="sidebar-brand"><img class="brand-logo card" src="{{ asset('images/logo.png') }}" alt="DEWISOMA"></div>

        @if ($user->isAdmin())
            <div class="sidebar-user"><small>AKUN YANG SEDANG LOGIN</small><b>{{ $user->name }}</b><span>Admin · Pengelola sistem</span></div>
            <nav class="sidebar-nav">
                <div class="nav-label">OVERVIEW</div>
                <a class="side-link @if(request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}"><span>▦</span>Dashboard</a>
                <div class="nav-label">DATA MASTER</div>
                <a class="side-link @if(request()->routeIs('admin.destinations.*')) active @endif" href="{{ route('admin.destinations.index') }}"><span>⌖</span>Destinasi Wisata</a>
                <a class="side-link @if(request()->routeIs('admin.umkm.*')) active @endif" href="{{ route('admin.umkm.index') }}"><span>♧</span>Pelaku Usaha &amp; UMKM</a>
                <a class="side-link @if(request()->routeIs('admin.services.*')) active @endif" href="{{ route('admin.services.index') }}"><span>◇</span>Layanan Wisata</a>
                <div class="nav-label">RESERVASI</div>
                <a class="side-link @if(request()->routeIs('admin.reservations.*')) active @endif" href="{{ route('admin.reservations.index') }}"><span>▤</span>Reservasi Wisata</a>
            </nav>
        @else
            <div class="sidebar-user"><small>AKUN PENGUNJUNG</small><b>{{ $user->name }}</b><span>Wisatawan terdaftar</span></div>
            <nav class="sidebar-nav">
                <div class="nav-label">AKUN SAYA</div>
                <a class="side-link @if(request()->routeIs('visitor.dashboard')) active @endif" href="{{ route('visitor.dashboard') }}"><span>▦</span>Dashboard</a>
                <a class="side-link @if(request()->routeIs('visitor.reservations.create')) active @endif" href="{{ route('visitor.reservations.create') }}"><span>＋</span>Buat Reservasi</a>
                <a class="side-link @if(request()->routeIs('visitor.reservations.index')) active @endif" href="{{ route('visitor.reservations.index') }}"><span>▤</span>Reservasi Saya</a>
                <a class="side-link @if(request()->routeIs('visitor.profile.*')) active @endif" href="{{ route('visitor.profile.edit') }}"><span>♙</span>Profil Saya</a>
            </nav>
        @endif

        <div class="sidebar-bottom">
            Sistem Informasi Pengelolaan Desa Wisata<br>
            <a href="{{ route('home') }}" style="color:#e5eee5;font-weight:700">↗ Lihat website</a><br>
            <form class="inline-form" method="POST" action="{{ route('logout') }}">@csrf<button class="linklike" type="submit">↪ Logout</button></form>
        </div>
    </aside>

    <section class="workspace-main">
        <header class="workspace-topbar">
            <div>
                <div class="breadcrumb">DEWISOMA / {{ $user->isAdmin() ? 'INTERNAL' : 'PENGUNJUNG' }} / @yield('crumb', 'DASHBOARD')</div>
                <div class="topbar-title">@yield('title', 'Dashboard')</div>
            </div>
            <div class="topbar-user">
                <div class="topbar-user-text">{{ $user->name }}<small>{{ $user->isAdmin() ? 'Admin' : 'Pengunjung' }}</small></div>
                <div class="avatar">{{ $user->initials }}</div>
                <form class="inline-form" method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline btn-small" type="submit">↪ Logout</button></form>
            </div>
        </header>

        <main class="workspace-content">
            @include('partials.flash')
            @yield('content')
        </main>
    </section>
</div>
@stack('scripts')
</body>
</html>
