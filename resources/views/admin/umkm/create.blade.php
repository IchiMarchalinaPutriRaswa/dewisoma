@extends('layouts.panel')
@section('title', $item->exists ? 'Edit UMKM' : 'Tambah UMKM')
@section('crumb', 'UMKM')
@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">FORM PENGELOLAAN DATA</div>
        <h1>{{ $item->exists ? 'Edit UMKM' : 'Tambah UMKM' }}.</h1>
    </div>
</div>

<div class="panel panel-pad" style="max-width:820px">
    <form method="POST" enctype="multipart/form-data" class="reservation-form"
          action="{{ $item->exists ? route('admin.umkm.update', $item) : route('admin.umkm.store') }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="form-field full">
            <label for="name">Nama usaha / produk</label>
            <input id="name" name="name" value="{{ old('name', $item->name) }}" required>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="category">Kategori</label>
            <select id="category" name="category" required>
                @foreach (\App\Models\Umkm::CATEGORIES as $c)
                    <option value="{{ $c }}" @selected(old('category', $item->category) === $c)>{{ $c }}</option>
                @endforeach
            </select>
            @error('category')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                @foreach (['Aktif', 'Tidak Aktif'] as $s)
                    <option value="{{ $s }}" @selected(old('status', $item->status) === $s)>{{ $s }}</option>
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
            <label for="contact">Kontak</label>
            <input id="contact" name="contact" value="{{ old('contact', $item->contact) }}">
            @error('contact')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-field full">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" required>{{ old('description', $item->description) }}</textarea>
            @error('description')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        @include('partials.image-field', ['item' => $item])

        <div class="form-field full form-actions">
            <button class="btn btn-primary" type="submit">Simpan Data</button>
            <a class="btn btn-outline" href="{{ route('admin.umkm.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
