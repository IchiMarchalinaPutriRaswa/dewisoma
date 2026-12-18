<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    use HasImage;

    protected $fillable = [
        'name',
        'category',
        'owner',
        'contact',
        'description',
        'image',
        'status',
    ];

    public const CATEGORIES = [
        'Produk Pertanian Lokal',
        'Produk Olahan Lokal',
        'Kuliner & Budaya',
        'Kerajinan',
        'Lainnya',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'Aktif');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, fn ($q) => $q->where(function ($w) use ($term) {
            $w->where('name', 'like', "%{$term}%")
                ->orWhere('category', 'like', "%{$term}%")
                ->orWhere('owner', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        }));
    }
}