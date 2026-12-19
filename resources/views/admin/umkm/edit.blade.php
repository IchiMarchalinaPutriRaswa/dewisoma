@extends('layouts.panel')
@section('title', 'Edit UMKM')
@section('crumb', 'UMKM')
@section('content')
<div class="workspace-heading">
    <div><div class="eyebrow">FORM PENGELOLAAN DATA</div><h1>Edit UMKM.</h1></div>
</div>
<div class="panel panel-pad" style="max-width:820px">
    <form method="POST" enctype="multipart/form-data" class="reservation-form" action="{{ route('admin.umkm.update', $item) }}">
        @csrf
        @method('PUT')
        <div class="form-field full">
            <label for="name">Nama usaha / produk</label>
            <input id="name" name="name" value="{{ old('name', $item->name) }}" required>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="category">Kategori</label>
            <select id="category" name="category" required>
                @foreach (\App\Models\Umkm::CATEGORIES as $category)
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
        <div class="form-field">
            <label for="owner">Pemilik / kelompok</label>
            <input id="owner" name="owner" value="{{ old('owner', $item->owner) }}" required>
            @error('owner')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="contact">Kontak (opsional)</label>
            <input id="contact" name="contact" value="{{ old('contact', $item->contact) }}" placeholder="Nomor WhatsApp jika tersedia">
            <small class="form-help">Jika belum ada kontak yang dapat dipublikasikan, bagian ini boleh dikosongkan.</small>
            @error('contact')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field full">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" required>{{ old('description', $item->description) }}</textarea>
            @error('description')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field full">
            <label for="image_file">Foto (opsional)</label>
            <img class="img-preview" src="{{ asset($item->image ?: 'images/placeholder.png') }}" data-fallback="{{ asset('images/placeholder.png') }}" onerror="this.onerror=null;this.src=this.dataset.fallback" alt="Foto saat ini">
            <input id="image_file" type="file" name="image_file" accept="image/jpeg,image/png,image/webp">
            <small class="form-help">Pilih JPG, PNG, atau WebP. Ukuran maksimal 2 MB. Kosongkan jika ingin mempertahankan foto saat ini.</small>
            @error('image_file')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-field full form-actions">
            <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
            <a class="btn btn-outline" href="{{ route('admin.umkm.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
