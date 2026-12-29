<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_owner',
        'login_token',
        'pin_hash',
        'is_active',
        'active_session_id',
        'active_device_id',
        'active_device_name',
        'last_active_at',
    ];

    protected $hidden = [
        'password',
        'pin_hash',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_owner' => 'boolean',
            'is_active' => 'boolean',
            'last_active_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function deviceTransferRequests(): HasMany
    {
        return $this->hasMany(DeviceTransferRequest::class);
    }

    public function isOwner(): bool
    {
        return (bool) $this->is_owner;
    }

    public function primaryRoleName(): string
    {
        if ($this->isOwner()) {
            return 'CEO / Manajer';
        }

        return $this->roles->first()?->name ?? 'Karyawan';
    }
}