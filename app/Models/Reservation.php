<?php

namespace App\Models;

use App\Support\Format;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['code', 'user_id', 'service_id', 'visitor', 'email', 'phone', 'visit_date', 'people', 'total', 'status', 'note'])]
class Reservation extends Model
{
    public const STATUSES = ['Menunggu', 'Dikonfirmasi', 'Lunas', 'Dibatalkan'];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'people' => 'integer',
            'total' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Kode reservasi dibuat otomatis setelah ID tersedia, mis. DWS-0007.
        static::created(function (Reservation $reservation) {
            if (! $reservation->code) {
                $reservation->code = 'DWS-'.str_pad((string) $reservation->id, 4, '0', STR_PAD_LEFT);
                $reservation->saveQuietly();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    protected function totalFormatted(): Attribute
    {
        return Attribute::get(fn () => Format::rupiah($this->total));
    }

    protected function statusClass(): Attribute
    {
        return Attribute::get(fn () => match ($this->status) {
            'Menunggu' => 'pending',
            'Dibatalkan' => 'cancel',
            default => '',
        });
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, fn ($q) => $q->where(function ($w) use ($term) {
            $w->where('code', 'like', "%{$term}%")
                ->orWhere('visitor', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('status', 'like', "%{$term}%")
                ->orWhereHas('service', fn ($s) => $s->where('name', 'like', "%{$term}%"));
        }));
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return $query->when($status, fn ($q) => $q->where('status', $status));
    }
}
