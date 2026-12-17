@extends('layouts.public')
@section('title', 'Beranda')
@section('content')
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="eyebrow">DESA WISATA · KALIGESING · PURWOREJO</div>
            <h1 class="serif">Temukan Cerita,<br>Alam &amp; Budaya<br>Somongari.</h1>
            <p>Jelajahi potensi Desa Wisata Somongari melalui destinasi alam, jejak sejarah, tradisi budaya, serta produk lokal yang tumbuh bersama masyarakat.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="{{ route('destinations') }}">Jelajahi Destinasi ↗</a>
                <a class="btn btn-outline" href="{{ route('profile') }}">Tentang Somongari</a>
            </div>
            <div class="hero-note">
                <span><i class="dot"></i> Alam &amp; budaya lokal</span>
                <span><i class="dot"></i> Pengalaman desa</span>
                <span><i class="dot"></i> Produk masyarakat</span>
            </div>
        </div>
    </div>
</section>

<div class="intro-strip">
    <div class="container strip-inner">
        <div class="strip-item"><b>{{ $destinationCount }}+</b><span>Informasi destinasi dan potensi wisata</span></div>
        <div class="strip-item"><b>{{ $umkmCount }}+</b><span>Potensi produk dan UMKM lokal</span></div>
        <div class="strip-item"><b>{{ $serviceCount }}+</b><span>Layanan wisata yang dapat dijelajahi</span></div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div><div class="eyebrow">JELAJAHI SOMONGARI</div><h2>Tempat yang layak dikenang.</h2></div>
            <a class="btn btn-outline" href="{{ route('destinations') }}">Semua Destinasi →</a>
        </div>
        <div class="cards">
            @foreach ($destinations as $d)
                <article class="photo-card">
                    <img src="{{ $d->image_url }}" alt="{{ $d->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}'">
                    <div class="photo-card-body">
                        <div class="card-meta"><span>{{ $d->category }}</span><span>Somongari</span></div>
                        <h3>{{ $d->name }}</h3>
                        <p>{{ $d->description }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section split-section">
    <div class="container split-grid">
        <div class="split-image"><img src="{{ asset('images/jolenan.jpg') }}" alt="Festival Jolenan Somongari" style="width:100%;height:100%;object-fit:cover"></div>
        <div class="split-copy">
            <div class="eyebrow">MENGENAL SOMONGARI</div>
            <h2>Desa dengan alam, tradisi, dan cerita.</h2>
            <p>Somongari dikenal memiliki potensi wisata alam, budaya, dan sejarah. Tradisi Jolenan menjadi salah satu identitas budaya masyarakat, sementara Memorial House W.R. Soepratman mengingatkan pengunjung pada jejak sejarah dari desa ini.</p>
            <div class="feature-list">
                <div class="feature"><div class="feature-icon">⌖</div><div><b>Jelajah alam</b><small>Menikmati kawasan alam dan jalur wisata desa.</small></div></div>
                <div class="feature"><div class="feature-icon">✺</div><div><b>Jejak budaya</b><small>Mengenal tradisi Jolenan dan kehidupan masyarakat.</small></div></div>
                <div class="feature"><div class="feature-icon">♫</div><div><b>Wisata sejarah</b><small>Mengunjungi jejak sejarah W.R. Soepratman.</small></div></div>
            </div>
            <a class="btn btn-primary" href="{{ route('profile') }}">Kenali Desa Somongari →</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div><div class="eyebrow">POTENSI LOKAL</div><h2>Hasil bumi dan karya warga.</h2></div>
            <a class="btn btn-outline" href="{{ route('umkm') }}">Lihat Potensi UMKM →</a>
        </div>
        <div class="product-grid">
            @foreach ($umkms as $u)
                <article class="product-card">
                    <img src="{{ $u->image_url }}" alt="{{ $u->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}'">
                    <div><b>{{ $u->name }}</b><p>{{ $u->description }}</p></div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="container">
        <div class="cta">
            <div>
                <div class="eyebrow" style="color:#c7d9c9">RENCANAKAN KUNJUNGAN</div>
                <h2>Jelajahi Somongari bersama kami.</h2>
                <p>Lihat layanan wisata yang tersedia dan ajukan reservasi melalui DEWISOMA.</p>
            </div>
            <a class="btn" href="{{ route('services') }}">Lihat Layanan Wisata →</a>
        </div>
    </div>
</section>
@endsection
