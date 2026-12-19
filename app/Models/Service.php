<?php

namespace App\Models;

use App\Support\Format;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'name', 'category', 'price', 'unit', 'description', 'image', 'status',
    ];

    public const CATEGORIES = [
        'Paket Wisata',
        'Wisata Sejarah',
        'Wisata Edukasi',
        'Wisata Budaya',
    ];

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class)->withTimestamps();
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    protected function priceFormatted(): Attribute
    {
        return Attribute::get(fn () => Format::rupiah($this->price));
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'Aktif');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, fn ($q) => $q->where(function ($w) use ($term) {
            $w->where('name', 'like', "%{$term}%")
                ->orWhere('category', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        }));
    }
}
