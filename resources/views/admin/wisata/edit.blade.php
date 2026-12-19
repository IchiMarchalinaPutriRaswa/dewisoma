@extends('layouts.panel')
@section('title', $type === 'destinasi' ? 'Edit Destinasi' : 'Edit Layanan')
@section('crumb', 'WISATA')
@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">FORM PENGELOLAAN WISATA</div>
        <h1>{{ $type === 'destinasi' ? 'Edit Destinasi' : 'Edit Layanan Wisata' }}.</h1>
    </div>
</div>

<div class="panel panel-pad" style="max-width:900px">
    <form method="POST" enctype="multipart/form-data" class="reservation-form"
          action="{{ route('admin.wisata.update', ['type' => $type, 'id' => $item->id]) }}">
        @csrf
        @method('PUT')

        <div class="form-field full">
            <label for="name">{{ $type === 'destinasi' ? 'Nama destinasi' : 'Nama layanan wisata' }}</label>
            <input id="name" name="name" value="{{ old('name', $item->name) }}" required>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-field">
            <label for="category">Kategori</label>
            <select id="category" name="category" required>
                @foreach ($type === 'destinasi' ? \App\Models\Destination::CATEGORIES : \App\Models\Service::CATEGORIES as $category)
                    <option value="{{ $category }}" @selected(old('category', $item->category) === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                @foreach (['Aktif', 'Tidak Aktif'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $item->status) === $status)>{{ $status }}</option>
                @endforeach
            </select>
            @error('status')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        @if ($type === 'destinasi')
            <div class="form-field full">
                <label for="location">Lokasi</label>
                <input id="location" name="location" value="{{ old('location', $item->location) }}" required>
                @error('location')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        @else
            <div class="form-field">
                <label for="price">Tarif (Rp)</label>
                <input id="price" type="number" name="price" min="0" value="{{ old('price', $item->price) }}" required>
                @error('price')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-field">
                <label for="unit">Satuan</label>
                <input id="unit" name="unit" value="{{ old('unit', $item->unit) }}" required>
                @error('unit')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        @endif

        <div class="form-field full">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" required>{{ old('description', $item->description) }}</textarea>
            @error('description')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        @if ($type === 'destinasi')
            @php($selectedIds = collect(old('service_ids', $item->services->modelKeys()))->map(fn ($id) => (int) $id)->all())
            <div class="form-field full">
                <label>Layanan yang tersedia di destinasi ini (opsional)</label>
                <div class="destination-checkbox-grid">
                    @forelse ($services as $service)
                        <label class="destination-checkbox">
                            <input type="checkbox" name="service_ids[]" value="{{ $service->id }}" @checked(in_array($service->id, $selectedIds, true))>
                            <span><b>{{ $service->name }}</b><small>{{ $service->category }} · {{ $service->price_formatted }}/{{ $service->unit }}</small></span>
                        </label>
                    @empty
                        <p class="table-empty">Belum ada layanan yang tersedia.</p>
                    @endforelse
                </div>
                @error('service_ids')<p class="field-error">{{ $message }}</p>@enderror
                @error('service_ids.*')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        @else
            @php($selectedIds = collect(old('destination_ids', $item->destinations->modelKeys()))->map(fn ($id) => (int) $id)->all())
            <div class="form-field full">
                <label>Destinasi yang termasuk dalam layanan ini</label>
                <div class="destination-checkbox-grid">
                    @forelse ($destinations as $destination)
                        <label class="destination-checkbox">
                            <input type="checkbox" name="destination_ids[]" value="{{ $destination->id }}" @checked(in_array($destination->id, $selectedIds, true))>
                            <span><b>{{ $destination->name }}</b><small>{{ $destination->category }} · {{ $destination->location }}</small></span>
                        </label>
                    @empty
                        <p class="table-empty">Belum ada destinasi yang tersedia.</p>
                    @endforelse
                </div>
                @error('destination_ids')<p class="field-error">{{ $message }}</p>@enderror
                @error('destination_ids.*')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        @endif

        <div class="form-field full">
            <label for="image_file">Foto (opsional)</label>
            <img class="img-preview" src="{{ asset($item->image ?: 'images/placeholder.png') }}" data-fallback="{{ asset('images/placeholder.png') }}" onerror="this.onerror=null;this.src=this.dataset.fallback" alt="Foto saat ini">
            <input id="image_file" type="file" name="image_file" accept="image/jpeg,image/png,image/webp">
            <small class="form-help">Pilih JPG, PNG, atau WebP. Ukuran maksimal 2 MB. Kosongkan jika ingin mempertahankan foto saat ini.</small>
            @error('image_file')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-field full form-actions">
            <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
            <a class="btn btn-outline" href="{{ route('admin.wisata.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
