<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use LogicException;

/**
 * One History entry, written by App\Support\Audit\ActivityRecorder. Read-only: entries are only ever added.
 *
 * changes: a list of [field, before, after] (strings or null).
 */
class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    public const ACTIONS = ['created' => 'Created', 'updated' => 'Updated', 'duplicated' => 'Duplicated', 'deleted' => 'Deleted', 'restored' => 'Restored', 'purged' => 'Deleted permanently'];

    protected $guarded = [];

    protected function casts(): array
    {
        return ['changes' => 'array', 'before_state' => 'array', 'after_state' => 'array', 'created_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('History entries cannot be changed.'));
        static::deleting(fn () => throw new LogicException('History entries cannot be deleted.'));
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when($filters['user'] ?? null, fn (Builder $q, $user) => $q->where('user_name', $user))
            ->when($filters['action'] ?? null, fn (Builder $q, $action) => $q->where('action', $action))
            ->when($filters['type'] ?? null, fn (Builder $q, $type) => $q->where('subject_type', $type))
            ->when($filters['from'] ?? null, fn (Builder $q, $from) => $q->where('created_at', '>=', $from.' 00:00:00'))
            ->when($filters['to'] ?? null, fn (Builder $q, $to) => $q->where('created_at', '<=', $to.' 23:59:59'))
            ->when($filters['q'] ?? null, function (Builder $q, string $term) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';
                $q->where(fn (Builder $q) => $q->where('subject_label', 'like', $like)
                    ->orWhere('subject_type', 'like', $like)
                    ->orWhere('changes', 'like', $like));
            });
    }
}
