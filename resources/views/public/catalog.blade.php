@extends('layouts.public')

@section('title', $title)

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="eyebrow">{{ $kicker }}</div>
        <h1>{{ $title }}</h1>
        <p>{{ $desc }}</p>
    </div>
</section>

<section class="content-section">
    <div class="container">

        {{-- Filter kategori --}}
        @if (in_array($type, ['wisata', 'umkm']) && !empty($categories))
            <nav class="catalog-filters" aria-label="Filter kategori">

                <a class="chip {{ $selectedCategory === null ? 'active' : '' }}"
                   href="{{ $type === 'wisata' ? route('wisata.index') : route('umkm') }}"
                   @if ($selectedCategory === null) aria-current="true" @endif>
                    Semua
                </a>

                @foreach ($categories as $label => $value)
                    <a class="chip {{ $selectedCategory === $value ? 'active' : '' }}"
                       href="{{ $type === 'wisata'
                            ? route('wisata.index', ['category' => $value])
                            : route('umkm', ['category' => $value]) }}"
                       @if ($selectedCategory === $value) aria-current="true" @endif>
                        {{ $label }}
                    </a>
                @endforeach

            </nav>
        @endif

        {{-- Kondisi data kosong --}}
        @if ($items->isEmpty())

            <p class="catalog-empty">
                Belum ada data yang tersedia pada kategori ini.
            </p>

        {{-- Katalog UMKM --}}
        @elseif ($type === 'umkm')

            <div class="product-grid">
                @foreach ($items as $item)

                    @php
                        $image = $item->image;

                        $imageUrl = $image
                            ? (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://'])
                                ? $image
                                : asset($image))
                            : asset('images/placeholder.png');
                    @endphp

                    <article class="product-card">

                        <img
                            src="{{ $imageUrl }}"
                            alt="{{ $item->name }}"
                            loading="lazy"
                        >
                        <div>
                            <b>{{ $item->name }}</b>

                            <p>{{ $item->description }}</p>

                            <p style="margin-top: 8px">
                                <small>
                                    {{ $item->category }}
                                    ·
                                    {{ $item->owner }}
                                </small>
                            </p>
                        </div>

                    </article>
                @endforeach
            </div>

        {{-- Katalog wisata --}}
        @else

            <div class="cards">
                @foreach ($items as $item)

                    @php
                        $image = $item->image;

                        $imageUrl = $image
                            ? (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://'])
                                ? $image
                                : asset($image))
                            : asset('images/placeholder.png');
                    @endphp

                    <article class="photo-card">

                        <img
                            src="{{ $imageUrl }}"
                            alt="{{ $item->name }}"
                            loading="lazy"
                        >
                        <div class="photo-card-body">

                            <div class="card-meta">
                                <span>{{ $item->category }}</span>
                                <span>Somongari</span>
                            </div>

                            <h3>{{ $item->name }}</h3>

                            <p>{{ $item->description }}</p>

                            <p class="card-location">
                                📍 {{ $item->location }}
                            </p>

                            {{-- Layanan wisata --}}
                            <div class="service-booking-list">

                                <div class="service-booking-heading">
                                    LAYANAN WISATA TERSEDIA
                                </div>

                                @forelse ($item->services as $service)

                                    @if (auth()->check() && auth()->user()->isAdmin())

                                        <span class="booking-admin-note">
                                            Khusus akun pengunjung
                                        </span>

                                    @else

                                        <a
                                            class="text-link"
                                            href="{{ route('visitor.reservations.create', ['service' => $service->id]) }}">
                                            Pesan Layanan →
                                        </a>

                                    @endif

                                @empty

                                    <p class="service-unavailable">
                                        Belum ada layanan yang tersedia untuk destinasi ini.
                                    </p>

                                @endforelse

                            </div>

                        </div>
                    </article>
                @endforeach
            </div>

        @endif

        {{-- Pagination --}}
        @if ($items->hasPages())
            <div class="catalog-pagination">
                {{ $items->links('vendor.pagination.dewisoma') }}
            </div>
        @endif

    </div>
</section>
@endsection
