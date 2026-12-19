@extends('layouts.panel')
@section('title', $type === 'destinasi' ? 'Tambah Destinasi' : 'Tambah Layanan')
@section('crumb', 'WISATA')
@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">FORM PENGELOLAAN WISATA</div>
        <h1>{{ $type === 'destinasi' ? 'Tambah Destinasi' : 'Tambah Layanan Wisata' }}.</h1>
    </div>
</div>

<div class="panel panel-pad" style="max-width:900px">
    <form method="POST" enctype="multipart/form-data" class="reservation-form"
          action="{{ route('admin.wisata.store', ['type' => $type]) }}">
        @csrf

        <div class="form-field full">
            <label for="name">{{ $type === 'destinasi' ? 'Nama destinasi' : 'Nama layanan wisata' }}</label>
            <input id="name" name="name" value="{{ old('name') }}" required>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-field">
            <label for="category">Kategori</label>
            <select id="category" name="category" required>
                @foreach ($type === 'destinasi' ? \App\Models\Destination::CATEGORIES : \App\Models\Service::CATEGORIES as $category)
                    <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                @foreach (['Aktif', 'Tidak Aktif'] as $status)
                    <option value="{{ $status }}" @selected(old('status', 'Aktif') === $status)>{{ $status }}</option>
                @endforeach
            </select>
            @error('status')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        @if ($type === 'destinasi')
            <div class="form-field full">
                <label for="location">Lokasi</label>
                <input id="location" name="location" value="{{ old('location') }}" required>
                @error('location')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        @else
            <div class="form-field">
                <label for="price">Tarif (Rp)</label>
                <input id="price" type="number" name="price" min="0" value="{{ old('price') }}" required>
                @error('price')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-field">
                <label for="unit">Satuan</label>
                <input id="unit" name="unit" value="{{ old('unit', 'orang') }}" required>
                @error('unit')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        @endif

        <div class="form-field full">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" required>{{ old('description') }}</textarea>
            @error('description')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        @if ($type === 'destinasi')
            @php($selectedIds = collect(old('service_ids', []))->map(fn ($id) => (int) $id)->all())
            <div class="form-field full">
                <label>Layanan yang tersedia di destinasi ini (opsional)</label>
                <div class="destination-checkbox-grid">
                    @forelse ($services as $service)
                        <label class="destination-checkbox">
                            <input type="checkbox" name="service_ids[]" value="{{ $service->id }}" @checked(in_array($service->id, $selectedIds, true))>
                            <span><b>{{ $service->name }}</b><small>{{ $service->category }} · {{ $service->price_formatted }}/{{ $service->unit }}</small></span>
                        </label>
                    @empty
                        <p class="table-empty">Belum ada layanan. Layanan dapat ditambahkan setelah destinasi dibuat.</p>
                    @endforelse
                </div>
                @error('service_ids')<p class="field-error">{{ $message }}</p>@enderror
                @error('service_ids.*')<p class="field-error">{{ $message }}</p>@enderror
                <small class="form-hint">Pilih layanan yang dapat dipesan dari kartu destinasi ini.</small>
            </div>
        @else
            @php($selectedIds = collect(old('destination_ids', []))->map(fn ($id) => (int) $id)->all())
            <div class="form-field full">
                <label>Destinasi yang termasuk dalam layanan ini</label>
                <div class="destination-checkbox-grid">
                    @forelse ($destinations as $destination)
                        <label class="destination-checkbox">
                            <input type="checkbox" name="destination_ids[]" value="{{ $destination->id }}" @checked(in_array($destination->id, $selectedIds, true))>
                            <span><b>{{ $destination->name }}</b><small>{{ $destination->category }} · {{ $destination->location }}</small></span>
                        </label>
                    @empty
                        <p class="table-empty">Belum ada destinasi. Tambahkan destinasi terlebih dahulu.</p>
                    @endforelse
                </div>
                @error('destination_ids')<p class="field-error">{{ $message }}</p>@enderror
                @error('destination_ids.*')<p class="field-error">{{ $message }}</p>@enderror
                <small class="form-hint">Pilih minimal satu destinasi agar layanan tampil pada kartu wisata yang sesuai.</small>
            </div>
        @endif

        <div class="form-field full">
            <label for="image_file">Foto (opsional)</label>
            <img class="img-preview" src="{{ asset('images/placeholder.png') }}" alt="Pratinjau foto">
            <input id="image_file" type="file" name="image_file" accept="image/jpeg,image/png,image/webp">
            <small class="form-help">Pilih JPG, PNG, atau WebP. Ukuran maksimal 2 MB. Jika tidak diisi, placeholder akan digunakan.</small>
            @error('image_file')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-field full form-actions">
            <button class="btn btn-primary" type="submit">Simpan Data</button>
            <a class="btn btn-outline" href="{{ route('admin.wisata.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
