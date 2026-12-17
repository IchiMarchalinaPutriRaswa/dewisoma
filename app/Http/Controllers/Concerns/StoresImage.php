<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait StoresImage
{
    protected function imageRules(): array
    {
        return [
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ];
    }

    /**
     * Tentukan nilai kolom `image`: file upload > URL > nilai lama.
     */
    protected function resolveImage(Request $request, string $folder, ?string $old = null): ?string
    {
        if ($request->hasFile('image_file')) {
            $this->deleteImage($old);

            return $request->file('image_file')->store($folder, 'public');
        }

        if ($request->filled('image_url')) {
            if ($request->input('image_url') !== $old) {
                $this->deleteImage($old);
            }

            return $request->input('image_url');
        }

        return $old;
    }

    protected function deleteImage(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['http://', 'https://', 'images/'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
