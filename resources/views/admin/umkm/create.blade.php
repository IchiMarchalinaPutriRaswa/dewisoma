@extends('layouts.panel')
@section('title', 'Tambah UMKM')
@section('crumb', 'UMKM')
@section('content')
<div class="workspace-heading">
    <div><div class="eyebrow">FORM PENGELOLAAN DATA</div><h1>Tambah UMKM.</h1></div>
</div>
<div class="panel panel-pad" style="max-width:820px">
    <form method="POST" enctype="multipart/form-data" class="reservation-form" action="{{ route('admin.umkm.store') }}">
        @csrf
        <div class="form-field full">
            <label for="name">Nama usaha / produk</label>
            <input id="name" name="name" value="{{ old('name') }}" required>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="category">Kategori</label>
            <select id="category" name="category" required>
                @foreach (\App\Models\Umkm::CATEGORIES as $category)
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
        <div class="form-field">
            <label for="owner">Pemilik / kelompok</label>
            <input id="owner" name="owner" value="{{ old('owner') }}" required>
            @error('owner')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="contact">Kontak (opsional)</label>
            <input id="contact" name="contact" value="{{ old('contact') }}" placeholder="Nomor WhatsApp jika tersedia">
            <small class="form-help">Jika belum ada kontak yang dapat dipublikasikan, bagian ini boleh dikosongkan.</small>
            @error('contact')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field full">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" required>{{ old('description') }}</textarea>
            @error('description')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field full">
            <label for="image_file">Foto (opsional)</label>
            <img class="img-preview" src="{{ asset('images/placeholder.png') }}" alt="Pratinjau foto">
            <input id="image_file" type="file" name="image_file" accept="image/jpeg,image/png,image/webp">
            <small class="form-help">Pilih JPG, PNG, atau WebP. Ukuran maksimal 2 MB. Jika tidak diisi, placeholder akan digunakan.</small>
            @error('image_file')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-field full form-actions">
            <button class="btn btn-primary" type="submit">Simpan Data</button>
            <a class="btn btn-outline" href="{{ route('admin.umkm.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
