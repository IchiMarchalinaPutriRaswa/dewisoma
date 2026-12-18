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
        {{-- Filter kategori hanya ditampilkan untuk Destinasi dan UMKM. --}}
        @if ($type !== 'services' && !empty($categories))
            <nav class="catalog-filters" aria-label="Filter kategori">
                <a
                    class="chip {{ $selectedCategory === null ? 'active' : '' }}"
                    href="{{ route($type) }}"
                    @if ($selectedCategory === null) aria-current="true" @endif
                >Semua</a>

                @foreach ($categories as $label => $value)
                    <a
                        class="chip {{ $selectedCategory === $value ? 'active' : '' }}"
                        href="{{ route($type, ['category' => $value]) }}"
                        @if ($selectedCategory === $value) aria-current="true" @endif
                    >{{ $label }}</a>
                @endforeach
            </nav>
        @endif

        @if ($items->isEmpty())
            <p class="catalog-empty">Belum ada data yang tersedia pada kategori ini.</p>
        @elseif ($type === 'umkm')
            <div class="product-grid">
                @foreach ($items as $item)
                    <article class="product-card">
                        <img
                            src="{{ $item->image_url }}"
                            alt="{{ $item->name }}"
                            loading="lazy"
                        >
                        <div>
                            <b>{{ $item->name }}</b>
                            <p>{{ $item->description }}</p>
                            <p style="margin-top:8px">
                                <small>{{ $item->category }} · {{ $item->owner }}</small>
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="cards">
                @foreach ($items as $item)
                    <article class="photo-card">
                        <img
                            src="{{ $item->image_url }}"
                            alt="{{ $item->name }}"
                            loading="lazy"
                        >
                        <div class="photo-card-body">
                            <div class="card-meta">
                                <span>{{ $item->category }}</span>
                                @if ($type === 'services')
                                    <span class="card-price">{{ $item->price_formatted }}/{{ $item->unit }}</span>
                                @else
                                    <span>Somongari</span>
                                @endif
                            </div>
                            <h3>{{ $item->name }}</h3>
                            <p>{{ $item->description }}</p>

                            @if ($type === 'services')
                                <a class="text-link" href="{{ route('visitor.reservations.create', ['service' => $item->id]) }}">
                                    Pesan layanan <span>→</span>
                                </a>
                            @elseif ($type === 'destinations')
                                <p style="margin-top:10px"><small>📍 {{ $item->location }}</small></p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        @if ($items->hasPages())
            <div class="catalog-pagination">
                {{ $items->links('vendor.pagination.dewisoma') }}
            </div>
        @endif
    </div>
</section>
@endsection
