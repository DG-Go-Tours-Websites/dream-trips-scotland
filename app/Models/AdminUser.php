<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AdminUser extends Authenticatable
{
    public const ROLES = ['admin' => 'Admin', 'editor' => 'Editor'];

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $attributes = ['role' => 'admin'];

    protected $hidden = ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'array',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /** Only Admins can restore, delete permanently and manage accounts. */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function passkeys(): HasMany
    {
        return $this->hasMany(AdminPasskey::class);
    }

    /** An authenticator app is set up and confirmed. */
    public function hasTwoFactor(): bool
    {
        return $this->two_factor_secret !== null && $this->two_factor_confirmed_at !== null;
    }

    /** A second way to prove who they are: an authenticator app or at least one passkey. */
    public function hasStrongSignIn(): bool
    {
        return $this->hasTwoFactor() || $this->passkeys()->exists();
    }
}
