<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, HasMediaUrl, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'position',
        'nidn',
        'phone',
        'avatar',
        'is_active',
        'last_login_at',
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
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function canManageSecretariat(): bool
    {
        return $this->hasRole('superadmin', 'kaprodi', 'admin');
    }

    public function canManageGovernance(): bool
    {
        return $this->hasRole('superadmin', 'kaprodi');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'superadmin' => 'Super Administrator',
            'kaprodi' => 'Ketua Program Studi',
            'dosen' => 'Dosen / Editor Ilmiah',
            default => 'Admin Prodi',
        };
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return $this->resolveMediaUrl($this->avatar, 'assets/img/blog/author.png');
        }

        return asset('assets/img/blog/author.png');
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: ['A'];
        $first = mb_substr($parts[0] ?? 'A', 0, 1);
        $second = isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '';

        return mb_strtoupper($first . $second);
    }
}
