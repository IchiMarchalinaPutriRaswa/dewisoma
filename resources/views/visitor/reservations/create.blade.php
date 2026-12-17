@extends('layouts.panel')
@section('title', 'Buat Reservasi')
@section('crumb', 'BUAT RESERVASI')
@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">RESERVASI PENGUNJUNG</div>
        <h1>Rencanakan kunjungan Anda.</h1>
        <p>Pilih layanan wisata dan isi informasi kunjungan. Admin akan memproses pengajuan Anda.</p>
    </div>
</div>

<div class="panel" style="max-width:760px">
    <div class="panel-head">
        <div><h3>Formulir Reservasi Wisata</h3><p>Pastikan data kontak dan tanggal kunjungan sudah benar.</p></div>
    </div>

    @if ($services->isEmpty())
        <div class="panel-pad"><p class="table-empty">Belum ada layanan wisata yang tersedia. Silakan coba lagi nanti.</p></div>
    @else
    {{-- Vue.js: estimasi biaya dihitung langsung di browser; total final tetap dihitung server. --}}
    <div class="panel-pad" id="booking" v-cloak>
        <form method="POST" action="{{ route('visitor.reservations.store') }}" class="reservation-form">
            @csrf
            <div class="form-field">
                <label for="visitor">Nama pengunjung</label>
                <input id="visitor" name="visitor" required value="{{ old('visitor', auth()->user()->name) }}">
                @error('visitor')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-field">
                <label for="email">Email</label>
                <input id="email" type="email" value="{{ auth()->user()->email }}" readonly>
            </div>
            <div class="form-field">
                <label for="service_id">Layanan wisata</label>
                <select id="service_id" name="service_id" v-model.number="serviceId" required>
                    <option v-for="s in services" :key="s.id" :value="s.id">@{{ s.name }} — @{{ rupiah(s.price) }}/@{{ s.unit }}</option>
                </select>
                @error('service_id')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-field">
                <label for="visit_date">Tanggal kunjungan</label>
                <input id="visit_date" type="date" name="visit_date" min="{{ now()->toDateString() }}" value="{{ old('visit_date') }}" required>
                @error('visit_date')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-field">
                <label for="people">Jumlah pengunjung</label>
                <input id="people" type="number" name="people" min="1" max="100" v-model.number="people" required>
                @error('people')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-field">
                <label for="phone">Nomor WhatsApp</label>
                <input id="phone" name="phone" required value="{{ old('phone', auth()->user()->phone) }}">
                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-field full">
                <label for="note">Catatan tambahan</label>
                <textarea id="note" name="note" placeholder="Contoh: kebutuhan kunjungan, rombongan, atau pertanyaan.">{{ old('note') }}</textarea>
                @error('note')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-field full est-box">
                <label>Estimasi biaya</label>
                <b>@{{ rupiah(total) }}</b>
                <small>Biaya akhir dikonfirmasi oleh pengelola.</small>
            </div>
            <div class="form-field full">
                <button class="btn btn-primary" type="submit">Kirim Pengajuan Reservasi →</button>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection

@if ($services->isNotEmpty())
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/vue@3.5.13/dist/vue.global.prod.js"></script>
<script>
    const { createApp, ref, computed } = Vue;

    createApp({
        setup() {
            const services = @json($services);
            const serviceId = ref(@json($selected));
            const people = ref(@json((int) old('people', 2)));

            const current = computed(() => services.find(s => s.id === serviceId.value));
            const total = computed(() => (current.value ? current.value.price : 0) * (Number(people.value) || 0));
            const rupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n || 0);

            return { services, serviceId, people, total, rupiah };
        },
    }).mount('#booking');
</script>
@endpush
@endif
