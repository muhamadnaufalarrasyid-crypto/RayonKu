<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'photo_path',
        'role',
        'is_active',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function pembimbing(): HasOne
    {
        return $this->hasOne(PembimbingSiswa::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return strtolower(trim((string) $this->role)) === 'admin';
    }

    public function isPembimbing(): bool
    {
        return strtolower(trim((string) $this->role)) === 'pembimbing';
    }

    /**
     * Get the rayon IDs accessible by this user.
     *
     * @return array<int>|null Null means unrestricted (admin).
     */
    public function accessibleRayonIds(): ?array
    {
        if ($this->isAdmin()) {
            return null;
        }

        $pembimbing = $this->pembimbing;
        if (! $pembimbing) {
            return [];
        }

        return $pembimbing->rayons()->pluck('id')->all();
    }
}
