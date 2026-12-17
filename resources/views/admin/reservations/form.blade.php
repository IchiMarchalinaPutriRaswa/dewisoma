@extends('layouts.panel')
@section('title', $item->exists ? 'Edit Reservasi' : 'Tambah Reservasi')
@section('crumb', 'RESERVASI')
@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">FORM PENGELOLAAN DATA</div>
        <h1>{{ $item->exists ? 'Edit Reservasi' : 'Tambah Reservasi' }}.</h1>
        <p>Total biaya dihitung otomatis dari tarif layanan × jumlah pengunjung.</p>
    </div>
</div>

<div class="panel panel-pad" style="max-width:820px">
    <form method="POST" class="reservation-form"
          action="{{ $item->exists ? route('admin.reservations.update', $item) : route('admin.reservations.store') }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="form-field">
            <label for="visitor">Nama pengunjung</label>
            <input id="visitor" name="visitor" value="{{ old('visitor', $item->visitor) }}" required>
            @error('visitor')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="email">Email pengunjung</label>
            <input id="email" type="email" name="email" value="{{ old('email', $item->email) }}" required>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="service_id">Layanan wisata</label>
            <select id="service_id" name="service_id" required>
                @foreach ($services as $s)
                    <option value="{{ $s->id }}" @selected((int) old('service_id', $item->service_id) === $s->id)>{{ $s->name }} — {{ $s->price_formatted }}/{{ $s->unit }}</option>
                @endforeach
            </select>
            @error('service_id')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="visit_date">Tanggal kunjungan</label>
            <input id="visit_date" type="date" name="visit_date" value="{{ old('visit_date', $item->visit_date?->format('Y-m-d')) }}" required>
            @error('visit_date')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="people">Jumlah pengunjung</label>
            <input id="people" type="number" name="people" min="1" max="500" value="{{ old('people', $item->people) }}" required>
            @error('people')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="phone">Nomor WhatsApp</label>
            <input id="phone" name="phone" value="{{ old('phone', $item->phone) }}" required>
            @error('phone')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="status">Status reservasi</label>
            <select id="status" name="status" required>
                @foreach (\App\Models\Reservation::STATUSES as $s)
                    <option value="{{ $s }}" @selected(old('status', $item->status) === $s)>{{ $s }}</option>
                @endforeach
            </select>
            @error('status')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field full">
            <label for="note">Catatan</label>
            <textarea id="note" name="note">{{ old('note', $item->note) }}</textarea>
            @error('note')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field full form-actions">
            <button class="btn btn-primary" type="submit">Simpan Data</button>
            <a class="btn btn-outline" href="{{ route('admin.reservations.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
