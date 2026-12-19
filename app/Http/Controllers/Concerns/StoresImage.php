<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

trait StoresImage
{
    protected function imageRules(): array
    {
        return [
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /** Simpan foto upload dan kembalikan path publik yang bisa dipakai asset(). */
    protected function resolveImage(Request $request, string $folder, ?string $old = null): ?string
    {
        if (! $request->hasFile('image_file')) {
            return $old;
        }

        $storedPath = $request->file('image_file')->store($folder, 'public');

        if (! $storedPath) {
            throw ValidationException::withMessages([
                'image_file' => 'Foto gagal disimpan. Silakan coba unggah kembali.',
            ]);
        }

        // Hapus foto lama setelah file baru berhasil tersimpan.
        $this->deleteImage($old);

        return 'storage/'.$storedPath;
    }

    protected function deleteImage(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://', 'images/'])) {
            return;
        }

        $storagePath = Str::startsWith($path, 'storage/')
            ? Str::after($path, 'storage/')
            : $path;

        Storage::disk('public')->delete($storagePath);
    }
}
