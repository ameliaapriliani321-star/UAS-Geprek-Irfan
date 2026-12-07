<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLE_PEMILIK = 'pemilik';
    public const ROLE_KASIR = 'kasir';
    public const ROLE_DAPUR = 'dapur';

    protected $fillable = ['name', 'email', 'password', 'role', 'outlet_id'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_PEMILIK => 'Pemilik',
            self::ROLE_KASIR => 'Karyawan Pelayanan/Kasir',
            self::ROLE_DAPUR => 'Karyawan Dapur',
            default => $this->role,
        };
    }
}
