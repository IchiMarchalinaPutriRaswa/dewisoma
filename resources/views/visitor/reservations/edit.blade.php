@extends('layouts.panel')

@section('title', 'Edit Reservasi')
@section('crumb', 'EDIT RESERVASI')

@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">PERUBAHAN RESERVASI</div>
        <h1>Edit Reservasi.</h1>
        <p>Perbarui informasi kunjungan sebelum reservasi dikonfirmasi.</p>
    </div>

    <a class="btn btn-outline"
       href="{{ route('visitor.reservations.index') }}">
        ← Kembali
    </a>
</div>

<div class="panel" style="max-width:760px">
    <div class="panel-head">
        <div>
            <h3>Formulir Edit Reservasi</h3>
            <p>Kode reservasi: {{ $reservation->code }}</p>
        </div>
    </div>

    <div class="panel-pad">
        <form
            method="POST"
            action="{{ route('visitor.reservations.update', $reservation) }}"
            class="reservation-form"
        >
            @csrf
            @method('PUT')

            <div class="form-field">
                <label for="visitor">Nama pengunjung</label>
                <input
                    id="visitor"
                    name="visitor"
                    required
                    value="{{ old('visitor', $reservation->visitor) }}"
                >
                @error('visitor')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="email">Email</label>
                <input
                    id="email"
                    type="email"
                    value="{{ $reservation->email }}"
                    readonly
                >
            </div>

            <div class="form-field">
                <label for="service_id">Layanan wisata</label>
                <select id="service_id" name="service_id" required>
                    @foreach ($services as $service)
                        <option
                            value="{{ $service->id }}"
                            data-price="{{ $service->price }}"
                            @selected(
                                (int) old('service_id', $reservation->service_id)
                                === $service->id
                            )
                        >
                            {{ $service->name }} —
                            {{ $service->price_formatted }}/{{ $service->unit }}
                        </option>
                    @endforeach
                </select>

                @error('service_id')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="visit_date">Tanggal kunjungan</label>
                <input
                    id="visit_date"
                    type="date"
                    name="visit_date"
                    min="{{ now()->toDateString() }}"
                    value="{{ old('visit_date', $reservation->visit_date->format('Y-m-d')) }}"
                    required
                >

                @error('visit_date')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="people">Jumlah pengunjung</label>
                <input
                    id="people"
                    type="number"
                    name="people"
                    min="1"
                    max="100"
                    value="{{ old('people', $reservation->people) }}"
                    required
                >

                @error('people')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="phone">Nomor WhatsApp</label>
                <input
                    id="phone"
                    name="phone"
                    value="{{ old('phone', $reservation->phone) }}"
                    required
                >

                @error('phone')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field full">
                <label for="note">Catatan tambahan</label>
                <textarea
                    id="note"
                    name="note"
                    placeholder="Tambahkan catatan jika diperlukan."
                >{{ old('note', $reservation->note) }}</textarea>

                @error('note')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field full est-box">
                <label>Estimasi biaya terbaru</label>
                <b id="estimated-total">Rp 0</b>
                <small>
                    Total biaya akan dihitung ulang berdasarkan layanan
                    dan jumlah pengunjung.
                </small>
            </div>

            <div class="form-field full"
                 style="display:flex;gap:10px;flex-wrap:wrap">

                <button class="btn btn-primary" type="submit">
                    Simpan Perubahan →
                </button>

                <a
                    class="btn btn-outline"
                    href="{{ route('visitor.reservations.index') }}"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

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
        const option = serviceSelect.options[serviceSelect.selectedIndex];
        const price = Number(option?.dataset.price || 0);
        const people = Math.max(0, Number(peopleInput.value || 0));

        totalLabel.textContent = rupiah.format(price * people);
    }

    serviceSelect.addEventListener('change', updateEstimate);
    peopleInput.addEventListener('input', updateEstimate);

    updateEstimate();
});
</script>
@endpush