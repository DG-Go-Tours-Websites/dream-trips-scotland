<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One try at signing in to the admin, kept so repeated failures can be counted and reviewed. */
class LoginAttempt extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['successful' => 'boolean', 'created_at' => 'datetime'];
    }
}
