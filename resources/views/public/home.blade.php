@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="eyebrow">DESA WISATA · KALIGESING · PURWOREJO</div>

            <h1 class="serif">
                Temukan Cerita,<br>
                Alam &amp; Budaya<br>
                Somongari.
            </h1>

            <p>
                Jelajahi potensi Desa Wisata Somongari melalui destinasi alam,
                jejak sejarah, tradisi budaya, serta produk lokal yang tumbuh
                bersama masyarakat.
            </p>

            <div class="hero-actions">
                <a class="btn btn-primary" href="{{ route('wisata.index') }}">
                    Jelajahi Wisata ↗
                </a>
                <a class="btn btn-outline" href="{{ route('profile') }}">
                    Tentang Somongari
                </a>
            </div>

            <div class="hero-note">
                <span><i class="dot"></i> Alam &amp; budaya lokal</span>
                <span><i class="dot"></i> Pengalaman desa</span>
                <span><i class="dot"></i> Produk masyarakat</span>
            </div>
        </div>
    </div>
</section>

{{-- DESTINASI WISATA --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="eyebrow">JELAJAHI SOMONGARI</div>
                <h2>Jelajahi potensi wisata Somongari.</h2>
            </div>

            <a class="btn btn-outline" href="{{ route('wisata.index') }}">
                Semua Wisata →
            </a>
        </div>

        <div class="cards">
            @foreach ($destinations as $d)

                @php
                    $destinationImage = $d->image;

                    $destinationImageUrl = $destinationImage
                        ? (\Illuminate\Support\Str::startsWith(
                            $destinationImage,
                            ['http://', 'https://']
                        )
                            ? $destinationImage
                            : asset($destinationImage))
                        : asset('images/placeholder.png');
                @endphp

                <article class="photo-card">
                    <img
                        src="{{ $destinationImageUrl }}"
                        alt="{{ $d->name }}"
                        loading="lazy"
                    >

                    <div class="photo-card-body">
                        <div class="card-meta">
                            <span>{{ $d->category }}</span>
                            <span>Somongari</span>
                        </div>

                        <h3>{{ $d->name }}</h3>

                        <p>{{ $d->description }}</p>

                        {{-- PESAN LAYANAN --}}
                        @if ($d->services->isNotEmpty())
                            <div class="home-service-list">
                                @foreach ($d->services as $service)

                                    @if (auth()->check() && auth()->user()->isAdmin())

                                        <span class="booking-admin-note">
                                            Khusus akun pengunjung
                                        </span>

                                    @else

                                        <a
                                            class="text-link"
                                            href="{{ route('visitor.reservations.create', ['service' => $service->id]) }}"
                                        >
                                            Pesan layanan →
                                        </a>

                                    @endif

                                @endforeach
                            </div>
                        @else
                            <p class="service-unavailable">
                                Layanan belum tersedia.
                            </p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- PROFIL SINGKAT DESA --}}
<section class="section split-section">
    <div class="container split-grid">
        <div class="split-image">
            <img
                src="{{ asset('images/jolenan.jpg') }}"
                alt="Festival Jolenan Somongari"
                style="width:100%;height:100%;object-fit:cover"
            >
        </div>

        <div class="split-copy">
            <div class="eyebrow">MENGENAL SOMONGARI</div>

            <h2>Desa dengan alam, tradisi, dan cerita.</h2>

            <p>
                Somongari dikenal memiliki potensi wisata alam, budaya,
                dan sejarah. Tradisi Jolenan menjadi salah satu identitas
                budaya masyarakat, sementara Memorial House W.R. Soepratman
                mengingatkan pengunjung pada jejak sejarah dari desa ini.
            </p>

            <div class="feature-list">
                <div class="feature">
                    <div>
                        <b>Jelajah alam</b>
                        <small>
                            Menikmati kawasan alam dan jalur wisata desa.
                        </small>
                    </div>
                </div>

                <div class="feature">
                    <div>
                        <b>Jejak budaya</b>
                        <small>
                            Mengenal tradisi Jolenan dan kehidupan masyarakat.
                        </small>
                    </div>
                </div>

                <div class="feature">
                    <div>
                        <b>Wisata sejarah</b>
                        <small>
                            Mengunjungi jejak sejarah W.R. Soepratman.
                        </small>
                    </div>
                </div>
            </div>

            <a class="btn btn-primary" href="{{ route('profile') }}">
                Kenali Desa Somongari →
            </a>
        </div>
    </div>
</section>

{{-- UMKM --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="eyebrow">POTENSI LOKAL</div>
                <h2>Hasil bumi dan karya warga.</h2>
            </div>

            <a class="btn btn-outline" href="{{ route('umkm') }}">
                Lihat Potensi UMKM →
            </a>
        </div>

        <div class="product-grid">
            @foreach ($umkms as $u)

                @php
                    $umkmImage = $u->image;

                    $umkmImageUrl = $umkmImage
                        ? (\Illuminate\Support\Str::startsWith(
                            $umkmImage,
                            ['http://', 'https://']
                        )
                            ? $umkmImage
                            : asset($umkmImage))
                        : asset('images/placeholder.png');
                @endphp

                <article class="product-card">
                    <img
                        src="{{ $umkmImageUrl }}"
                        alt="{{ $u->name }}"
                        loading="lazy"
                    >

                    <div>
                        <b>{{ $u->name }}</b>
                        <p>{{ $u->description }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- CALL TO ACTION --}}
<section class="section" style="padding-top:0">
    <div class="container">
        <div class="cta">
            <div>
                <div class="eyebrow" style="color:#c7d9c9">
                    RENCANAKAN KUNJUNGAN
                </div>

                <h2>Jelajahi Somongari bersama kami.</h2>

                <p>
                    Temukan destinasi, lihat layanan wisata terkait,
                    dan ajukan reservasi melalui DEWISOMA.
                </p>
            </div>

            <a class="btn" href="{{ route('wisata.index') }}">
                Jelajahi Wisata →
            </a>
        </div>
    </div>
</section>
@endsection
