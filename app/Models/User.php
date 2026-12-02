<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_SEKRETARIS = 'sekretaris';
    public const ROLE_BENDAHARA = 'bendahara';
    public const ROLE_PENGURUS = 'pengurus_lingkungan';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'jabatan',
        'phone',
        'is_active',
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

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function canManageUsers(): bool
    {
        return $this->isSuperAdmin();
    }

    public function canManageCms(): bool
    {
        return in_array($this->role, [
            self::ROLE_SUPER_ADMIN,
            self::ROLE_SEKRETARIS,
        ], true);
    }

    public function canManageUmat(): bool
    {
        return in_array($this->role, [
            self::ROLE_SUPER_ADMIN,
            self::ROLE_SEKRETARIS,
            self::ROLE_PENGURUS,
        ], true);
    }

    public function canManageKas(): bool
    {
        return in_array($this->role, [
            self::ROLE_SUPER_ADMIN,
            self::ROLE_BENDAHARA,
            self::ROLE_PENGURUS,
        ], true);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_SEKRETARIS => 'Sekretaris',
            self::ROLE_BENDAHARA => 'Bendahara',
            self::ROLE_PENGURUS => 'Pengurus Lingkungan',
            default => ucfirst((string) $this->role),
        };
    }

    public static function roleOptions(): array
    {
        return [
            self::ROLE_SUPER_ADMIN => 'Super Admin (Akses Penuh)',
            self::ROLE_SEKRETARIS => 'Sekretaris (Data Umat & CMS Landing Page)',
            self::ROLE_BENDAHARA => 'Bendahara (Kas Lingkungan)',
            self::ROLE_PENGURUS => 'Pengurus Lingkungan (Data Umat & Kas)',
        ];
    }
}
