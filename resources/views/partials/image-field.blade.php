{{-- Field gambar: unggah file ATAU isi URL. Dipakai oleh form Destinasi, UMKM, dan Layanan. --}}
@php
    $currentUrl = \Illuminate\Support\Str::startsWith((string) $item->image, ['http://', 'https://']) ? $item->image : '';
@endphp
<div class="form-field full">
    <label for="image_file">Foto</label>
    @if ($item->exists && $item->image)
        <img class="img-preview" src="{{ $item->image_url }}" alt="Foto saat ini" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}'">
    @endif
    <input id="image_file" type="file" name="image_file" accept="image/png,image/jpeg">
    <p class="form-help">Unggah JPG/PNG maksimal 2 MB, atau isi URL foto di bawah. @if($item->exists) Kosongkan keduanya untuk mempertahankan foto saat ini. @endif</p>
    @error('image_file')<p class="field-error">{{ $message }}</p>@enderror
    <input type="url" name="image_url" value="{{ old('image_url', $currentUrl) }}" placeholder="https://... (opsional)">
    @error('image_url')<p class="field-error">{{ $message }}</p>@enderror
</div>
