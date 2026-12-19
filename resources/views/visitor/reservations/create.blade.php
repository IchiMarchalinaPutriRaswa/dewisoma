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
    <div class="panel-pad">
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
                <select id="service_id" name="service_id" required>
                    @foreach ($services as $service)
                        <option
                            value="{{ $service->id }}"
                            data-price="{{ $service->price }}"
                            @selected((int) $selected === $service->id)
                        >
                            {{ $service->name }} — {{ $service->price_formatted }}/{{ $service->unit }}
                        </option>
                    @endforeach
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
                <input id="people" type="number" name="people" min="1" max="100" value="{{ old('people', 2) }}" required>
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
                <b id="estimated-total">Rp 0</b>
                <small>Biaya akhir dihitung kembali oleh sistem dan dikonfirmasi oleh pengelola.</small>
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const serviceSelect = document.getElementById('service_id');
        const peopleInput = document.getElementById('people');
        const totalLabel = document.getElementById('estimated-total');

        if (!serviceSelect || !peopleInput || !totalLabel) return;

        const rupiah = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        });

        function updateEstimate() {
            const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
            const price = Number(selectedOption?.dataset.price || 0);
            const people = Math.max(0, Number(peopleInput.value || 0));
            totalLabel.textContent = rupiah.format(price * people);
        }

        serviceSelect.addEventListener('change', updateEstimate);
        peopleInput.addEventListener('input', updateEstimate);
        updateEstimate();
    });
</script>
@endpush
@endif
