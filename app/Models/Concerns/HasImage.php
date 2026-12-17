<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

trait HasImage
{

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            $path = $this->image;

            if (! $path) {
                return asset('images/placeholder.png');
            }

            if (Str::startsWith($path, ['http://', 'https://'])) {
                return $path;
            }

            if (Str::startsWith($path, 'images/')) {
                return asset($path);
            }

            return asset('storage/'.$path);
        });
    }

    protected function statusClass(): Attribute
    {
        return Attribute::get(fn () => $this->status === 'Aktif' ? '' : 'cancel');
    }
}
