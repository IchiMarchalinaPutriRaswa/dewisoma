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
        {{-- Komponen Vue.js: data diambil dari REST API Laravel (/api/{{ $type }}) --}}
        <div id="catalog" v-cloak
             data-endpoint="{{ url('/api/'.$type) }}"
             data-type="{{ $type }}"
             data-booking="{{ route('visitor.reservations.create') }}"
             data-placeholder="{{ asset('images/placeholder.png') }}">
            @verbatim
            <div class="catalog-toolbar">
                <input class="search-input" type="search" v-model="q" placeholder="⌕ Cari di halaman ini..." aria-label="Cari">
                <div class="chips" v-if="categories.length > 1">
                    <button type="button" class="chip" :class="{active: category === ''}" @click="category = ''">Semua</button>
                    <button type="button" class="chip" v-for="c in categories" :key="c" :class="{active: category === c}" @click="category = c">{{ c }}</button>
                </div>
            </div>

            <p class="catalog-empty" v-if="loading">Memuat data…</p>
            <p class="catalog-empty" v-else-if="error">Data belum dapat dimuat. Muat ulang halaman untuk mencoba lagi.</p>
            <p class="catalog-empty" v-else-if="!visible.length">Tidak ada data yang cocok dengan pencarian Anda.</p>

            <div class="product-grid" v-else-if="type === 'umkm'">
                <article class="product-card" v-for="i in visible" :key="i.id">
                    <img :src="i.image_url" :alt="i.name" loading="lazy" @error="fallback">
                    <div>
                        <b>{{ i.name }}</b>
                        <p>{{ i.description }}</p>
                        <p style="margin-top:8px"><small>{{ i.category }} · {{ i.owner }}</small></p>
                    </div>
                </article>
            </div>

            <div class="cards" v-else>
                <article class="photo-card" v-for="i in visible" :key="i.id">
                    <img :src="i.image_url" :alt="i.name" loading="lazy" @error="fallback">
                    <div class="photo-card-body">
                        <div class="card-meta">
                            <span>{{ i.category }}</span>
                            <span v-if="type === 'services'" class="card-price">{{ i.price_formatted }}/{{ i.unit }}</span>
                            <span v-else>Somongari</span>
                        </div>
                        <h3>{{ i.name }}</h3>
                        <p>{{ i.description }}</p>
                        <a v-if="type === 'services'" class="text-link" :href="booking + '?service=' + i.id">Pesan layanan <span>→</span></a>
                        <p v-else-if="i.location" style="margin-top:10px"><small>📍 {{ i.location }}</small></p>
                    </div>
                </article>
            </div>
            @endverbatim
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/vue@3.5.13/dist/vue.global.prod.js"></script>
<script>
    const el = document.getElementById('catalog');
    const { createApp, ref, computed, watch, onMounted } = Vue;

    createApp({
        setup() {
            const type = el.dataset.type;
            const endpoint = el.dataset.endpoint;
            const booking = el.dataset.booking;
            const placeholder = el.dataset.placeholder;

            const items = ref([]);
            const q = ref('');
            const category = ref('');
            const loading = ref(true);
            const error = ref(false);
            let timer = null;

            async function load() {
                loading.value = true;
                error.value = false;
                try {
                    const res = await fetch(endpoint + '?q=' + encodeURIComponent(q.value), {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    items.value = (await res.json()).data;
                } catch (e) {
                    error.value = true;
                } finally {
                    loading.value = false;
                }
            }

            // Pencarian memanggil API (debounce 300 ms).
            watch(q, () => { clearTimeout(timer); timer = setTimeout(load, 300); });
            onMounted(load);

            const categories = computed(() => [...new Set(items.value.map(i => i.category))]);
            const visible = computed(() => category.value
                ? items.value.filter(i => i.category === category.value)
                : items.value);

            const fallback = (e) => { e.target.onerror = null; e.target.src = placeholder; };

            return { type, booking, q, category, loading, error, categories, visible, fallback };
        },
    }).mount('#catalog');
</script>
@endpush
