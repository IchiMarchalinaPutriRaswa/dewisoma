<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'phone', 'role'];

    protected $hidden = ['password', 'remember_token'];

    public const ROLE_ADMIN = 'admin';
    public const ROLE_VISITOR = 'pengunjung';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function normalizedRole(): string
    {
        return match (strtolower(trim((string) $this->role))) {
            'admin', 'administrator' => self::ROLE_ADMIN,
            'pengunjung', 'visitor', 'guest' => self::ROLE_VISITOR,
            default => strtolower(trim((string) $this->role)),
        };
    }

    public function isAdmin(): bool
    {
        return $this->normalizedRole() === self::ROLE_ADMIN;
    }

    public function isVisitor(): bool
    {
        return $this->normalizedRole() === self::ROLE_VISITOR;
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function getInitialsAttribute(): string
    {
        $name = trim((string) $this->name);

        if ($name === '') {
            return 'U';
        }

        return collect(preg_split('/\\s+/', $name))
            ->take(2)
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');
    }
}
