<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** An address refused at the admin sign-in. A null blocked_until lasts until staff remove it. */
class BlockedIp extends Model
{
    public const SOURCES = ['local' => 'Too many failed sign-ins', 'network' => 'Threat network', 'manual' => 'Added by staff'];

    protected $guarded = [];

    protected function casts(): array
    {
        return ['blocked_until' => 'datetime'];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where(fn (Builder $q) => $q->whereNull('blocked_until')->orWhere('blocked_until', '>', now()));
    }
}
