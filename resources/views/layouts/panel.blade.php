<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — DEWISOMA</title>
    <link rel="stylesheet" href="{{ asset('css/dewisoma.css') }}">
</head>
<body>
@php($user = auth()->user())

<div class="workspace">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <a href="{{ route('home') }}" aria-label="DEWISOMA - Beranda">
                <img class="brand-logo card" src="{{ asset('images/logo.png') }}" alt="DEWISOMA">
            </a>
        </div>

        @if ($user->isAdmin())
            <div class="sidebar-user">
                <small>AKUN YANG SEDANG LOGIN</small>
                <b>{{ $user->name }}</b>
                <span>Admin · Pengelola sistem</span>
            </div>

            <nav class="sidebar-nav" aria-label="Navigasi admin">
                <div class="nav-label">OVERVIEW</div>
                <a class="side-link @if(request()->routeIs('admin.dashboard')) active @endif"
                   href="{{ route('admin.dashboard') }}">Dashboard</a>

                <div class="nav-label">DATA MASTER</div>
                <a class="side-link @if(request()->routeIs('admin.destinations.*')) active @endif"
                   href="{{ route('admin.destinations.index') }}">Destinasi Wisata</a>
                <a class="side-link @if(request()->routeIs('admin.umkm.*')) active @endif"
                   href="{{ route('admin.umkm.index') }}">Pelaku Usaha &amp; UMKM</a>
                <a class="side-link @if(request()->routeIs('admin.services.*')) active @endif"
                   href="{{ route('admin.services.index') }}">Layanan Wisata</a>

                <div class="nav-label">RESERVASI</div>
                <a class="side-link @if(request()->routeIs('admin.reservations.*')) active @endif"
                   href="{{ route('admin.reservations.index') }}">Reservasi Wisata</a>
            </nav>
        @else
            <div class="sidebar-user">
                <small>AKUN PENGUNJUNG</small>
                <b>{{ $user->name }}</b>
                <span>Wisatawan terdaftar</span>
            </div>

            <nav class="sidebar-nav" aria-label="Navigasi pengunjung">
                <div class="nav-label">AKUN SAYA</div>
                <a class="side-link @if(request()->routeIs('visitor.dashboard')) active @endif"
                   href="{{ route('visitor.dashboard') }}">Dashboard</a>
                <a class="side-link @if(request()->routeIs('visitor.reservations.create')) active @endif"
                   href="{{ route('visitor.reservations.create') }}">Buat Reservasi</a>
                <a class="side-link @if(request()->routeIs('visitor.reservations.index')) active @endif"
                   href="{{ route('visitor.reservations.index') }}">Reservasi Saya</a>
                <a class="side-link @if(request()->routeIs('visitor.profile.*')) active @endif"
                   href="{{ route('visitor.profile.edit') }}">Profil Saya</a>
            </nav>
        @endif

        <div class="sidebar-bottom">
            Sistem Informasi Pengelolaan Desa Wisata
            <a href="{{ route('home') }}">Lihat website</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="linklike" type="submit">Logout</button>
            </form>
        </div>
    </aside>

    <section class="workspace-main">
        <header class="workspace-topbar">
            <div>
                <div class="breadcrumb">
                    DEWISOMA / {{ $user->isAdmin() ? 'INTERNAL' : 'PENGUNJUNG' }} / @yield('crumb', 'DASHBOARD')
                </div>
                <div class="topbar-title">@yield('title', 'Dashboard')</div>
            </div>

            <div class="topbar-user">
                <div class="topbar-user-text">
                    {{ $user->name }}
                    <small>{{ $user->isAdmin() ? 'Admin' : 'Pengunjung' }}</small>
                </div>
                <div class="avatar">{{ $user->initials }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline btn-small" type="submit">Logout</button>
                </form>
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
